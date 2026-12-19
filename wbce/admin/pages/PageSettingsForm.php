<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

declare(strict_types=1);

require_once __DIR__ . '/PageForm.php';

/**
 * Page settings (admin/pages/settings.php): what the form shows for one
 * page, what a POST may change and how it is stored. Replaces the logic
 * of the old settings.php / settings2.php pair.
 *
 * Storage format unchanged: titles, filename, description and keywords
 * are stored h()-encoded (htmlspecialchars), as add.php and every 1.6 page
 * stored them — the frontend prints them as they are. values() decodes
 * them for the form (the template escapes again with |e).
 *
 * What it shares with "add page" (visibility, parent tree, groups, links):
 * PageForm.
 *
 * @since 1.7.0
 */
final class PageSettingsForm extends PageForm
{
    public const TARGETS = ['_blank', '_self', '_top'];

    /** @var array<string, mixed>|null the page's row ([] when it is gone) */
    private ?array $page = null;

    /** @var array<string, array> options() cache */
    private array $optionCache = [];

    public function __construct(Admin $admin, int $pageId)
    {
        parent::__construct($admin, $pageId);
    }

    /** @return array<string, mixed> */
    public function page(): array
    {
        if ($this->page === null) {
            $row        = $GLOBALS['database']->fetchRow('SELECT * FROM `{TP}pages` WHERE `page_id` = ?', [$this->pageId]);
            $this->page = is_array($row) ? $row : [];
        }
        return $this->page;
    }

    public function exists(): bool
    {
        return $this->page() !== [];
    }

    /** Whether the user is one of this page's administrators. */
    public function mayEdit(): bool
    {
        $p = $this->page();
        return $p !== [] && $this->admin->isPageAdmin((string) $p['admin_groups'], (string) $p['admin_users']);
    }

    /** mod_multilingual's page_code select: switched on, module and column there. */
    public function usesPageCode(): bool
    {
        return $this->usesLanguages()
            && is_file(WB_PATH . '/modules/mod_multilingual/update_keys.php')
            && $GLOBALS['database']->fieldExists('{TP}pages', 'page_code');
    }

    // ── Rendering ───────────────────────────────────────────────────────────

    /**
     * The form's values, text decoded from the stored HTML entities.
     *
     * @return array<string, mixed>
     */
    public function values(): array
    {
        $p    = $this->page();
        $link = (string) ($p['link'] ?? '');
        return [
            'page_title'     => self::decode($p['page_title'] ?? ''),
            'menu_title'     => self::decode($p['menu_title'] ?? ''),
            // only the last part of the link: the rest follows the parent
            'link'           => self::decode(substr($link, strrpos($link, '/') + 1)),
            'description'    => self::decode($p['description'] ?? ''),
            'keywords'       => self::decode($p['keywords'] ?? ''),
            'parent'         => (string) (int) ($p['parent'] ?? 0),
            'visibility'     => (string) ($p['visibility'] ?? 'public'),
            'target'         => (string) ($p['target'] ?? '_top'),
            'template'       => (string) ($p['template'] ?? ''),
            'menu'           => (string) (int) ($p['menu'] ?? 1),
            'language'       => (string) ($p['language'] ?? DEFAULT_LANGUAGE),
            'searching'      => ((int) ($p['searching'] ?? 1)) === 0 ? '0' : '1',
            'page_code'      => (string) (int) ($p['page_code'] ?? 0),
            'admin_groups'   => self::idList((string) ($p['admin_groups'] ?? '')),
            'viewing_groups' => self::idList((string) ($p['viewing_groups'] ?? '')),
        ];
    }

