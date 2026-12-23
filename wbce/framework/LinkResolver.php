<?php
/**
 * LinkResolver — resolves link tokens embedded in rendered content to real URLs.
 * 
 * @author     Christian M. Stefan
 * @copyright  Copyright (c) 2026 Christian M. Stefan
 * @copyright  Copyright (c) 2026 WBCE CMS Project
 * @license    GNU/GPL 2  https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Understands two token shapes:
 *   - `[keyword:NN]`    current format; `pagelink` is the built-in keyword for
 *                       core pages, anything else is a module keyword
 *   - `[wblinkNN]`      legacy, deprecated but still supported for existing content
 *
 * `pagelink` resolution goes through the core Wbce::pageLink() (see
 * framework/Wbce.php). Module keywords are resolved by a per-module
 * subclass of this very class — modules extend LinkResolver and override
 * linkItems()/resolve() in a file named exactly `LinkResolver.php` at the
 * root of their module directory. No opt-in marker, no {TP}addons query:
 * every module's provider file has the same name, so a filesystem glob on
 * `modules/*\/LinkResolver.php` finds all of them directly (same idea as
 * the `predb_*` filesystem-glob discovery in framework/initialize.php, just
 * matched on filename instead of directory-name prefix).
 *
 * One class serves both roles on purpose: the static side is the dispatcher,
 * the instance side is the contract each module subclass implements. A
 * module registering itself only has one file to add, named one specific
 * way — nothing to touch in info.php, nothing to keep in sync with the
 * addons table after an update.
 *
 * Showing a token as it is: put a backslash after the opening bracket,
 * `[\pagelink:15]`, `[\news_img:3]`, `[\wblink15]` (the same idea as `[\[Name]]`
 * for droplets). The token is not resolved and is output as `[pagelink:15]` —
 * with the brackets as &#91; / &#93;, so that no later pass over the page
 * (the output filter after a module that has resolved its own text, say) can
 * resolve it after all. The browser shows the brackets.
 *
 * Used by modules/outputfilter_dashboard/plugins/core_outputfilters/opf_pagelink.php
 * at render time.
 */
class LinkResolver
{
    /** @var array<string, array{0: class-string<self>, 1: string}>|null keyword => [className, filePath] */
    private static ?array $providerClasses = null;

    public static function resolveContent(string $content): string
    {
        // Legacy [wblinkNN] — deprecated, still resolved as a plain pagelink
        // for content saved before [pagelink:NN] existed.
        // [\wblinkNN] is the escaped form: shown, not resolved.
        $content = preg_replace_callback(
            '/\[(\\\\)?wblink([0-9]+)\]/i',
            static fn(array $m): string => $m[1] !== ''
                ? self::showToken('wblink' . $m[2])
                : (self::resolvePageLink((int) $m[2]) ?? $m[0]),
            $content
        );

        // Current format: [keyword:id]. 
        // Core 'pagelink' itself is built in, 
        // everything else is looked up via module discovery.
        $content = preg_replace_callback(
            '/\[(\\\\)?([a-z0-9_]+):([0-9]+)\]/i',
            static function (array $m): string {
                if ($m[1] !== '') {
                    return self::showToken($m[2] . ':' . $m[3]); // [\keyword:NN]
                }
                $keyword = strtolower($m[2]);
                $id      = (int) $m[3];
                $resolved = $keyword === 'pagelink'
                    ? self::resolvePageLink($id)
                    : self::resolveModuleItem($keyword, $id);
                return $resolved ?? $m[0]; // unresolved: leave the token visible, same as legacy behaviour
            },
            $content
        );

        return $content;
    }

    /** An escaped token, as it is shown: [keyword:NN] with the brackets as entities. */
    private static function showToken(string $inner): string
    {
        return '&#91;' . $inner . '&#93;';
    }

    private static function resolvePageLink(int $pageId): ?string
    {
        $url = page_link($pageId);
        return $url !== '' ? $url : null;
    }

    private static function resolveModuleItem(string $keyword, int $itemId): ?string
    {
        return self::providerFor($keyword)?->resolve($itemId);
    }

    /**
     * Load and instantiate the module provider registered for $keyword, if any.
     */
    public static function providerFor(string $keyword): ?self
    {
        $providers = self::discoverProviders();

        // Matched case-insensitively on purpose. discoverProviders() keys by
        // the module DIRECTORY, which may be CamelCase ("Blog",
        // "EventCalendar"), while resolveContent() lowercases a token's
        // keyword before coming here. An exact isset() therefore made every
        // module with a capital in its directory name unreachable through
        // [keyword:id] — it simply never matched. That went unnoticed while
        // the only providers were news_img, oneforall, global_comments and
        // catalogue_hub, all lowercase.
        $hit = $providers[$keyword] ?? null;
        if ($hit === null) {
            foreach ($providers as $dir => $entry) {
                if (strcasecmp($dir, $keyword) === 0) {
                    $hit = $entry;
                    break;
                }
            }
        }
        if ($hit === null) {
            return null;
        }

        [$class, $file] = $hit;

        if (!class_exists($class)) {
            require_once $file;
        }

        if (!class_exists($class) || !is_subclass_of($class, self::class)) {
            return null;
        }

        return new $class();
    }

