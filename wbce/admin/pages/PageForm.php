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

/**
 * What the page forms share — "add page" (PageAddForm) and the page
 * settings (PageSettingsForm): the visibility choices, the parent page
 * tree, the group checkboxes, the link a filename gets, and how text is
 * cleaned and stored.
 *
 * Storage format: titles and the filename are stored h()-encoded
 * (htmlspecialchars), as every 1.6 page stored them; decode() turns them
 * back for a form.
 *
 * @since 1.7.0
 */
abstract class PageForm
{
    public const VISIBILITIES = ['public', 'hidden', 'registered', 'private', 'none'];

    /** @var array<int, array<string, mixed>>|null every page, by id */
    private ?array $allPages = null;

    /**
     * @param int $pageId  The page the form is about; 0: a page not yet created
     */
    public function __construct(
        protected readonly Admin $admin,
        protected readonly int $pageId,
    ) {
    }

    public function pageId(): int
    {
        return $this->pageId;
    }

    /**
     * The page language: only with "page languages" switched on in the
     * settings. Off, a page keeps the language it has.
     */
    public function usesLanguages(): bool
    {
        return defined('PAGE_LANGUAGES') && PAGE_LANGUAGES;
    }

    /** The menu select: only with "multiple menus" switched on. */
    public function usesMenus(): bool
    {
        return defined('MULTIPLE_MENUS') && MULTIPLE_MENUS;
    }

    // ── Choices ─────────────────────────────────────────────────────────────

    /** @return list<array<string, mixed>> visibility with its icon */
    protected function visibilityChoices(): array
    {
        $choices = [];
        foreach (self::VISIBILITIES as $v) {
            $choices[] = [
                'value' => $v,
                'label' => L_('TEXT:' . strtoupper($v)),
                'left'  => WB_URL . '/include/wbeSelect/icons/' . $v . '.svg',
            ];
        }
        return $choices;
    }

    /**
     * The menus a template offers ($menu in its info.php), its number as
     * badge; without any: menu 1 "Main".
     *
     * @param  string $template  directory; '' = the system default
     * @return list<array<string, mixed>>
     */
    protected function menuChoices(string $template): array
    {
        $info = WB_PATH . '/templates/' . ($template !== '' ? $template : DEFAULT_TEMPLATE) . '/info.php';
        $menu = [];
        if (is_file($info)) {
            // info.php sets a handful of variables — keep them in here
            $menu = (static function (string $file): array {
                $menu = [];
                include $file;
                return is_array($menu) ? $menu : [];
            })($info);
        }
        if (!isset($menu[1]) || $menu[1] === '') {
            $menu[1] = L_('TEXT:MAIN');
        }
        ksort($menu);
        $choices = [];
        foreach ($menu as $number => $name) {
            $choices[] = ['value' => (string) $number, 'label' => (string) $name, 'right' => (string) $number];
        }
        return $choices;
    }

    /** @return list<array<string, mixed>> the installed languages, code as badge, flag */
    protected function languageChoices(): array
    {
        $choices = [];
        $rows    = $GLOBALS['database']->fetchAll(
            "SELECT `directory`, `name` FROM `{TP}addons` WHERE `type` = 'language' ORDER BY `name`"
        );
        foreach ($rows ?: [] as $r) {
            $code      = (string) $r['directory'];
            $choices[] = [
                'value' => $code,
                'label' => (string) $r['name'],
                'right' => $code,
                'left'  => WB_URL . '/languages/' . rawurlencode($code) . '.svg',
            ];
        }
        return $choices;
    }

    /**
     * The parent page select: the page tree with its connectors, each page
     * with its id as badge, its link (for the link preview) and its
     * language (a flag, shown with page_languages on). Disabled: the pages
     * in $excluded, and pages the user does not administer — except
     * $keep, which stays selectable.
     *
     * @param  bool             $root      Offer "none" (the top level)
     * @param  array<int, true> $excluded
     * @return list<array<string, mixed>>
     */
    protected function treeChoices(bool $root, array $excluded = [], int $keep = -1): array
    {
        $choices = [];
        if ($root) {
            $choices[] = ['value' => '0', 'label' => L_('TEXT:NONE'), 'prefix' => '', 'level' => 0, 'link' => ''];
        }

        $tree  = PageTree::build(PageTree::query(null, false));
        $pages = $this->allPages();
        foreach (PageTree::pageTreeCombobox($tree, 0, max($keep, 0)) as $p) {
            $id  = (int) $p['page_id'];
            $row = $pages[$id] ?? null;
            $choice = [
                'value'    => (string) $id,
                'label'    => self::decode($p['menu_title']),
                'prefix'   => $p['prefix'],
                'level'    => (int) $p['level'],
                'right'    => (string) $id,
                'class'    => 'type-' . $p['visibility'],
                'title'    => self::decode($p['page_title']),
                'disabled' => isset($excluded[$id])
                    || ($id !== $keep && ($row === null
                        || !$this->admin->isPageAdmin((string) $row['admin_groups'], (string) $row['admin_users']))),
                'link'     => (string) ($row['link'] ?? ''),
            ];
            $lang = (string) ($row['language'] ?? '');
            if ($lang !== '') {
                $choice['lang']     = $lang;
                $choice['langflag'] = WB_URL . '/languages/' . rawurlencode($lang) . '.svg';
            }
            $choices[] = $choice;
        }
        return $choices;
    }