    /**
     * Choices of a select field, as the template's select macro takes them:
     * value, label and optionally left (image), right (badge), prefix and
     * level (tree), disabled, class.
     *
     * @return list<array<string, mixed>>
     */
    public function options(string $field): array
    {
        if (isset($this->optionCache[$field])) {
            return $this->optionCache[$field];
        }
        $current = $this->values();

        switch ($field) {
            case 'visibility':
                $choices = $this->visibilityChoices();
                break;

            case 'target':
                $labels  = ['_blank' => 'TEXT:NEW_WINDOW', '_self' => 'TEXT:SAME_WINDOW', '_top' => 'TEXT:TOP_FRAME'];
                $choices = [];
                foreach (self::TARGETS as $v) {
                    // the value itself as badge (_blank, _self, _top)
                    $choices[] = ['value' => $v, 'label' => L_($labels[$v]), 'right' => $v];
                }
                break;

            case 'searching':
                $choices = [
                    ['value' => '1', 'label' => L_('TEXT:ENABLED')],
                    ['value' => '0', 'label' => L_('TEXT:DISABLED')],
                ];
                break;

            case 'template':
                // the templates the user may use, the page's own always
                $choices = [['value' => '', 'label' => L_('TEXT:SYSTEM_DEFAULT')]];
                $rows    = $GLOBALS['database']->fetchAll(
                    "SELECT `directory`, `name` FROM `{TP}addons` WHERE `type` = 'template' AND `function` = 'template' ORDER BY `name`"
                );
                foreach ($rows ?: [] as $r) {
                    if ($r['directory'] === $current['template'] || $this->admin->get_permission($r['directory'], 'template')) {
                        $choices[] = ['value' => (string) $r['directory'], 'label' => (string) $r['name']];
                    }
                }
                break;

            case 'menu':
                $choices = $this->menuChoices((string) ($this->page()['template'] ?? ''));
                break;

            case 'language':
                $choices = $this->languageChoices();
                break;

            case 'parent':
                $choices = $this->parentChoices();
                break;

            case 'page_code':
                $choices = $this->pageCodeChoices();
                break;

            default:
                throw new LogicException("PageSettingsForm: no options for '{$field}'");
        }
        return $this->optionCache[$field] = $choices;
    }

    /**
     * The parent page select: the page tree. Disabled: the page itself and
     * everything below it (a page cannot move under itself), and pages the
     * user does not administer — except the current parent, which stays
     * selectable.
     *
     * @return list<array<string, mixed>>
     */
    private function parentChoices(): array
    {
        return $this->treeChoices($this->mayUseRootLevel(), $this->subtreeIds(), (int) $this->values()['parent']);
    }

    /** Whether the page may sit on the top level (no parent). */
    private function mayUseRootLevel(): bool
    {
        return $this->admin->get_permission('pages_add_l0') || (int) ($this->page()['level'] ?? 0) === 0;
    }

    /**
     * mod_multilingual's page codes: the pages of the default language,
     * in tree order (as the old settings.php listed them).
     *
     * @return list<array<string, mixed>>
     */
    private function pageCodeChoices(): array
    {
        if (!$this->usesPageCode()) {
            return [];
        }
        $choices = [];
        if ($this->mayUseRootLevel()) {
            $choices[] = ['value' => '0', 'label' => L_('TEXT:NONE')];
        }
        $byParent = [];
        foreach ($this->allPages() as $p) {
            if ($p['language'] === DEFAULT_LANGUAGE && $p['visibility'] !== 'deleted') {
                $byParent[(int) $p['parent']][] = $p;
            }
        }
        $walk = function (int $parent) use (&$walk, &$choices, $byParent): void {
            $children = $byParent[$parent] ?? [];
            usort($children, static fn ($a, $b) => (int) $a['position'] <=> (int) $b['position']);
            foreach ($children as $p) {
                if (!$this->admin->page_is_visible($p) && $p['visibility'] !== 'none') {
                    continue;
                }
                if (!defined('PAGE_LEVEL_LIMIT') || (int) $p['level'] + 1 <= (int) PAGE_LEVEL_LIMIT) {
                    $choices[] = [
                        'value'    => (string) (int) $p['page_code'],
                        'label'    => str_repeat('– ', (int) $p['level']) . self::decode($p['menu_title']),
                        'right'    => (string) (int) $p['page_id'],
                        'disabled' => !$this->admin->isPageAdmin((string) $p['admin_groups'], (string) $p['admin_users']),
                    ];
                }
                $walk((int) $p['page_id']);
            }
        };
        $walk(0);

        // a page without a code has 0, like "none": one value, one choice
        $seen    = [];
        $choices = array_values(array_filter($choices, static function (array $c) use (&$seen): bool {
            if (isset($seen[$c['value']])) {
                return false;
            }
            return $seen[$c['value']] = true;
        }));
        return $choices;
    }

    /** @return array{admin: list<array>, viewing: list<array>} */
    public function groups(): array
    {
        $values = $this->values();
        return $this->groupLists($values['admin_groups'], $values['viewing_groups']);
    }

    // ── Saving ──────────────────────────────────────────────────────────────

