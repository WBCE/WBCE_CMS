<?php
/**
 * @file     languages.php
 * @package  LinkWidget
 * @author   Christian M. Stefan (https://www.wbeasy.de)
 * @license  GNU GPL2
 *
 * @brief    Texts of the link dialog (namespace LINK_WIDGET), same wording as tinymce_wbce's link
 *           dialog. Loaded by LinkWidgetConfig::labels() via Lang::loadLanguage(); EN is the base,
 *           the active language only lists what differs. A new language = a new block here.
 */

return [

    'EN' => [
        'LINK_WIDGET' => [
            'LINK'           => 'Link',
            'INTERNAL_LINK'  => 'Internal link',
            'EMAIL'          => 'Email',
            'PHONE'          => 'Phone',
            'URL'            => 'URL',
            'SEARCH'         => 'Search (ID or title)…',
            'PAGE_ITEM'      => 'Or a specific item on this page',
            'TEXT'           => 'Text to display',
            'TITLE'          => 'Title',
            'TARGET'         => 'Target',
            'CSS_CLASS'      => 'Class',
            'REL'            => 'Rel',
            'SELF'           => 'Same window',
            'BLANK'          => 'New window',
            'TOP'            => 'Break out of frameset',
            'SUBJECT'        => 'Subject',
            'MESSAGE'        => 'Message',
            'IMAGE'          => 'Media',
            'IMAGE_URL'      => 'File URL',
            'CHOOSE_IMAGE'   => 'Choose file…',
            'STYLE'          => 'Style (inline CSS)',
            'INSERT'         => 'Insert',
            'CANCEL'         => 'Cancel',
            'DIALOG_TITLE'   => 'Insert/edit link',
        ],
    ],

    'DE' => [
        'LINK_WIDGET' => [
            'INTERNAL_LINK'  => 'Interner Link',
            'EMAIL'          => 'E-Mail',
            'PHONE'          => 'Telefon',
            'SEARCH'         => 'Seite suchen (ID oder Titel)…',
            'PAGE_ITEM'      => 'Oder ein bestimmtes Element auf dieser Seite',
            'TEXT'           => 'Linktext',
            'TITLE'          => 'Titel',
            'TARGET'         => 'Ziel',
            'CSS_CLASS'      => 'Klasse',
            'SELF'           => 'Gleiches Fenster',
            'BLANK'          => 'Neues Fenster',
            'TOP'            => 'Frameset sprengen',
            'SUBJECT'        => 'Betreff',
            'MESSAGE'        => 'Nachricht',
            'IMAGE_URL'      => 'Datei-URL',
            'CHOOSE_IMAGE'   => 'Datei wählen…',
            'INSERT'         => 'Einfügen',
            'CANCEL'         => 'Abbrechen',
            'DIALOG_TITLE'   => 'Link einfügen/bearbeiten',
            'IMAGE'          => 'Medien',
        ],
    ],
];
