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
 * "Add page" (the card beside the page tree, admin/pages/index.php): what
 * the form offers, what a POST may create and how. Replaces the logic of
 * the old add.php.
 *
 * Required is only the menu title; "more options" (the form's checkbox)
 * adds filename, page title, description, keywords (where wbSeoTool shows
 * them: the template asks seoField()), menu and language. Left empty:
 * the filename comes from the menu title, the page title is the menu
 * title, the menu is 1, the language the parent's. The page gets the
 * parent's template and one section of the chosen module; the module's
 * own add.php runs afterwards (add_save.php, in global scope as before).
 *
 * @since 1.7.0
 */
final class PageAddForm extends PageForm
{
    /** @var array<string, array> options() cache */
    private array $optionCache = [];

    public function __construct(Admin $admin)
    {
        parent::__construct($admin, 0);
    }

    /** Whether the user may add pages at all. */
    public function mayAdd(): bool
    {
        return (bool) $this->admin->get_permission('pages_add');
    }

    // ── Rendering ───────────────────────────────────────────────────────────

    /**
     * The form's defaults: the user's default module, the top level where
     * the user may add there (else the first page offered), its language,
     * public, and the user's own groups in both lists.
     *
     * @return array<string, mixed>
     */
    public function values(): array
    {
        $module = (string) ($_SESSION['DEFAULT_MODULE'] ?? '') ?: 'wysiwyg';
        if (!self::offers($this->options('type'), $module)) {
            $module = (string) ($this->firstOffered('type') ?? '');
        }
        $own    = array_map('intval', $this->admin->get_groups_id());
        $parent = (string) ($this->firstOffered('parent') ?? '0');
        return [
            'menu_title'     => '',
            'link'           => '',
            'page_title'     => '',
            'description'    => '',
            'keywords'       => '',
            'type'           => $module,
            'parent'         => $parent,
            'menu'           => '1',
            'language'       => $this->parentLanguage((int) $parent),
            'visibility'     => 'public',
            'admin_groups'   => $own,
            'viewing_groups' => $own,
        ];
    }

    /**
     * Choices of a select field, as the template's select macro takes them.
     *
     * @return list<array<string, mixed>>
     */
    public function options(string $field): array
    {
        if (isset($this->optionCache[$field])) {
            return $this->optionCache[$field];
        }
        switch ($field) {
            case 'type':
                // page modules the user may use
                $choices = [];
                $rows    = $GLOBALS['database']->fetchAll(
                    "SELECT `directory` FROM `{TP}addons` WHERE `type` = 'module' AND `function` LIKE '%page%' ORDER BY `name`"
                );
                foreach ($rows ?: [] as $r) {
                    $dir = (string) $r['directory'];
                    if ($this->admin->get_permission($dir, 'module')) {
                        $choices[] = ['value' => $dir, 'label' => $this->admin->get_module_name($dir)];
                    }
                }
                break;

            case 'parent':
                // the top level only with its permission; below pages the
                // user administers
                $choices = $this->treeChoices((bool) $this->admin->get_permission('pages_add_l0'));
                break;

            case 'visibility':
                $choices = $this->visibilityChoices();
                break;

            case 'menu':
                // the menus of the system default template
                $choices = $this->menuChoices('');
                break;

            case 'language':
                $choices = $this->languageChoices();
                break;

            default:
                throw new LogicException("PageAddForm: no options for '{$field}'");
        }
        return $this->optionCache[$field] = $choices;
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

        [$menuTitle, $error] = self::requiredText($str('menu_title'), 'MESSAGE:PAGES_BLANK_MENU_TITLE');
        if ($error !== null) {
            $errors['menu_title'] = $error;
        } else {
            $values['menu_title'] = $menuTitle;
        }

        // more options — left empty, they follow the menu title
        $values['link'] = '';
        if (trim($str('link')) !== '') {
            [$link, $error] = self::filenameText($str('link'));
            if ($error !== null) {
                $errors['link'] = $error;
            } else {
                $values['link'] = $link;
            }
        } elseif (isset($values['menu_title']) && page_filename(h($values['menu_title'])) === '') {
            // nothing of the menu title is left for the filename: one is needed
            $errors['link'] = L_('MESSAGE:SETTINGS_REQUIRED_FIELD');
        }
        $values['page_title'] = '';
        if (trim($str('page_title')) !== '') {
            [$pageTitle, $error] = self::requiredText($str('page_title'), 'MESSAGE:PAGES_BLANK_PAGE_TITLE');
            if ($error !== null) {
                $errors['page_title'] = $error;
            } else {
                $values['page_title'] = $pageTitle;
            }
        }
        $values['description'] = trim(self::stripDroplets($str('description')));
        // keywords: empty when not posted (the template leaves the field out
        // while wbSeoTool switches it off, seoField())
        $values['keywords'] = trim(self::stripDroplets($str('keywords')));

        // selects: only what the form offered (a disabled choice is no choice)
        $selects = ['type', 'parent', 'visibility'];
        if ($this->usesMenus()) {
            $selects[] = 'menu';
        }
        if ($this->usesLanguages()) {
            $selects[] = 'language';
        }
        foreach ($selects as $field) {
            $value = $str($field);
            if (!self::offers($this->options($field), $value)) {
                $errors[$field] = L_('MESSAGE:SETTINGS_INVALID_VALUE');
                continue;
            }
            $values[$field] = $value;
        }

        // the form sets who may edit; who may view: the user's own groups
        // (as the old form posted them), changed later in the page settings
        $post['viewing_groups'] ??= array_map('strval', $this->values()['viewing_groups']);
        $values += $this->postedGroups($post);

        // someone outside the administrators keeps one of their own groups
        // in both lists, or would lock themselves out of the new page
        $own = array_map('intval', $this->admin->get_groups_id());
        if (!in_array(1, $own, true)) {
            foreach (['admin_groups', 'viewing_groups'] as $field) {
                if (array_intersect($values[$field], $own) === []) {
                    $errors[$field] = L_('MESSAGE:PAGES_INSUFFICIENT_PERMISSIONS');
                }
            }
        }

        // the link the filename (or the menu title) gives: free?
        $name = $values['link'] !== '' ? $values['link'] : ($values['menu_title'] ?? '');
        if ($name !== '' && isset($values['parent']) && !isset($errors['link'])) {
            ['link' => $link, 'taken' => $taken] = $this->linkFor($name, (int) $values['parent']);
            if ($taken || ($link !== '' && self::fileTaken($link))) {
                $errors[$values['link'] !== '' ? 'link' : 'menu_title'] = L_('MESSAGE:PAGES_PAGE_EXISTS');
            }
        }

        return ['values' => $errors === [] ? $values : [], 'errors' => $errors];
    }

    /**
     * Create the page: its row, its first section, its access file.
     *
     * @param  array<string, mixed> $values  From validate()
     * @return array{error: ?string, page_id: int, section_id: int}
     */
    public function save(array $values): array
    {
        global $database;

        $failed = static fn (string $error): array => ['error' => $error, 'page_id' => 0, 'section_id' => 0];

        $pagesPath = WB_PATH . PAGES_DIRECTORY;
        // create_access_file() would answer with an HTML error page — check first
        if (!is_writable($pagesPath . '/')) {
            return $failed(L_('MESSAGE:PAGES_CANNOT_CREATE_ACCESS_FILE'));
        }

        $parent    = (int) $values['parent'];
        $name      = $values['link'] !== '' ? $values['link'] : $values['menu_title'];
        $parentRow = $parent > 0 ? ($this->allPages()[$parent] ?? null) : null;
        $order     = new Order(TABLE_PREFIX . 'pages', 'position', 'page_id', 'parent');

        try {
            [$pageId, $sectionId, $link, $level] = $database->transaction(function (Database $db) use (
                $values, $parent, $name, $parentRow, $order
            ): array {
                $order->clean($parent);
                // link and page_trail are TEXT NOT NULL without a default:
                // SQLite and strict MySQL want a value, the real one follows
                $db->insertRow('{TP}pages', [
                    'parent'            => $parent,
                    'slug'              => null,
                    'link'              => '',
                    'page_trail'        => '',
                    'description'       => h($values['description']),
                    'keywords'          => h($values['keywords'] ?? ''),
                    'admin_users'       => '',
                    'viewing_users'     => '',
                    'target'            => '_top',
                    'page_title'        => h($values['page_title'] !== '' ? $values['page_title'] : $values['menu_title']),
                    'menu_title'        => h($values['menu_title']),
                    'template'          => (string) ($parentRow['template'] ?? ''),
                    'visibility'        => $values['visibility'],
                    'visibility_backup' => '',
                    'position'          => $order->getNew($parent),
                    'menu'              => (int) ($values['menu'] ?? 1),
                    'language'          => (string) ($values['language'] ?? $this->parentLanguage($parent)),
                    'searching'         => 1,
                    'modified_when'     => time(),
                    'modified_by'       => $this->admin->get_user_id(),
                    'admin_groups'      => implode(',', $values['admin_groups']),
                    'viewing_groups'    => implode(',', $values['viewing_groups']),
                ]);
                $pageId = (int) $db->getLastInsertId();
                if ($pageId <= 0) {
                    throw new RuntimeException($db->getError() ?: 'insert failed');
                }

                // now that the id is known: top-level index/intro get it
                ['link' => $link, 'taken' => $taken] = $this->linkFor($name, $parent, $pageId);
                if ($link === '' || $taken) {
                    throw new RuntimeException(L_('MESSAGE:PAGES_PAGE_EXISTS'));
                }
                $level = level_count($pageId);
                $db->upsertRow('{TP}pages', 'page_id', [
                    'page_id'     => $pageId,
                    'link'        => $link,
                    'root_parent' => root_parent($pageId),
                    'level'       => $level,
                    'page_trail'  => get_page_trail($pageId),
                ]);

                $db->insertRow('{TP}sections', [
                    'page_id'  => $pageId,
                    'position' => 1,
                    'block'    => 1,
                    'module'   => $values['type'],
                ]);
                $sectionId = (int) $db->getLastInsertId();
                if ($sectionId <= 0) {
                    throw new RuntimeException($db->getError() ?: 'insert failed');
                }
                return [$pageId, $sectionId, $link, $level];
            });
        } catch (Throwable $e) {
            return $failed($e->getMessage());
        }

        // ── files (after the commit: a rollback cannot undo them) ──
        if ($parentRow !== null) {
            make_dir($pagesPath . $parentRow['link']);
        }
        if ($values['visibility'] !== 'none') {
            create_access_file($pagesPath . $link . PAGE_EXTENSION, $pageId, $level);
        }

        $this->forgetPages();
        $this->optionCache = [];
        return ['error' => null, 'page_id' => $pageId, 'section_id' => $sectionId];
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    /** An access file or a directory already sits where the link points. */
    private static function fileTaken(string $link): bool
    {
        $path = WB_PATH . PAGES_DIRECTORY . $link;
        return file_exists($path . PAGE_EXTENSION) || file_exists($path . '/');
    }

    /** A new page's language without a choice: its parent's. */
    private function parentLanguage(int $parent): string
    {
        return (string) ($this->allPages()[$parent]['language'] ?? DEFAULT_LANGUAGE);
    }

    /** The first enabled choice of a select, or null. */
    private function firstOffered(string $field): ?string
    {
        foreach ($this->options($field) as $c) {
            if (empty($c['disabled'])) {
                return (string) $c['value'];
            }
        }
        return null;
    }
}