    /**
     * Check a POST.
     *
     * @return array{values: array<string, mixed>, errors: array<string, string>}
     */
    public function validate(array $post): array
    {
        $values = [];
        $errors = [];
        $str    = static fn (string $k): string => is_string($post[$k] ?? null) ? $post[$k] : '';

        // titles and filename: required, no leading dot (hidden file)
        $required = [
            'page_title' => 'MESSAGE:PAGES_BLANK_PAGE_TITLE',
            'menu_title' => 'MESSAGE:PAGES_BLANK_MENU_TITLE',
            'link'       => 'MESSAGE:SETTINGS_REQUIRED_FIELD',
        ];
        foreach ($required as $field => $message) {
            [$value, $error] = self::requiredText($str($field), $message);
            if ($error !== null) {
                $errors[$field] = $error;
            } else {
                $values[$field] = $value;
            }
        }
        if (isset($values['link']) && page_filename(h($values['link'])) === '') {
            $errors['link'] = L_('MESSAGE:SETTINGS_REQUIRED_FIELD');
        }

        $values['description'] = trim(self::stripDroplets($str('description')));
        // keywords: only when posted — the template leaves the field out
        // while wbSeoTool switches it off (seoField()), they stay as they are
        if (array_key_exists('keywords', $post)) {
            $values['keywords'] = trim(self::stripDroplets($str('keywords')));
        }

        // selects: only what the form offered (a disabled choice is no choice)
        $selects = ['visibility', 'target', 'template', 'searching', 'parent'];
        if ($this->usesLanguages()) {
            $selects[] = 'language';
        }
        if ($this->usesMenus()) {
            $selects[] = 'menu';
        }
        if ($this->usesPageCode()) {
            $selects[] = 'page_code';
        }
        foreach ($selects as $field) {
            $value = $str($field);
            if (!$this->isOffered($field, $value)) {
                $errors[$field] = L_('MESSAGE:SETTINGS_INVALID_VALUE');
                continue;
            }
            $values[$field] = $value;
        }

        // groups: only those offered; the administrators always
        $values += $this->postedGroups($post);

        return ['values' => $errors === [] ? $values : [], 'errors' => $errors];
    }

    /** Whether $value is an enabled choice of the select $field. */
    private function isOffered(string $field, string $value): bool
    {
        // the current parent stays valid even where the tree no longer
        // offers it (level limit lowered since)
        if ($field === 'parent' && $value === $this->values()['parent']) {
            return true;
        }
        return self::offers($this->options($field), $value);
    }

