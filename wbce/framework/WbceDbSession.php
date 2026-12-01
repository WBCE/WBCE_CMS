<?php
/**
 * @file dbsession.php
 * @brief Database session handler for WBCE CMS.
 *
 * Stores session data in the database instead of files.
 * Compatible with both MySQL/MariaDB and SQLite via the new Database class.
 *
 * Schema design:
 *   - last_accessed is stored as INTEGER (Unix timestamp) for portability.
 *   - On MySQL a VIRTUAL generated column last_accessed_human provides a
 *     human-readable TIMESTAMP view in phpMyAdmin/Adminer at no storage cost.
 *     On SQLite this column is stripped by normalizeSql automatically.
 *   - If the driver changes (MySQL<->SQLite) and the schema no longer matches
 *     the active driver, the table is dropped and recreated automatically.
 *     All active sessions are lost in that case, which is acceptable since
 *     a driver switch implies a fresh deployment anyway.
 *
 * @author Richard Willars (www.richardwillars.com)
 * @author Stephen McIntyre (stevedecoded.com/)
 * @author Norbert Heimsath (heimsath.org)
 * @author Christian M. Stefan (https://www.wbEasy.de)
 *
 * @license GPLv2 or any later
 *
 * Note: According to the PHP SessionHandlerInterface contract (especially since PHP 7),
 * the write(), destroy() and gc() methods must return a boolean value.
 */

// Prevent  this  file  from  being  accessed  directly
defined('WB_PATH') or die('No direct access allowed');

/**
 * SessionIdInterface and SessionUpdateTimestampHandlerInterface (both since
 * PHP 7.0): without them PHP 8.6 logs a warning ("missing the create_sid() /
 * validateId() method which will be required in PHP 9.0") and deprecations
 * from session_set_save_handler() on every request; PHP 9.0 refuses such a
 * handler. Reported by Bianka.
 */
class WbceDbSession implements SessionHandlerInterface, SessionIdInterface, SessionUpdateTimestampHandlerInterface
{
    private bool $alive = true;
    private ?Database $db = null;

    /** @var resource|null Held from read() to close()/write-end — see read(). */
    private $lockHandle = null;

    public function __construct()
    {
        $this->fetchGlobalDbInstanceOrDie();
        $this->ensureSessionTableExists();

        // During installation or upgrade we only ensure the table exists
        if (defined('WB_UPGRADE_SCRIPT') || defined('WB_INSTALLER')) {
            return;
        }

        session_set_save_handler($this);

        if (mt_rand(0, 100) <= 1) {
            $this->gc(0);
        }
    }

    protected function fetchGlobalDbInstanceOrDie(): void
    {
        global $database;

        if (!($database instanceof Database)) {
            die('WbceDbSession: No valid Database object found.');
        }

        $this->db = $database;
    }

    /**
     * Ensure the session table exists and matches the active driver's expected schema.
     *
     * Detection logic:
     *   MySQL schema has `last_accessed_human` (VIRTUAL generated column).
     *   SQLite schema does not (stripped by normalizeSql during table creation).
     *
     *   If the detected schema does not match the active driver, the table is
     *   dropped and recreated. This handles the case where the database driver
     *   was switched (e.g. from MySQL to SQLite or vice versa).
     */
    protected function ensureSessionTableExists(): void
    {
        $tableExists = $this->db->fieldExists('{TP}dbsessions', 'id');

        if ($tableExists) {
            $hasHumanCol    = $this->db->fieldExists('{TP}dbsessions', 'last_accessed_human');
            $isMySQL        = $this->db->getDriver() === 'mysql';
            $schemaMismatch = ($isMySQL && !$hasHumanCol) || (!$isMySQL && $hasHumanCol);

            if ($schemaMismatch) {
                // Driver was switched — drop and recreate, sessions are invalidated
                $this->db->query('DROP TABLE IF EXISTS `{TP}dbsessions`');
                $tableExists = false;
            }
        }

        if (!$tableExists) {
            $this->createSessionTable();
        }
    }

