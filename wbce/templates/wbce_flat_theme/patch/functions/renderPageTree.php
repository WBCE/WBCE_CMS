<?php
/**
 * Render page tree
 * @param array $pages
 * @param int $level
 * @param int $levelLimit
 * @return string
 */

function renderPageTree($pages, $level = 1, $levelLimit = 999)
{
    global $admin, $database, $TEXT, $HEADING, $MESSAGE;

    $output = '';
    $numberOfSiblingPages = count($pages);

    foreach ($pages as $page) {

        // Get user permissions (superadmin bypass included via isPageAdmin)
        $userHasPermission = $admin->isPageAdmin($page['admin_groups'], $page['admin_users']); 

        $menu_link = false;
        $canModify = false;
        if ($userHasPermission && (($page['visibility'] === 'deleted' && PAGE_TRASH === 'inline') || $page['visibility'] !== 'deleted')) {
            $canModify = true;
        }

        // Check wether page has child pages
        $hasChildren = (isset($page['children']) && count($page['children']) > 0);

        // Check detailed user permissions
        $canMoveUp = ($page['position'] != 1 && $admin->get_permission('pages_settings') && $canModify);
        $canMoveDown = ($page['position'] != $numberOfSiblingPages && $admin->get_permission('pages_settings') && $canModify);
        $canDeleteAndModify = ($admin->get_permission('pages_delete') && $canModify);
        $canAddChild = ($admin->get_permission('pages_add') && $canModify && $page['visibility'] != 'deleted');
        $canModifyPage = ($admin->get_permission('pages_modify') && $canModify);
        $canModifySettings = ($admin->get_permission('pages_settings') && $canModify);
        $canManageSections = (MANAGE_SECTIONS && $admin->get_permission('pages_modify') && $canModify);
		$noPermStyle = ($canModifyPage === false) ? 'pagetree-no-edit' : '';
        if ($canManageSections) {
            $querySections = $database->query(
                'SELECT `module` FROM `{TP}sections` WHERE `page_id` = ? AND `module` = ?',
                [$page['page_id'], 'menu_link']
            );
            if ($querySections->numRows() > 0) {
                $canManageSections = false;
                $menu_link = true;
            }
        }

        $placeholders = array(
            '{MENU_TITLE}' => $page['menu_title'],
            '{PAGE_TITLE}' => $page['page_title'],
            '{PAGE_ID}' => $page['page_id'],
            '{LANG_FLAG}' => (defined('PAGE_LANGUAGES') && PAGE_LANGUAGES) ? '<img src="'.WB_URL.'/languages/'.$page['language'].'.svg" style="width:14px" alt="'.$page['language'].'">' : '',
            '{pageIDKEY}' => $admin->getIDKEY($page['page_id']),
            '{modifySectionsURL}' => '../pages/sections.php?page_id=' . $page['page_id'],
            '{modifyPageURL}' => '../pages/modify.php?page_id=' . $page['page_id'],
            '{frontendViewURL}' => $admin->page_link($page['link']),
            '{modifySettingsURL}' => '../pages/settings.php?page_id=' . $page['page_id'],
            '{restoreURL}' => '../pages/restore.php?page_id=' . $page['page_id'] . '&amp;trashkey=' . $admin->pagesTrashKey(),
        );

        ob_start(); ?>
        <li class="p<?= $page['parent'] ?> <?= ($hasChildren ? 'has-children' : '') ?>" id="pageID_<?= $page['page_id'] ?>" data-page-id="<?= $page['page_id'] ?>">
            <table class="table">
                <tr>
                    <td class="toggle">
                        <?php if ($hasChildren) { ?>
                            <a href="#" data-id="p{PAGE_ID}"><i class="fa fa-fw fa-folder-open"></i></a>
                        <?php } ?>
                    </td>
                    <td class="visibility <?=$noPermStyle?>">
                        <?php if ($page['visibility'] === 'public') { ?>
                            <i class="fa fa-eye"></i>
                        <?php } elseif ($page['visibility'] === 'private') { ?>
                            <i class="fa fa-eye-slash"></i>
                        <?php } elseif ($page['visibility'] === 'registered') { ?>
                            <i class="fa fa-key"></i>
                        <?php } elseif ($page['visibility'] === 'hidden') { ?>
                            <i class="fa fa-lock"></i>
                        <?php } elseif ($page['visibility'] === 'deleted') { ?>
                            <i class="fa fa-trash-o"></i>
                        <?php } else { ?>
                            <i class="fa fa-ban"></i>
                        <?php } ?>
                    </td>
                    <td class="title <?=$noPermStyle?>">
                        <a <?= ($canModifyPage ? 'href="{modifyPageURL}"' : 'href="#"') ?>
                                title="<?= $HEADING['MODIFY_PAGE'] ?>" class="<?=$noPermStyle?>">{MENU_TITLE}</a>
                        <br/>
                        <small>{PAGE_TITLE}</small>
                    </td>
                    <td class="id" style="width: 40px">{LANG_FLAG} {PAGE_ID}</td>
                    <td class="modify">
                        <?php if ($canModifyPage) { ?>
                            <a href="{modifyPageURL}" title="<?= $HEADING['MODIFY_PAGE'] ?>"><i
                                        class="fa fa-fw fa-pencil"></i></a>
                            <?php
                        }
                        if ($page['visibility'] != 'deleted' && $canModifySettings) {
                            ?>
                            <a href="{modifySettingsURL}" title="<?= $HEADING['MODIFY_PAGE_SETTINGS'] ?>"><i
                                        class="fa fa-fw fa-cog"></i></a>
                            <?php
                        } elseif ($page['visibility'] == 'deleted') { ?>
                            <a href="{restoreURL}" title="<?= $TEXT['RESTORE'] ?>"><i
                                        class="fa fa-fw fa-recycle"></i></a>
                            <?php
                        }
                        if (isset($menu_link) && $menu_link == true) { ?>
                            <i class="fa fa-link"></i>
                        <?php } elseif ($canManageSections) { ?>
                            <a href="{modifySectionsURL}" title="<?= $HEADING['MANAGE_SECTIONS'] ?>"><i
                                        class="fa fa-list-alt" aria-hidden="true"></i></a>
                        <?php } ?>
                    </td>
                    <td class="btndesk">
                        
                        <?php if ($page['visibility'] != 'deleted' && $page['visibility'] != 'none') { ?>
                            <a href="{frontendViewURL}" target="_blank" title="<?= $TEXT['VIEW'] ?> (Frontend)"><i
                                        class="fa fa-desktop" aria-hidden="true"></i></a>
                        <?php } ?>
                    </td>
                    <td class="btnup">
                        <?php if ($canMoveUp) { ?>
                            <a href="../pages/move_up.php?page_id={PAGE_ID}&amp;movekey=<?= $admin->pagesMoveKey() ?>" title="<?= $TEXT['MOVE_UP'] ?>"><i
                                        class="fa fa-chevron-circle-up" aria-hidden="true"></i></a>
                        <?php } ?>
                    </td>
                    <td class="btndown">
                        <?php if ($canMoveDown) { ?>
                            <a href="../pages/move_down.php?page_id={PAGE_ID}&amp;movekey=<?= $admin->pagesMoveKey() ?>" title="<?= $TEXT['MOVE_DOWN'] ?>"><i
                                        class="fa fa-chevron-circle-down" aria-hidden="true"></i></a>
                        <?php } ?>
                    </td>
                    <td class="btndel">
                        <?php if ($canDeleteAndModify) { ?>
                            <a href="javascript:confirm_link('PageID: {PAGE_ID}\n\n<?= $MESSAGE['PAGES_DELETE_CONFIRM'] ?>?','../pages/delete.php?page_id={pageIDKEY}');"
                               title="<?= $TEXT['DELETE'] ?>"><i class="fa fa-trash" aria-hidden="true"></i></a>
                        <?php } ?>
                    </td>
                    <td class="btnaddc">
                        <?php if ($canAddChild && $level < $levelLimit) { ?>
                            <a href="javascript:addChildPage('{PAGE_ID}');" title="<?= $HEADING['ADD_CHILD_PAGE'] ?>"><i
                                        class="fa fa-files-o" aria-hidden="true"></i></a>
                        <?php } ?>
                    </td>
                </tr>
            </table>

            <?php if ($hasChildren) { ?>
                <ul id="p<?= $page['page_id'] ?>" class="list-unstyled">
                    <?= renderPageTree($page['children'], $level + 1, $levelLimit) ?>
                </ul>
            <?php } ?>
        </li>
        <?php
        $renderedListItem = ob_get_clean();
        $output .= str_replace(array_keys($placeholders), array_values($placeholders), $renderedListItem);
    }
    return $output;
}