    /**
     * Write the page and everything that follows from a new parent or
     * filename: position among the new siblings, level, root parent, page
     * trail, the links of all pages below, and the access files.
     *
     * @param  array<string, mixed> $values  From validate()
     * @return array{error: ?string, link: string}  link: the filename as stored
     */
    public function save(array $values): array
    {
        global $database;

        $old       = $this->page();
        $oldParent = (int) $old['parent'];
        $oldLink   = (string) $old['link'];
        $parent    = (int) $values['parent'];
        $pagesPath = WB_PATH . PAGES_DIRECTORY;

        // create_access_file() would answer with an HTML error page — check first
        if (!is_writable($pagesPath . '/')) {
            return ['error' => L_('MESSAGE:PAGES_CANNOT_CREATE_ACCESS_FILE'), 'link' => $values['link']];
        }

        ['link' => $link, 'taken' => $taken] = $this->linkFor($values['link'], $parent);
        if ($link === '') {
            return ['error' => L_('MESSAGE:SETTINGS_REQUIRED_FIELD'), 'link' => $values['link']];
        }
        if ($taken) {
            return ['error' => L_('MESSAGE:PAGES_PAGE_EXISTS'), 'link' => $values['link']];
        }

        $order = new Order(TABLE_PREFIX . 'pages', 'position', 'page_id', 'parent');
        /** @var list<array{0: int, 1: string, 2: int}> $accessFiles  page_id, link, level */
        $accessFiles = [];

        try {
            $level = $database->transaction(function (Database $db) use (
                $values, $old, $parent, $oldParent, $oldLink, $link, $order, &$accessFiles
            ): int {
                $position = (int) $old['position'];
                if ($parent !== $oldParent) {
                    $position = $order->getNew($parent);
                }
                // parent first: level_count(), root_parent() and
                // get_page_trail() read it from the table
                $db->query('UPDATE `{TP}pages` SET `parent` = ?, `position` = ? WHERE `page_id` = ?',
                    [$parent, $position, $this->pageId]);

                $level      = $parent === 0 ? 0 : level_count($parent) + 1;
                $rootParent = $parent === 0 ? 0 : root_parent($parent);

                $row = [
                    'page_id'        => $this->pageId,
                    'page_title'     => h($values['page_title']),
                    'menu_title'     => h($values['menu_title']),
                    'link'           => $link,
                    'level'          => $level,
                    'root_parent'    => $rootParent,
                    'page_trail'     => get_page_trail($this->pageId),
                    'template'       => $values['template'],
                    'target'         => $values['target'],
                    'description'    => h($values['description']),
                    'visibility'     => $values['visibility'],
                    'searching'      => (int) $values['searching'],
                    'admin_groups'   => implode(',', $values['admin_groups']),
                    'viewing_groups' => implode(',', $values['viewing_groups']),
                    // Title, description, keywords, template and visibility are
                    // what a visitor and a search engine get — a change here is a
                    // change of the page. WBCE Search re-indexes a section only when
                    // its page's modified_when is newer than the index rows.
                    'modified_when'  => time(),
                    'modified_by'    => $this->admin->get_user_id(),
                ];
                if (array_key_exists('keywords', $values)) {
                    $row['keywords'] = h($values['keywords']);
                }
                if (array_key_exists('language', $values)) {
                    $row['language'] = $values['language'];
                }
                if (array_key_exists('menu', $values)) {
                    $row['menu'] = (int) $values['menu'];
                }
                if (array_key_exists('page_code', $values)) {
                    $row['page_code'] = (int) $values['page_code'];
                }
                $db->upsertRow('{TP}pages', 'page_id', $row);

                if ($parent !== $oldParent) {
                    $order->clean($oldParent);
                    $order->clean($parent);
                }

                // the pages below follow the new link
                if ($link !== $oldLink) {
                    $subs = $db->fetchAll(
                        'SELECT `page_id`, `link` FROM `{TP}pages` WHERE `link` LIKE ? ORDER BY `level` ASC',
                        [$oldLink . '/%']
                    );
                    foreach ($subs ?: [] as $sub) {
                        // LIKE treats _ in the old link as a wildcard
                        if (!str_starts_with((string) $sub['link'], $oldLink . '/')) {
                            continue;
                        }
                        $subLink  = $link . substr((string) $sub['link'], strlen($oldLink));
                        $subLevel = level_count((int) $sub['page_id']);
                        $db->query('UPDATE `{TP}pages` SET `link` = ?, `level` = ? WHERE `page_id` = ?',
                            [$subLink, $subLevel, (int) $sub['page_id']]);
                        $accessFiles[] = [(int) $sub['page_id'], $subLink, $subLevel];
                    }
                }
                self::fixPageTrail($db, $this->pageId, $rootParent);
                return $level;
            });
        } catch (Throwable $e) {
            return ['error' => $e->getMessage(), 'link' => $values['link']];
        }

        // ── access files (after the commit: a rollback cannot undo them) ──
        $oldFile = $pagesPath . $oldLink . PAGE_EXTENSION;
        if ($link !== $oldLink || !is_file($oldFile)) {
            if (is_file($oldFile)) {
                unlink($oldFile);
            }
            if (is_dir($pagesPath . $oldLink . '/') && $link !== $oldLink) {
                if (!is_dir(dirname($pagesPath . $link))) {
                    make_dir(dirname($pagesPath . $link));
                }
                rename($pagesPath . $oldLink . '/', $pagesPath . $link . '/');
            }
            create_access_file($pagesPath . $link . PAGE_EXTENSION, $this->pageId, $level);
            foreach ($accessFiles as [$subId, $subLink, $subLevel]) {
                $subFile = $pagesPath . $subLink . PAGE_EXTENSION;
                if (is_file($subFile)) {
                    unlink($subFile);
                }
                create_access_file($subFile, $subId, $subLevel);
            }
        }
        if ($values['visibility'] === 'none' && is_file($file = getAccessFilePath($this->pageId))) {
            unlink($file);
        }

        $this->page = null;
        $this->forgetPages();
        $this->optionCache = [];
        return ['error' => null, 'link' => self::decode(substr($link, strrpos($link, '/') + 1))];
    }

    /** Page trail and root parent of every page below $parent. */
    private static function fixPageTrail(Database $db, int $parent, int $rootParent): void
    {
        foreach ($db->fetchAll('SELECT `page_id` FROM `{TP}pages` WHERE `parent` = ?', [$parent]) ?: [] as $p) {
            $id = (int) $p['page_id'];
            if ($rootParent !== 0) {
                $db->query('UPDATE `{TP}pages` SET `root_parent` = ?, `page_trail` = ? WHERE `page_id` = ?',
                    [$rootParent, get_page_trail($id), $id]);
            } else {
                $db->query('UPDATE `{TP}pages` SET `page_trail` = ? WHERE `page_id` = ?', [get_page_trail($id), $id]);
            }
            self::fixPageTrail($db, $id, $rootParent);
        }
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    /** @return array<int, true> this page and every page below it */
    private function subtreeIds(): array
    {
        $children = [];
        foreach ($this->allPages() as $p) {
            $children[(int) $p['parent']][] = (int) $p['page_id'];
        }
        $ids   = [];
        $stack = [$this->pageId];
        while ($stack) {
            $id = array_pop($stack);
            if (isset($ids[$id])) {
                continue;
            }
            $ids[$id] = true;
            array_push($stack, ...($children[$id] ?? []));
        }
        return $ids;
    }
}