    /**
     * Group checkboxes: "edit (backend)" offers the groups that may modify
     * pages at all, "allowed viewers" every group. The administrators
     * group is always in both and cannot be unticked.
     *
     * @param  list<int> $adminIds    ticked in the first list
     * @param  list<int> $viewingIds  ticked in the second
     * @return array{admin: list<array>, viewing: list<array>}
     */
    protected function groupLists(array $adminIds, array $viewingIds): array
    {
        $rows = $GLOBALS['database']->fetchAll(
            'SELECT `group_id`, `name`, `system_permissions` FROM `{TP}groups` ORDER BY `group_id`'
        );
        $admin = $viewing = [];
        foreach ($rows ?: [] as $g) {
            $id     = (int) $g['group_id'];
            $locked = $id === 1;
            $entry  = ['id' => $id, 'name' => (string) $g['name'], 'locked' => $locked];
            if ($locked || in_array('pages_modify', explode(',', (string) $g['system_permissions']), true)) {
                $admin[] = $entry + ['checked' => $locked || in_array($id, $adminIds, true)];
            }
            $viewing[] = $entry + ['checked' => $locked || in_array($id, $viewingIds, true)];
        }
        return ['admin' => $admin, 'viewing' => $viewing];
    }

    /** @return array{admin: list<array>, viewing: list<array>} */
    abstract public function groups(): array;

    // ── Checking ────────────────────────────────────────────────────────────

    /**
     * A required text field: droplet brackets and control characters out,
     * trimmed; not empty, no leading dot (a hidden file), at most 255.
     *
     * @return array{0: string, 1: ?string}  the value, the error (null: none)
     */
    protected static function requiredText(string $raw, string $blankMessage): array
    {
        $value = trim(self::stripDroplets($raw));
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';
        if ($value === '' || str_starts_with($value, '.')) {
            return [$value, L_($blankMessage)];
        }
        if (mb_strlen($value) > 255) {
            return [$value, L_('MESSAGE:SETTINGS_INVALID_VALUE')];
        }
        return [$value, null];
    }

    /**
     * A filename typed by hand: as a required text, and something must be
     * left of it once page_filename() has cleaned it.
     *
     * @return array{0: string, 1: ?string}  the value, the error (null: none)
     */
    protected static function filenameText(string $raw): array
    {
        [$value, $error] = self::requiredText($raw, 'MESSAGE:SETTINGS_REQUIRED_FIELD');
        if ($error === null && page_filename(h($value)) === '') {
            $error = L_('MESSAGE:SETTINGS_REQUIRED_FIELD');
        }
        return [$value, $error];
    }

    /**
     * The posted groups: only those offered; the administrators always.
     *
     * @return array{admin_groups: list<int>, viewing_groups: list<int>}
     */
    protected function postedGroups(array $post): array
    {
        $groups = $this->groups();
        $values = [];
        foreach (['admin_groups' => 'admin', 'viewing_groups' => 'viewing'] as $field => $list) {
            $offered = array_column($groups[$list], 'id');
            $posted  = array_map('intval', array_filter((array) ($post[$field] ?? []), 'is_scalar'));
            $ids     = array_values(array_unique(array_merge([1], array_intersect($posted, $offered))));
            sort($ids);
            $values[$field] = $ids;
        }
        return $values;
    }

    /** Whether $value is an enabled choice of $choices. */
    protected static function offers(array $choices, string $value): bool
    {
        foreach ($choices as $c) {
            if ((string) $c['value'] === $value) {
                return empty($c['disabled']);
            }
        }
        return false;
    }

    // ── Links ───────────────────────────────────────────────────────────────

    /**
     * The link a filename (or a new page's title) gets below a parent:
     * what saving stores, and what the preview under the field shows.
     *
     * The parent's link + the cleaned name; top-level index/intro get the
     * page id ($pageId, default: this form's page), they would clash with
     * /pages/index.php and the intro page. An empty link: nothing usable is
     * left of the name, or the parent does not exist.
     *
     * @return array{link: string, taken: bool}  taken: another page has it
     */
    public function linkFor(string $name, int $parent, ?int $pageId = null): array
    {
        $pageId ??= $this->pageId;
        $file = page_filename(h(trim(self::stripDroplets($name))));
        if ($file === '' || ($parent !== 0 && !isset($this->allPages()[$parent]))) {
            return ['link' => '', 'taken' => false];
        }
        if ($parent === 0) {
            $link = '/' . $file;
            if ($link === '/index' || $link === '/intro') {
                $link .= '_' . $pageId;
            }
        } else {
            $link = (string) $this->allPages()[$parent]['link'] . '/' . $file;
        }

        $taken = (int) $GLOBALS['database']->fetchValue(
            'SELECT COUNT(*) FROM `{TP}pages` WHERE `link` = ? AND `page_id` <> ?',
            [$link, $pageId]
        ) > 0;
        return ['link' => $link, 'taken' => $taken];
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    /** @return array<int, array<string, mixed>> every page row, by id */
    protected function allPages(): array
    {
        if ($this->allPages === null) {
            $rows = $GLOBALS['database']->fetchAll(
                'SELECT * FROM `{TP}pages` ORDER BY `level`, `position`'
            );
            $this->allPages = array_column($rows ?: [], null, 'page_id');
        }
        return $this->allPages;
    }

    /** After writing: read the pages again next time. */
    protected function forgetPages(): void
    {
        $this->allPages = null;
    }

    /** "1,_3,5" → [1, 3, 5] */
    protected static function idList(string $csv): array
    {
        $ids = array_map('intval', array_filter(explode(',', str_replace('_', '', $csv)), 'is_numeric'));
        return array_values(array_unique($ids));
    }

    /** Stored text (h()-encoded) → what the user typed. */
    protected static function decode(mixed $stored): string
    {
        return htmlspecialchars_decode((string) $stored, ENT_QUOTES | ENT_HTML401);
    }

    /** Droplet calls are not allowed in page fields. */
    protected static function stripDroplets(string $s): string
    {
        return str_replace(['[[', ']]'], '', $s);
    }
}