    /**
     * Create the session table.
     *
     * last_accessed is INTEGER (Unix timestamp) — portable across MySQL and SQLite.
     * last_accessed_human is a MySQL VIRTUAL column for human-readable display
     * in database admin tools. normalizeSql strips it for SQLite automatically.
     * Inline INDEX declarations are also stripped for SQLite by normalizeSql.
     */
    private function createSessionTable(): void
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS `{TP}dbsessions` (
                `id`                  VARCHAR(148) NOT NULL,
                `data`                LONGTEXT     NOT NULL,
                `last_accessed`       INTEGER      NOT NULL DEFAULT 0,
                `last_accessed_human` TIMESTAMP    AS (FROM_UNIXTIME(`last_accessed`)) VIRTUAL,
                `user`                INT(11)      NOT NULL DEFAULT 0,
                PRIMARY KEY (`id`),
                INDEX `idx_last_accessed` (`last_accessed`),
                INDEX `idx_user` (`user`)
            ) {TABLE_ENGINE} {TABLE_COLLATION};
        ";

        $this->db->importSql($sql);
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        $this->releaseLock();
        return true;
    }

    /**
     * Read session data from database.
     *
     * Also acquires a per-session-id file lock, held until close()/write()
     * ends the request's session lifecycle. Without this, concurrent
     * requests for the same session (e.g. a page load plus the handful of
     * thumbnail/AJAX requests it fires alongside it) each read the same
     * snapshot and each write it back independently — whichever finishes
     * last wins and silently overwrites anything the others added in the
     * meantime (an IDKEY generated by the main page load, say). PHP's own
     * file-based session handler prevents exactly this via flock(); this
     * handler talks to the DB instead, so it has to do the same thing itself.
     */
    public function read(string $id): string|false
    {
        $this->acquireLock($id);

        return $this->db->fetchValue(
            'SELECT `data` FROM `{TP}dbsessions` WHERE `id` = ? LIMIT 1',
            [$id]
        ) ?? '';
    }

    private function acquireLock(string $id): void
    {
        $dir = self::lockDir();
        if ($dir === null) {
            return; // No lock folder — proceed unlocked rather than fail the request.
        }
        $lockFile = $dir . '/' . md5($id) . '.lock';
        $handle   = @fopen($lockFile, 'c');
        if ($handle === false) {
            return; // Can't lock — proceed unlocked rather than fail the request.
        }
        flock($handle, LOCK_EX); // Blocks until any other request for this session finishes.
        // mtime = last use; gc() removes files no session has used for longer
        // than the session lifetime (sweepLockFiles())
        @touch($lockFile);
        $this->lockHandle = $handle;
    }

    /**
     * Folder of the lock files: WB_PATH/var/session_locks/, created on first
     * use; null when it cannot be had (the session then runs unlocked).
     *
     * Until 1.7.0 the files went to the system temp dir and were never
     * deleted — one per session, so every visit of a bot without cookie
     * left one behind (thousands in /tmp, reported in the forum). Inside
     * var/ they are within open_basedir, not shared with other sites, and
     * gc() can list and clean them.
     */
    private static function lockDir(): ?string
    {
        static $dir = false;
        if ($dir !== false) {
            return $dir;
        }
        $path = WB_PATH . '/var/session_locks';
        if (!is_dir($path)) {
            @mkdir($path, 0755, true);
            @file_put_contents($path . '/index.php', '<?php header("Location: ../../index.php", true, 301);' . PHP_EOL);
        }
        return $dir = is_dir($path) ? $path : null;
    }

    /**
     * Delete lock files in $dir not used for $maxAge seconds (by mtime) and
     * not locked right now. The age limit keeps a lock of a running request
     * safe; the non-blocking lock is a second guard. Returns the number of
     * files deleted.
     *
     * Public for install/update.php (leftovers of 1.7.0 in the system temp
     * dir, pattern 'wbce_session_*.lock') and for the tests.
     */
    public static function sweepLockFiles(string $dir, int $maxAge, string $pattern = '*.lock'): int
    {
        $cutoff  = time() - $maxAge;
        $deleted = 0;
        // a shared temp dir holds the files of other sites and users too:
        // only our own (where posix can tell; not on Windows)
        $uid = function_exists('posix_geteuid') ? posix_geteuid() : null;
        foreach (@glob(rtrim($dir, '/\\') . '/' . $pattern) ?: [] as $file) {
            if ($uid !== null && @fileowner($file) !== $uid) {
                continue;
            }
            $mtime = @filemtime($file);
            if ($mtime === false || $mtime >= $cutoff) {
                continue;
            }
            $handle = @fopen($file, 'c');
            if ($handle === false) {
                continue;
            }
            $free = flock($handle, LOCK_EX | LOCK_NB);
            if ($free) {
                flock($handle, LOCK_UN);
            }
            fclose($handle);
            if ($free && @unlink($file)) {
                $deleted++;
            }
        }
        return $deleted;
    }

    private function releaseLock(): void
    {
        if ($this->lockHandle !== null) {
            flock($this->lockHandle, LOCK_UN);
            fclose($this->lockHandle);
            $this->lockHandle = null;
        }
    }

    /**
     * Write session data to database.
     *
     * last_accessed written as PHP time() integer — no SQL time functions needed,
     * works identically on MySQL and SQLite.
     */
    public function write(string $id, string $data): bool
    {
        $userId = (int)(WbceSession::get('USER_ID') ?? 0);

        $this->db->query(
            'REPLACE INTO `{TP}dbsessions` (`id`, `data`, `user`, `last_accessed`)
             VALUES (?, ?, ?, ?)',
            [$id, $data, $userId, time()]
        );

        if ($this->db->hasError()) {
            // One retry: covers a transient SQLITE_BUSY that busy_timeout didn't
            // fully absorb. A silently dropped write here loses whatever this
            // request just stored in $_SESSION (e.g. a freshly issued IDKEY),
            // which then fails as "Access denied" on the very next request.
            $this->db->query(
                'REPLACE INTO `{TP}dbsessions` (`id`, `data`, `user`, `last_accessed`)
                 VALUES (?, ?, ?, ?)',
                [$id, $data, $userId, time()]
            );
        }

        return !$this->db->hasError();
    }

    /**
     * New session id (SessionIdInterface): 32 hex characters, 128 random
     * bits — the format of PHP's own default (sid_length 32, 4 bits per
     * character). Not session_create_id(): inside this method it would call
     * back into the handler. An id that is already taken is drawn again.
     */
    public function create_sid(): string
    {
        do {
            $id = bin2hex(random_bytes(16));
        } while ($this->validateId($id));
        return $id;
    }

    /**
     * Does a session with this id exist? (SessionUpdateTimestampHandlerInterface)
     * PHP asks with session.use_strict_mode on, and then gives an unknown
     * id from a cookie a new one instead of adopting it (session fixation).
     */
    public function validateId(string $id): bool
    {
        return (int) $this->db->fetchValue(
            'SELECT COUNT(*) FROM `{TP}dbsessions` WHERE `id` = ?',
            [$id]
        ) > 0;
    }

    /**
     * The session data is unchanged (session.lazy_write): only keep it
     * alive for gc(). (SessionUpdateTimestampHandlerInterface)
     */
    public function updateTimestamp(string $id, string $data): bool
    {
        $this->db->query(
            'UPDATE `{TP}dbsessions` SET `last_accessed` = ? WHERE `id` = ?',
            [time(), $id]
        );
        return !$this->db->hasError();
    }

    /**
     * Destroy a session.
     */
    public function destroy(string $id): bool
    {
        $this->db->deleteRow('{TP}dbsessions', 'id', $id);
        return true;
    }

    /**
     * Garbage collection — remove expired sessions.
     *
     * Cutoff calculated in PHP as time() - $expire.
     * Simple integer comparison, no SQL date functions needed.
     */
    public function gc(int $maxlifetime): int|false
    {
        $expire = (int)ini_get('session.gc_maxlifetime');

        if (Settings::get("wb_session_timeout") !== false) {
            $expire = (int)Settings::get("wb_session_timeout");
        } elseif (Settings::get("wb_secform_timeout") !== false) {
            $expire = (int)Settings::get("wb_secform_timeout");
        }

        $this->db->query(
            'DELETE FROM `{TP}dbsessions` WHERE `last_accessed` < ?',
            [time() - $expire]
        );

        // The lock files of those sessions go too. At least an hour, so that
        // a very short session lifetime never reaches a lock still in use.
        $lockDir = self::lockDir();
        if ($lockDir !== null) {
            self::sweepLockFiles($lockDir, max($expire, 3600));
        }

        return true;
    }

    public function __destruct()
    {
        if ($this->alive) {
            session_write_close();
            $this->alive = false;
        }
    }

    public function delete(): void
    {
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        $this->alive = false;
    }
}
