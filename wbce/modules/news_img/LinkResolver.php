<?php
/**
 * news_img — LinkResolver provider.
 *
 * Lets the tinymce_wbce link picker offer individual news posts (linkItems())
 * and lets [news_img:NN] tokens in rendered content resolve to that post's
 * URL at render time (resolve()) — see framework/LinkResolver.php.
 *
 * Discovered by its file name (modules/<dir>/LinkResolver.php) — no info.php
 * flag needed; see framework/LinkResolver.php.
 */

defined('WB_PATH') or die('Access denied');

class NewsImgLinkResolver extends LinkResolver
{
    public function linkItems(int $sectionId, int $pageId): array
    {
        global $database;
        $rows = $database->fetchAll(
            'SELECT `post_id`, `title`, `link` FROM `{TP}mod_news_img_posts`
              WHERE `section_id` = ? AND `active` = 1
              ORDER BY `post_id` DESC',
            [$sectionId]
        );

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'label' => (string) $row['title'],
                'value' => '[news_img:' . (int) $row['post_id'] . ']',
            ];
        }
        return $items;
    }

    public function resolve(int $itemId): ?string
    {
        global $database;
        $link = $database->fetchValue(
            'SELECT `link` FROM `{TP}mod_news_img_posts` WHERE `post_id` = ? AND `active` = 1',
            [$itemId]
        );

        // null, not '', when there is no URL: the output filter then leaves
        // the token as it is instead of writing an empty href
        $url = $link !== '' ? page_link((string) $link) : '';
        return $url !== '' ? $url : null;
    }

    /** The post's page, section and title — for the link dialog (see LinkResolver). */

    /** Active, published posts with their last-changed time — one query for the sitemap. */
    public function sitemapItems(int $sectionId, int $pageId): array
    {
        global $database;
        $now  = time();
        $rows = $database->fetchAll(
            'SELECT `title`, `link`, `posted_when`, `published_when`
               FROM `{TP}mod_news_img_posts`
              WHERE `section_id` = ? AND `active` = 1
                AND (`published_when`  = 0 OR `published_when`  <= ?)
                AND (`published_until` = 0 OR `published_until` >= ?)
              ORDER BY `posted_when` DESC',
            [$sectionId, $now, $now]
        );
        $items = [];
        foreach ($rows as $row) {
            $url = $row['link'] !== '' ? page_link((string) $row['link']) : '';
            if ($url !== '') {
                $items[] = ['label' => (string) $row['title'], 'url' => $url, 'slug' => (string) $row['link'], 'lastmod' => (int) $row['posted_when']];
            }
        }
        return $items;
    }

    public function itemLocation(int $itemId): ?array
    {
        global $database;
        // the posts table has no page_id — the section knows the page
        $row = $database->fetchRow(
            'SELECT s.`page_id`, p.`section_id`, p.`title`
               FROM `{TP}mod_news_img_posts` p
              INNER JOIN `{TP}sections` s ON s.`section_id` = p.`section_id`
              WHERE p.`post_id` = ?',
            [$itemId]
        );
        if ($row === null) {
            return null;
        }
        return [
            'page_id'    => (int) $row['page_id'],
            'section_id' => (int) $row['section_id'],
            'label'      => (string) $row['title'],
        ];
    }

    /**
     * news_img's generated detail-page files (see functions.inc.php's
     * mod_nwi_generate_static_file()) define POST_ID before bootstrapping —
     * the same constant view.php reads to switch between "single post" and
     * "post list" rendering. $sectionId/$pageId are unused: POST_ID alone
     * already disambiguates, there's only ever one active post per request.
     */
    public function currentItemId(int $sectionId, int $pageId): ?int
    {
        return defined('POST_ID') ? (int) POST_ID : null;
    }

    /** The post's own form in the backend (modify_post.php). */
    public function backendEditUrl(int $itemId): ?string
    {
        $loc = $this->itemLocation($itemId);
        if ($loc === null) {
            return null;
        }
        // modify_post.php redeems post_id as a one-time IDKEY (purpose 'post'),
        // except on WB_VERSION > 2.8.3, which WBCE 1.x never reports
        $issuer = $GLOBALS['admin'] ?? $GLOBALS['wb'] ?? null;
        $key    = (is_object($issuer) && method_exists($issuer, 'getIDKEY')) ? $issuer->getIDKEY($itemId, 'post') : $itemId;
        return WB_URL . '/modules/news_img/modify_post.php?page_id=' . $loc['page_id']
             . '&section_id=' . $loc['section_id'] . '&post_id=' . $key;
    }
}