    /**
     * Every module opts in simply by having a `LinkResolver.php` at the root
     * of its module directory, defining a subclass named
     * "<StudlyCaseDir>LinkResolver" — no {TP}addons marker, no DB query.
     *
     * @return array<string, array{0: class-string<self>, 1: string}> keyword => [className, filePath]
     */
    public static function discoverProviders(): array
    {
        if (self::$providerClasses !== null) {
            return self::$providerClasses;
        }

        self::$providerClasses = [];

        $files = glob(WB_PATH . '/modules/*/LinkResolver.php') ?: [];

        foreach ($files as $file) {
            $dir = basename(dirname($file));
            self::$providerClasses[$dir] = [self::classNameFor($dir), $file];
        }

        return self::$providerClasses;
    }

    private static function classNameFor(string $dir): string
    {
        return str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $dir))) . 'LinkResolver';
    }

    // ---- Provider contract — overridden by module subclasses ----

    /**
     * All linkable items in one section of a page, e.g. the news posts
     * belonging to a "news" section. Used by tinymce_wbce's link picker.
     *
     * @return array<int, array{label: string, value: string}>
     */
    public function linkItems(int $sectionId, int $pageId): array
    {
        return [];
    }

    /**
     * Resolve a single item id (the NN in "[keyword:NN]") to a URL.
     */
    public function resolve(int $itemId): ?string
    {
        return null;
    }

    /**
     * Everything this module lists below one section of a page, for a sitemap:
     * what a visitor can open, with its address and — when the module knows
     * it — the time it last changed.
     *
     * The default builds the list from linkItems() and resolve(), so a module
     * that already has a link picker needs nothing more. A module overrides it
     * when it can do better in one query (lastmod, publication window).
     *
     * @return array<int, array{label: string, url: string, lastmod: int}>
     */
    public function sitemapItems(int $sectionId, int $pageId): array
    {
        $out = [];
        foreach ($this->linkItems($sectionId, $pageId) as $item) {
            if (!preg_match('/^\[[a-z0-9_]+:([0-9]+)\]$/i', (string) ($item['value'] ?? ''), $m)) {
                continue;
            }
            $url = $this->resolve((int) $m[1]);
            if ($url !== null && $url !== '') {
                $out[] = ['label' => (string) $item['label'], 'url' => $url, 'lastmod' => 0];
            }
        }
        return $out;
    }
    /**
     * Where an item lives — the reverse of linkItems(). The token holds only
     * the module and the item id, so without this the link dialog cannot
     * show which page and entry an existing "[keyword:NN]" link points to.
     *
     * Optional: a provider that does not override it returns null, and the
     * dialog shows the bare token as before.
     *
     * @return array{page_id: int, section_id: int, label: string}|null
     */
    public function itemLocation(int $itemId): ?array
    {
        return null;
    }

    /**
     * Which item, if any, is the module currently rendering as a single
     * "detail" view on this request — as opposed to a list/overview.
     * 
     * Some modules use a POST_ID, others may use an ITEM_ID or still
     * something else entirely.
     * 
     * Returns null when no single item is active on this request (e.g. a
     * list/overview page) — callers should treat that as "no target here",
     * not fall back to guessing.
     */
    public function currentItemId(int $sectionId, int $pageId): ?int
    {
        return null;
    }

    /**
     * Absolute URL of the backend form that edits one item (e.g. a news
     * post) — used by FEE to offer "edit this item in the backend" on a
     * detail page, where the page-level editor cannot reach the item.
     * null = the module has no such form to link to.
     */
    public function backendEditUrl(int $itemId): ?string
    {
        return null;
    }

    /**
     * What one item says about ITSELF — the fallback for meta tags on its
     * detail page when nobody has written any.
     *
     * This answers a question only the module can: a post's title, its
     * teaser, its lead image, when it was published. The upcoming AdminTool MetaManager uses
     * it for the subject's <title>, description, og:image and article dates
     * on a detail page, where the head would otherwise still carry the LIST
     * page's values — the list's title on every post of the list, which
     * looks deliberate and is wrong on all of them.
     *
     * NOTHING here is ever stored. These are fallbacks, resolved per request
     * and beaten by any value an editor saved: a copy in the database would
     * be stale the moment the item is edited, and it would make every item
     * look as though someone had written its meta data by hand.
     *
     * Return only what the item really offers; leave a key out rather than
     * returning an empty string, and never hand back a value borrowed from
     * the container page. `description` must be plain text — strip the markup
     * of a WYSIWYG field, because a description carrying tags is worse than
     * none. `image` is an absolute URL, the dates ISO 8601 (date('c')).
     *
     * @return array{title?: string, description?: string, image?: string, image_alt?: string, published?: string, modified?: string, noindex?: bool}
     */
    public function itemMeta(int $itemId): array
    {
        return [];
    }
}
