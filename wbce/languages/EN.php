<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 *
 * Made whith help of Automated Language File tool Copyright heimsath.org
 */

//no direct file access
if (count(get_included_files()) ==1) {
    $z="HTTP/1.0 404 Not Found";
    header($z);
    die($z);
}

// Set the language information
$language_code = 'EN';
$language_name = 'English'; // English
$language_version = '3.2';
$language_platform = '1.3.0';
$language_author = 'Ryan Djurovich, Christian Sommer';
$language_license = 'GNU General Public License';


$MENU['ACCESS'] = 'Access';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Add-ons';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'You are here: ';
$MENU['FORGOT'] = 'Retrieve Login Details';
$MENU['GROUP'] = 'Group';
$MENU['GROUPS'] = 'Groups';
$MENU['HELP'] = 'Help';
$MENU['LANGUAGES'] = 'Languages';
$MENU['LOGIN'] = 'Login';
$MENU['LOGOUT'] = 'Log-out';
$MENU['MEDIA'] = 'Media';
$MENU['MODULES'] = 'Modules';
$MENU['PAGES'] = 'Pages';
$MENU['PREFERENCES'] = 'Preferences';
$MENU['SETTINGS'] = 'Settings';
$MENU['START'] = 'Start';
$MENU['TEMPLATES'] = 'Templates';
$MENU['USERS'] = 'Users';
$MENU['VIEW'] = 'View';


$TEXT['ACCOUNT_SIGNUP'] = 'Account Sign-Up';
$TEXT['ACTIONS'] = 'Actions';
$TEXT['ACTIVE'] = 'Active';
$TEXT['ADD'] = 'Add';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Add Section';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administration';
$TEXT['ADMINISTRATION_TOOL'] = 'Administration tool';
$TEXT['ADMINISTRATOR'] = 'Administrator';
$TEXT['ADMINISTRATORS'] = 'Administrators';
$TEXT['ADVANCED'] = 'Advanced';
$TEXT['ALLOWED_FILETYPES_ON_UPLOAD'] = 'Allowed filetypes on upload';
$TEXT['ALLOWED_VIEWERS'] = 'Allowed Viewers';
$TEXT['ALLOW_MULTIPLE_SELECTIONS'] = 'Allow Multiple Selections';
$TEXT['ANCHOR'] = 'Anchor';
$TEXT['ANONYMOUS'] = 'Anonymous';
$TEXT['APP_NAME'] = 'Application Name';
$TEXT['ARE_YOU_SURE'] = 'Are you sure?';
$TEXT['AUTHOR'] = 'Author';
$TEXT['BACK'] = 'Back';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Backup';
$TEXT['BACKUP_ALL_TABLES'] = 'Backup all tables in database';
$TEXT['BACKUP_DATABASE'] = 'Backup Database';
$TEXT['BACKUP_MEDIA'] = 'Backup Media';
$TEXT['BACKUP_WB_SPECIFIC'] = 'Backup only WB-specific tables';
$TEXT['BASIC'] = 'Basic';
$TEXT['BLOCK'] = 'Block';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Sending test mail…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Check email configuration';
$TEXT['CALENDAR'] = 'Calendar';
$TEXT['CANCEL'] = 'Cancel';
$TEXT['CAN_DELETE_HIMSELF'] = 'Can delete himself';
$TEXT['CAPTCHA_VERIFICATION'] = 'Captcha Verification';
$TEXT['CAP_EDIT_CSS'] = 'Edit CSS';
$TEXT['CHANGE'] = 'Change';
$TEXT['CHANGES'] = 'Changes';
$TEXT['CHANGE_SETTINGS'] = 'Change Settings';
$TEXT['CHARACTERS'] = 'Characters';
$TEXT['CHARSET'] = 'Charset';
$TEXT['CHECKBOX_GROUP'] = 'Checkbox Group';
$TEXT['CLOSE'] = 'Close';
$TEXT['CODE'] = 'Code';
$TEXT['CODE_SNIPPET'] = 'Code-snippet';
$TEXT['COLLAPSE'] = 'Collapse';
$TEXT['COMMENT'] = 'Comment';
$TEXT['COMMENTING'] = 'Commenting';
$TEXT['COMMENTS'] = 'Comments';
$TEXT['CREATE_FOLDER'] = 'Create Folder';
$TEXT['CURRENT'] = 'Current';
$TEXT['CURRENT_FOLDER'] = 'Current Folder';
$TEXT['CURRENT_PAGE'] = 'Current Page';
$TEXT['CURRENT_PASSWORD'] = 'Current Password';
$TEXT['CUSTOM'] = 'Custom';
$TEXT['DATABASE'] = 'Database';
$TEXT['DATE'] = 'Date';
$TEXT['DATE_FORMAT'] = 'Date Format';
$TEXT['DEFAULT'] = 'Default';
$TEXT['DEFAULT_CHARSET'] = 'Default Charset';
$TEXT['DEFAULT_TEXT'] = 'Default Text';
$TEXT['DELETE'] = 'Delete';
$TEXT['DELETED'] = 'Deleted';
$TEXT['DELETE_DATE'] = 'Delete date';
$TEXT['DELETE_ZIP'] = 'Delete zip archive after unpacking';
$TEXT['DESCRIPTION'] = 'Description';
$TEXT['DESIGNED_FOR'] = 'Designed For';
$TEXT['DIRECTORIES'] = 'Directories';
$TEXT['DIRECTORY_MODE'] = 'Directory Mode';
$TEXT['DISABLED'] = 'Disabled';
$TEXT['DISPLAY_NAME'] = 'Display Name';
$TEXT['EMAIL'] = 'Email';
$TEXT['EMAIL_ADDRESS'] = 'Email Address';
$TEXT['EMPTY_TRASH'] = 'Empty Trash';
$TEXT['ENABLED'] = 'Enabled';
$TEXT['END'] = 'End';
$TEXT['ERROR'] = 'Error';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Use system default (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Hide all errors and notices (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Show all errors and notices (development)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Show errors, hide notices';
$TEXT['EXECUTE'] = 'Execute';
$TEXT['EXPAND'] = 'Expand';
$TEXT['EXTEND_SESSION'] = 'Extend session';
$TEXT['EXTENSION'] = 'Extension';
$TEXT['FIELD'] = 'Field';
$TEXT['FILE'] = 'File';
$TEXT['FILENAME'] = 'Filename';
$TEXT['FILES'] = 'Files';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Filesystem Permissions';
$TEXT['FILE_MODE'] = 'File Mode';
$TEXT['FINISH_PUBLISHING'] = 'Finish Publishing';
$TEXT['FOLDER'] = 'Folder';
$TEXT['FOLDERS'] = 'Folders';
$TEXT['FOOTER'] = 'Footer';
$TEXT['FORGOTTEN_DETAILS'] = 'Forgotten your details?';
$TEXT['FORGOT_DETAILS'] = 'Forgot Details?';
$TEXT['FROM'] = 'From';
$TEXT['FRONTEND'] = 'Frontend';
$TEXT['FULL_NAME'] = 'Full Name';
$TEXT['FUNCTION'] = 'Function';
$TEXT['GO_TO_NEW_PAGE'] = 'Go to the new page';
$TEXT['GROUP'] = 'Group';
$TEXT['HEADER'] = 'Header';
$TEXT['HEADING'] = 'Heading';
$TEXT['HEADING_ADD_USER'] = 'Add User';
$TEXT['HEADING_MODIFY_USER'] = 'Modify User';
$TEXT['HEADING_CSS_FILE'] = 'Actual module file: ';
$TEXT['HEIGHT'] = 'Height';
$TEXT['HIDDEN'] = 'Hidden';
$TEXT['HIDE'] = 'Hide';
$TEXT['HIDE_ADVANCED'] = 'Hide Advanced Options';
$TEXT['HOME'] = 'Home';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Homepage Redirection';
$TEXT['HOME_FOLDER'] = 'Personal Folder';
$TEXT['HOME_FOLDERS'] = 'Personal Folders';
$TEXT['HOST'] = 'Host';
$TEXT['ICON'] = 'Icon';
$TEXT['IMAGE'] = 'Image';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'To install or update a language, copy the language file (for example DE.png) and the flag png (for example DE.png) to the /languages folder <strong>via FTP</strong>. Then click on the reload button.';
$TEXT['INLINE'] = 'In-line';
$TEXT['INSTALL'] = 'Install';
$TEXT['INSTALLATION'] = 'Installation';
$TEXT['INSTALLATION_PATH'] = 'Installation Path';
$TEXT['INSTALLATION_URL'] = 'Installation URL';
$TEXT['INSTALLED'] = 'installed';
$TEXT['INTRO'] = 'Intro';
$TEXT['INTRO_PAGE'] = 'Intro Page';
$TEXT['INVALID_SIGNS'] = 'must begin with a letter or has invalid signs';
$TEXT['KEYWORDS'] = 'Keywords';
$TEXT['LANGUAGE'] = 'Language';
$TEXT['LAST_UPDATED_BY'] = 'Last Updated By';
$TEXT['LENGTH'] = 'Length';
$TEXT['LEVEL'] = 'Level';
$TEXT['LICENSE'] = 'License';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix based';
$TEXT['LIST_OPTIONS'] = 'List Options';
$TEXT['LOGGED_IN'] = 'Logged-In';
$TEXT['LOGIN'] = 'Login';
$TEXT['LONG'] = 'Long';
$TEXT['LONG_TEXT'] = 'Long Text';
$TEXT['LOOP'] = 'Loop';
$TEXT['MAIN'] = 'Main';
$TEXT['MAINTENANCE_ON'] = 'Maintenance on';
$TEXT['MAINTENANCE_OFF'] = 'Maintenance off';
$TEXT['MANAGE'] = 'Manage';
$TEXT['MANAGE_GROUPS'] = 'Manage Groups';
$TEXT['MANAGE_USERS'] = 'Manage Users';
$TEXT['MATCHING'] = 'Matching';
$TEXT['MAX_SUBMISSIONS_PER_HOUR'] = 'Max. Submissions Per Hour';
$TEXT['MEDIA_DIRECTORY'] = 'Media Directory';
$TEXT['MENU'] = 'Menu';
$TEXT['MENU_ICON_0'] = 'Menu-Icon normal';
$TEXT['MENU_ICON_1'] = 'Menu-Icon hover';
$TEXT['MENU_TITLE'] = 'Menu Title';
$TEXT['MESSAGE'] = 'Message';
$TEXT['MODIFY'] = 'Modify';
$TEXT['MODIFY_CONTENT'] = 'Modify Content';
$TEXT['MODIFY_SETTINGS'] = 'Modify Settings';
$TEXT['MODULE_PERMISSIONS'] = 'Module Permissions';
$TEXT['MORE'] = 'More';
$TEXT['MOVE_DOWN'] = 'Move Down';
$TEXT['MOVE_UP'] = 'Move Up';
$TEXT['MULTIPLE_MENUS'] = 'Multiple Menus';
$TEXT['MULTISELECT'] = 'Multi-select';
$TEXT['NAME'] = 'Name';
$TEXT['NEED_CURRENT_PASSWORD'] = 'Please confirm the changes with your current password before submitting the form';
$TEXT['NEED_TO_LOGIN'] = 'Need to log-in?';
$TEXT['NEW_PASSWORD'] = 'New Password';
$TEXT['NEW_WINDOW'] = 'New Window';
$TEXT['NEXT'] = 'Next';
$TEXT['NEXT_PAGE'] = 'Next Page';
$TEXT['NO'] = 'No';
$TEXT['NONE'] = 'None';
$TEXT['NONE_FOUND'] = 'None Found';
$TEXT['NOT_FOUND'] = 'Not Found';
$TEXT['NOT_INSTALLED'] = 'not installed';
$TEXT['NO_IMAGE_SELECTED'] = 'no image selected';
$TEXT['NO_RESULTS'] = 'No Results';
$TEXT['OF'] = 'Of';
$TEXT['OLDWBCE'] = '<b style="color:red">New version of WBCE CMS is available, please update to </b>';
$TEXT['ON'] = 'On';
$TEXT['OPEN'] = 'Open';
$TEXT['OPTION'] = 'Option';
$TEXT['OTHERS'] = 'Others';
$TEXT['OUT_OF'] = 'Out Of';
$TEXT['OVERWRITE_EXISTING'] = 'Overwrite existing';
$TEXT['PAGE'] = 'Page';
$TEXT['PAGES_DIRECTORY'] = 'Pages Directory';
$TEXT['PAGES_PERMISSION'] = 'Pages Permission';
$TEXT['PAGES_PERMISSIONS'] = 'Pages Permissions';
$TEXT['PAGE_EXTENSION'] = 'Page Extension';
$TEXT['PAGE_ICON'] = 'Page Image';
$TEXT['PAGE_ICON_DIR'] = 'Path pages/menu images';
$TEXT['PAGE_LANGUAGES'] = 'Multilingual website';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Page Level Limit';
$TEXT['PAGE_SPACER'] = 'Page Spacer';
$TEXT['PAGE_TITLE'] = 'Page Title';
$TEXT['PAGE_TRASH'] = 'Page Trash';
$TEXT['PARENT'] = 'Parent';
$TEXT['PASSWORD'] = 'Password';
$TEXT['PATH'] = 'Path';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP Error Reporting Level';
$TEXT['PLEASE_LOGIN'] = 'Please login';
$TEXT['PLEASE_SELECT'] = 'Please select';
$TEXT['POST'] = 'Post';
$TEXT['POSTS_PER_PAGE'] = 'Posts Per Page';
$TEXT['POST_FOOTER'] = 'Post Footer';
$TEXT['POST_HEADER'] = 'Post Header';
$TEXT['PREVIOUS'] = 'Previous';
$TEXT['PREVIOUS_PAGE'] = 'Previous Page';
$TEXT['PRIVATE'] = 'Private';
$TEXT['PRIVATE_VIEWERS'] = 'Private Viewers';
$TEXT['PROFILES_EDIT'] = 'Change the profile';
$TEXT['PUBLIC'] = 'Public';
$TEXT['PUBL_END_DATE'] = 'End date';
$TEXT['PUBL_START_DATE'] = 'Start date';
$TEXT['RADIO_BUTTON_GROUP'] = 'Radio Button Group';
$TEXT['READ'] = 'Read';
$TEXT['READ_MORE'] = 'Read More';
$TEXT['REDIRECT_AFTER'] = 'Redirect after (ms)';
$TEXT['REGISTERED'] = 'Registered';
$TEXT['REGISTERED_VIEWERS'] = 'Registered Viewers';
$TEXT['RELOAD'] = 'Reload';
$TEXT['RELOAD_PAGE'] = 'Reload page';
$TEXT['REMAINING'] = 'Remaining';
$TEXT['REMEMBER_ME'] = 'Remember Me';
$TEXT['RENAME'] = 'Rename';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'No upload for this filetypes';
$TEXT['REQUIRED'] = 'Required';
$TEXT['REQUIREMENT'] = 'Requirement';
$TEXT['RESET'] = 'Reset';
$TEXT['RESIZE'] = 'Re-size';
$TEXT['RESIZE_IMAGE_TO'] = 'Resize Image To';
$TEXT['RESTORE'] = 'Restore';
$TEXT['RESTORE_DATABASE'] = 'Restore Database';
$TEXT['RESTORE_MEDIA'] = 'Restore Media';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Re-type New Password';
$TEXT['RETYPE_PASSWORD'] = 'Re-type Password';
$TEXT['SAME_WINDOW'] = 'Same Window';
$TEXT['SAVE'] = 'Save';
$TEXT['SEARCH'] = 'Search';
$TEXT['SEARCHING'] = 'Searching';
$TEXT['SECTION'] = 'Section';
$TEXT['SECTION_BLOCKS'] = 'Section Blocks';
$TEXT['SEC_ANCHOR'] = 'Section-Anchor text';
$TEXT['SELECT_BOX'] = 'Select Box';
$TEXT['SEND_DETAILS'] = 'Send Details';
$TEXT['SEND_TESTMAIL'] = 'To verify that the email settings are working properly, you can send a test email to the email adress above by clicking on the button. Please notice that you have to save the settings at first.';
$TEXT['SEPARATE'] = 'Separate';
$TEXT['SEPERATOR'] = 'Separator';
$TEXT['SERVER_EMAIL'] = 'Server Email';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Server Operating System';
$TEXT['SESSION_IDENTIFIER'] = 'Session Identifier';
$TEXT['SETTINGS'] = 'Settings';
$TEXT['SHORT'] = 'Short';
$TEXT['SHORT_TEXT'] = 'Short Text';
$TEXT['SHOW'] = 'Show';
$TEXT['SHOW_ADVANCED'] = 'Show Advanced Options';
$TEXT['SIGNUP'] = 'Sign-up';
$TEXT['SIZE'] = 'Size';
$TEXT['SMART_LOGIN'] = 'Smart Login';
$TEXT['START'] = 'Start';
$TEXT['START_PUBLISHING'] = 'Start Publishing';
$TEXT['SUBJECT'] = 'Subject';
$TEXT['SUBMISSIONS'] = 'Submissions';
$TEXT['SUBMISSIONS_STORED_IN_DATABASE'] = 'Submissions Stored In Database';
$TEXT['SUBMISSION_ID'] = 'Submission ID';
$TEXT['SUBMITTED'] = 'Submitted';
$TEXT['SUCCESS'] = 'Success';
$TEXT['SYSTEM_DEFAULT'] = 'System Default';
$TEXT['SYSTEM_PERMISSIONS'] = 'System Permissions';
$TEXT['TABLE_PREFIX'] = 'Table Prefix';
$TEXT['TARGET'] = 'Target';
$TEXT['TARGET_FOLDER'] = 'Target folder';
$TEXT['TEMPLATE'] = 'Template';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Template Permissions';
$TEXT['TEXT'] = 'Text';
$TEXT['TEXTAREA'] = 'Textarea';
$TEXT['TEXTFIELD'] = 'Textfield';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['THEME_COPY_CURRENT'] = 'Copy backend theme.';
$TEXT['THEME_NEW_NAME'] = 'Name of the new Theme';
$TEXT['THEME_CURRENT'] = 'current active theme';
$TEXT['THEME_START_COPY'] = 'copy';
$TEXT['THEME_IMPORT_HTT'] = 'Import additional templates';
$TEXT['THEME_SELECT_HTT'] = 'select templates';
$TEXT['THEME_NOMORE_HTT'] = 'no more available';
$TEXT['THEME_START_IMPORT'] = 'import';
$TEXT['TIME'] = 'Time';
$TEXT['TIMEZONE'] = 'Timezone';
$TEXT['TIME_FORMAT'] = 'Time Format';
$TEXT['TITLE'] = 'Title';
$TEXT['TO'] = 'To';
$TEXT['TOP_FRAME'] = 'Top Frame';
$TEXT['TRASH_EMPTIED'] = 'Trash Emptied';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Edit the CSS definitions in the textarea below.';
$TEXT['TYPE'] = 'Type';
$TEXT['UNDER_CONSTRUCTION'] = 'Under Construction';
$TEXT['UNINSTALL'] = 'Uninstall';
$TEXT['UNKNOWN'] = 'Unknown';
$TEXT['UNLIMITED'] = 'Unlimited';
$TEXT['UNZIP_FILE'] = 'Upload and unpack a zip archive';
$TEXT['UP'] = 'Up';
$TEXT['UPGRADE'] = 'Upgrade';
$TEXT['UPLOAD_FILES'] = 'Upload File(s)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'User';
$TEXT['USERNAME'] = 'Loginname';
$TEXT['USERS_ACTIVE'] = 'User is set active';
$TEXT['USERS_CAN_SELFDELETE'] = 'User can delete himself';
$TEXT['USERS_CHANGE_SETTINGS'] = 'User can change his own settings';
$TEXT['USERS_DELETED'] = 'User is marked as deleted';
$TEXT['USERS_FLAGS'] = 'User-Flags';
$TEXT['USERS_PROFILE_ALLOWED'] = 'User can create extended profile';
$TEXT['VERIFICATION'] = 'Verification';
$TEXT['VERSION'] = 'Version';
$TEXT['VIEW'] = 'View';
$TEXT['VIEW_DELETED_PAGES'] = 'View Deleted Pages';
$TEXT['VIEW_DETAILS'] = 'View Details';
$TEXT['VISIBILITY'] = 'Visibility';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Default From Mail';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Default Sender Name';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Please specify a default "FROM" address and "SENDER" name below. It is recommended to use a FROM address like: <strong>admin@yourdomain.com</strong>. Some mail provider (e.g. <em>mail.com</em>) may reject mails with a FROM: address like <em>name@mail.com</em> sent via a foreign relay to avoid spam.<br /><br />The default values are only used if no other values are specified by WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Mail Routine';
$TEXT['WBMAILER_NOTICE'] = '<strong>SMTP Mailer Settings:</strong><br />The settings below are only required if you want to send mails via <abbr title="Simple mail transfer protocol">SMTP</abbr>. If you do not know your SMTP host or you are not sure about the required settings, simply stay with the default mail routine: PHP MAIL.';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentication';
$TEXT['WBMAILER_SMTP_AUTH_NOTICE'] = 'only activate if your SMTP host requires authentication';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP Host';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP Password';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP Loginname';
$TEXT['WEBSITE'] = 'Website';
$TEXT['WEBSITE_DESCRIPTION'] = 'Website Description';
$TEXT['WEBSITE_FOOTER'] = 'Website Footer';
$TEXT['WEBSITE_HEADER'] = 'Website Header';
$TEXT['WEBSITE_KEYWORDS'] = 'Website Keywords';
$TEXT['WEBSITE_TITLE'] = 'Website Title';
$TEXT['WELCOME_BACK'] = 'Welcome back';
$TEXT['WIDTH'] = 'Width';
$TEXT['WINDOW'] = 'Window';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'World-writeable file permissions';
$TEXT['WRITE'] = 'Write';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG Editor';
$TEXT['WYSIWYG_STYLE'] = 'WYSIWYG Style';
$TEXT['YES'] = 'Yes';
$TEXT['SELECT_ALL'] = 'select all';
$TEXT['DESELECT_ALL'] = 'deselect all';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Add-On requirements not met';
$HEADING['ADD_CHILD_PAGE'] = 'Add child page';
$HEADING['ADD_GROUP'] = 'Add Group';
$HEADING['ADD_GROUPS'] = 'Add Groups';
$HEADING['ADD_HEADING'] = 'Add Heading';
$HEADING['ADD_PAGE'] = 'Add Page';
$HEADING['ADD_USER'] = 'Add User';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administration Tools';
$HEADING['BROWSE_MEDIA'] = 'Browse Media';
$HEADING['CREATE_FOLDER'] = 'Create Folder';
$HEADING['DEFAULT_SETTINGS'] = 'Default Settings';
$HEADING['DELETED_PAGES'] = 'Deleted Pages';
$HEADING['FILESYSTEM_SETTINGS'] = 'Filesystem Settings';
$HEADING['GENERAL_SETTINGS'] = 'General Settings';
$HEADING['INSTALL_LANGUAGE'] = 'Install Language';
$HEADING['INSTALL_MODULE'] = 'Install Module';
$HEADING['INSTALL_TEMPLATE'] = 'Install Template';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Execute language files manually';
$HEADING['INVOKE_MODULE_FILES'] = 'Execute module files manually';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Execute template files manually';
$HEADING['LANGUAGE_DETAILS'] = 'Language Details';
$HEADING['MANAGE_SECTIONS'] = 'Manage Sections';
$HEADING['MODIFY_ADVANCED_PAGE_SETTINGS'] = 'Modify Advanced Page Settings';
$HEADING['MODIFY_DELETE_GROUP'] = 'Modify/Delete Group';
$HEADING['MODIFY_DELETE_PAGE'] = 'Modify/Delete Page';
$HEADING['MODIFY_DELETE_USER'] = 'Modify/Delete User';
$HEADING['MODIFY_GROUP'] = 'Modify Group';
$HEADING['MODIFY_GROUPS'] = 'Modify Groups';
$HEADING['MODIFY_INTRO_PAGE'] = 'Modify Intro Page';
$HEADING['MODIFY_PAGE'] = 'Modify Page';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Modify Page Settings';
$HEADING['MODIFY_USER'] = 'Modify User';
$HEADING['MODULE_DETAILS'] = 'Module Details';
$HEADING['MY_EMAIL'] = 'My Email';
$HEADING['MY_PASSWORD'] = 'My Password';
$HEADING['MY_SETTINGS'] = 'My Settings';
$HEADING['SEARCH_SETTINGS'] = 'Search Settings';
$HEADING['SEO_SETTINGS'] = 'SEO Settings';
$HEADING['SERVER_SETTINGS'] = 'Server Settings';
$HEADING['TEMPLATE_DETAILS'] = 'Template Details';
$HEADING['UNINSTALL_LANGUAGE'] = 'Uninstall Language';
$HEADING['UNINSTALL_MODULE'] = 'Uninstall Module';
$HEADING['UNINSTALL_TEMPLATE'] = 'Uninstall Template';
$HEADING['UPGRADE_LANGUAGE'] = 'Language register/upgrading';
$HEADING['UPLOAD_FILES'] = 'Upload File(s)';
$HEADING['WBMAILER_SETTINGS'] = 'Mailer Settings';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>PLEASE NOTE:</b> currently the mailer settings below are being overriden by settings in the file <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />'
                                        . 'In order to use the mailer settings below you\'ll need to disable the array in named file.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Error while updating the Add-On information.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Languages reloaded successfully';
$MESSAGE['ADDON_MANUAL_FTP_LANGUAGE'] = '<strong>ATTENTION!</strong> For safety reasons uploading languages files in the folder/languages/ only by FTP and use the Upgrade function for registering or updating.';
$MESSAGE['ADDON_MANUAL_FTP_WARNING'] = 'Warning: Existing module database entries will get lost.';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'When modules are uploaded via FTP (not recommended), the module installation functions <code>install</code>, <code>upgrade</code> or <code>uninstall</code> will not be executed automatically. Those modules may not work correct or do not uninstall properly.<br /><br />You can execute the module functions manually for modules uploaded via FTP below.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Warning: Existing module database entries will get lost. Only use this option if you experience problems with modules uploaded via FTP.';
$MESSAGE['ADDON_MANUAL_RELOAD_WARNING'] = 'Warning: Existing module database entries will get lost.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Modules reloaded successfully';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Overwrite newer Files';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Add-on installation failed. Your system does not fulfill the requirements of this Add-on. To make this Add-on working on your system, please fix the issues summarized below.';
$MESSAGE['ADDON_RELOAD'] = 'Update database with information from Add-on files (e.g. after FTP upload).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Templates reloaded successfully';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Insufficient privileges to be here';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Password cannot be reset more than once per hour, sorry';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Unable to email password, please contact system administrator';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'The email that you entered cannot be found in the database';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'The password of this account cannot be reset here. Please contact the administrator.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Please enter your email address below';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Your loginname and password have been sent to your email address';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Sorry, no active content to display';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Sorry, you do not have permissions to view this page';
$MESSAGE['GENERIC_ALREADY_INSTALLED'] = 'Already installed';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Unable to write to the target directory';
$MESSAGE['GENERIC_BE_PATIENT'] = 'Please be patient.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Unistalling this module failed or is not allowed.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Cannot uninstall core modules!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Cannot Uninstall: the selected file is in use';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_TMPL'] = '<br /><br />{{type}} <b>{{type_name}}</b> could not be uninstalled, because it is still in use on {{pages}}.<br /><br />';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_TMPL_PAGES'] = 'this page;these pages';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Can\'t uninstall the template <b>{{name}}</b>, because it is the default template!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Can\'t uninstall the template <b>{{name}}</b>, because it is the default backend theme!';
$MESSAGE['GENERIC_CANNOT_UNZIP'] = 'Cannot unzip file';
$MESSAGE['GENERIC_CANNOT_UPLOAD'] = 'Cannot upload file';
$MESSAGE['GENERIC_COMPARE'] = ' successfully';
$MESSAGE['GENERIC_ERROR_OPENING_FILE'] = 'Error opening file.';
$MESSAGE['GENERIC_FAILED_COMPARE'] = ' failed';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Please note that the file you upload must be of the following format:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Please note that the file you upload must be in one of the following formats:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Please go back and fill-in all fields';
$MESSAGE['GENERIC_FORGOT_OPTIONS'] = 'You have selected no choice!';
$MESSAGE['GENERIC_INSTALLED'] = 'Installed successfully';
$MESSAGE['GENERIC_INVALID'] = 'The file you uploaded is invalid';
$MESSAGE['GENERIC_INVALID_ADDON_FILE'] = 'Invalid WBCE CMS installation file. Please check the *.zip format.';
$MESSAGE['GENERIC_INVALID_LANGUAGE_FILE'] = 'Invalid WBCE CMS language file. Please check the text file.';
$MESSAGE['GENERIC_INVALID_MODULE_FILE'] = 'Invalid WBCE CMS module file. Please check the text file.';
$MESSAGE['GENERIC_INVALID_TEMPLATE_FILE'] = 'Invalid WBCE CMS template file. Please check the text file.';
$MESSAGE['GENERIC_IN_USE'] = ' but used in ';
$MESSAGE['GENERIC_MISSING_ARCHIVE_FILE'] = 'Missing Archiv file!';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'The module is not installed properly!';
$MESSAGE['GENERIC_NOT_COMPARE'] = ' not possibly';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Not installed';
$MESSAGE['GENERIC_NOT_UPGRADED'] = 'Actualization not possibly';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Please be patient, this might take a while.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Please check back soon...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Security offense! Access denied!';
$MESSAGE['GENERIC_SECURITY_OFFENSE'] = 'Security offense! data storing was refused!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Uninstalled successfully';
$MESSAGE['GENERIC_UPGRADED'] = 'Upgraded successfully';
$MESSAGE['GENERIC_VERSION_COMPARE'] = 'Version comparison';
$MESSAGE['GENERIC_VERSION_GT'] = 'Upgrade necessary!';
$MESSAGE['GENERIC_VERSION_LT'] = 'Downgrade';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Website Under Construction';
$MESSAGE['GENERIC_WEBSITE_LOCKED'] = 'this site is temporarily down for maintenance';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'This group still has members.';
$MESSAGE['GROUPS_ADDED'] = 'Group added successfully';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Are you sure you want to delete the selected group (Only groups whithout users assigned may be deleted)?';
$MESSAGE['GROUPS_DELETED'] = 'Group deleted successfully';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Group name is blank';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Group name already exists';
$MESSAGE['GROUPS_NO_GROUPS_FOUND'] = 'No groups found';
$MESSAGE['GROUPS_SAVED'] = 'Group saved successfully';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Loginname or password incorrect';
$MESSAGE['LOGIN_BLOCKED'] = 'You have been temporarily blocked due to too many failed login attempts. Please try again later.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Too Many Login Attempts';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Please enter your loginname and password below';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Please enter a password';
$MESSAGE['LOGIN_PASSWORD_TOO_LONG'] = 'Supplied password to long';
$MESSAGE['LOGIN_PASSWORD_TOO_SHORT'] = 'Supplied password to short';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Please enter a loginname';
$MESSAGE['LOGIN_USERNAME_TOO_LONG'] = 'Supplied loginname to long';
$MESSAGE['LOGIN_USERNAME_TOO_SHORT'] = 'Supplied loginname to short';
$MESSAGE['MEDIA_BLANK_EXTENSION'] = 'You did not enter a file extension';
$MESSAGE['MEDIA_BLANK_NAME'] = 'You did not enter a new name';
$MESSAGE['MEDIA_CANNOT_DELETE_DIR'] = 'Cannot delete the selected folder';
$MESSAGE['MEDIA_CANNOT_DELETE_FILE'] = 'Cannot delete the selected file';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Rename unsuccessful';
$MESSAGE['MEDIA_CONFIRM_DELETE'] = 'Are you sure you want to delete the following file or folder?';
$MESSAGE['MEDIA_DELETED_DIR'] = 'Folder deleted successfully';
$MESSAGE['MEDIA_DELETED_FILE'] = 'File deleted successfully';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Specified directory does not exist or is not allowed.';
$MESSAGE['MEDIA_DIR_DOES_NOT_EXIST'] = 'Directory does not exist';
$MESSAGE['MEDIA_DIR_DOT_DOT_SLASH'] = 'Cannot include ../ in the folder name';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'A folder matching the name you entered already exists';
$MESSAGE['MEDIA_DIR_MADE'] = 'Folder created successfully';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Unable to create folder';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'A file matching the name you entered already exists';
$MESSAGE['MEDIA_FILE_NOT_FOUND'] = 'File not found';
$MESSAGE['MEDIA_NAME_DOT_DOT_SLASH'] = 'Cannot include ../ in the name';
$MESSAGE['MEDIA_NAME_INDEX_PHP'] = 'Cannot use index.php as the name';
$MESSAGE['MEDIA_NO_FILE_UPLOADED'] = 'No file was received';
$MESSAGE['MEDIA_NONE_FOUND'] = 'No media found in the current folder';
$MESSAGE['MEDIA_RENAMED'] = 'Rename successful';
$MESSAGE['MEDIA_SINGLE_UPLOADED'] = ' file was successfully uploaded';
$MESSAGE['MEDIA_TARGET_DOT_DOT_SLASH'] = 'Cannot have ../ in the folder target';
$MESSAGE['MEDIA_UPLOADED'] = ' files were successfully uploaded';
$MESSAGE['MOD_FORM_EXCESS_SUBMISSIONS'] = 'Sorry, this form has been submitted too many times so far this hour. Please retry in the next hour.';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'The captcha that you entered is incorrect. ';
$MESSAGE['MOD_FORM_REQUIRED_FIELDS'] = 'You must enter details for the following fields';
$MESSAGE['PAGES_ADDED'] = 'Page added successfully';
$MESSAGE['PAGES_ADDED_HEADING'] = 'Page heading added successfully';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Please enter a menu title';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Please enter a page title';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Error creating access file in the /pages directory (insufficient privileges)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Error deleting access file in the /pages directory (insufficient privileges)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Error re-ordering page';
$MESSAGE['PAGES_DELETED'] = 'Page deleted successfully';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Are you sure you want to delete the selected page (and all of its sub-pages)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'You do not have permissions to modify this page';
$MESSAGE['PAGES_INTRO_LINK'] = 'Click HERE to modify the intro page';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Cannot write to file /pages/intro.php (insufficient privileges)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Intro page saved successfully';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Last modification by';
$MESSAGE['PAGES_NOT_FOUND'] = 'Page not found';
$MESSAGE['PAGES_NOT_SAVED'] = 'Error saving page';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'A page with the same or similar title exists';
$MESSAGE['PAGES_REORDERED'] = 'Page re-ordered successfully';
$MESSAGE['PAGES_RESTORED'] = 'Page restored successfully';
$MESSAGE['PAGES_RETURN_TO_PAGES'] = 'Return to pages';
$MESSAGE['PAGES_SAVED'] = 'Page saved successfully';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Page settings saved successfully';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Section properties saved successfully';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'The password you entered is incorrect. <br /><b>You need to confirm with your current password</b>.';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Details saved successfully';
$MESSAGE['PREFERENCES_EMAIL_UPDATED'] = 'Email updated successfully';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Invalid password chars used';
$MESSAGE['PREFERENCES_LOCKED'] = 'The data of this account can only be changed by the administrator.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Password changed successfully';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'The change of the record has missed.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'The changed record was updated successfully.';
$MESSAGE['RECORD_NEW_FAILED'] = 'Adding a new record has missed.';
$MESSAGE['RECORD_NEW_SAVED'] = 'New record was added successfully.';
$MESSAGE['SESSION_EXPIRED'] = 'Your session has expired. Reload the page and log in again – changes you have not saved yet will be lost.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Your session has expired – your last action was not carried out, nothing was saved. Reload the page and log in again.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Your session will expire in %s. Save your changes or extend the session.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'This page has been open too long and its security key has expired – your last action was not carried out. Reload the page and try again.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d left';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d over';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'This value is not valid';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Please Note: Pressing this button resets all unsaved changes';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'This field is required';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 belongs to STARTTLS, port 465 to SSL/TLS. Choose the matching encryption or port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'This is a placeholder address (example.com, .test, .invalid …): no email can be sent from or received at it.';
$MESSAGE['SETTINGS_SAVED'] = 'Settings saved successfully';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Unable to open the configuration file';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Cannot write to configuration file';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Please note: this is only recommended for testing environments';
$MESSAGE['SIGNUP2_ADMIN_INFO'] = '
A new user was registered.

Loginname: {LOGIN_NAME}
UserId: {LOGIN_ID}
E-Mail: {LOGIN_EMAIL}
IP-Adress: {LOGIN_IP}
Registration date: {SIGNUP_DATE}

----------------------------------------
This message was automatic generated!';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hello {LOGIN_DISPLAY_NAME},

This mail was sent because the forgot password function has been applied to your account.

Your new {LOGIN_WEBSITE_TITLE} login details are:

Loginname: {LOGIN_NAME}
Password: {LOGIN_PASSWORD}

Your password has been reset to the one above.
This means that your old password will no longer work anymore!
If you\'ve got any questions or problems within the new login-data
you should contact the website-team or the admin of {LOGIN_WEBSITE_TITLE}.
Please remember to clean you browser-cache before using the new one to avoid unexpected fails.

------------------------------------
This message was automatic generated';
$MESSAGE['SIGNUP2_BODY_LOGIN_INFO'] = '
Hello {LOGIN_DISPLAY_NAME},

Welcome to our {LOGIN_WEBSITE_TITLE}.

Your {LOGIN_WEBSITE_TITLE} login details are:
Loginname: {LOGIN_NAME}
Password: {LOGIN_PASSWORD}

Please:
if you have received this message by an error, please delete it immediately!

-------------------------------------
This message was automatic generated!';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Your login details...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'You must enter an email address';
$MESSAGE['START_CURRENT_USER'] = 'You are currently logged in as:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Warning, Installation Directory Still Exists!';
$MESSAGE['START_VAR_EXPOSED'] = 'The directory var/ (logs, backups, caches) can be read over the web.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess is present, but the web server does not apply it.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess is missing and could not be created — upload it or make var/ writable.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Close var/ in the web server configuration:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'No access to the server configuration? Send these lines to your hosting provider.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Uploaded SVG, HTML and XML files are not protected.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Opened directly in the browser, such a file can run script with your rights. The web server does not apply media/.htaccess: the headers Content-Security-Policy (sandbox) and X-Content-Type-Options (nosniff) do not arrive. Add them in the web server configuration:';
$MESSAGE['START_UPGRADE_SCRIPT_EXISTS'] = 'Please delete the file "upgrade-script.php" from your webspace.';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'The integrity check failed, please contact the administrator or the WBCE forum';
$MESSAGE['START_WB_URL_SLASH'] = 'Please remove the trailing slash from WB_URL in config.php file!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Welcome to WBCE CMS Administration';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Please note: to change the template you must go to the Settings section';
$MESSAGE['TESTMAIL_SUCCESS'] = "The mail server accepted the test email to <code>%s</code>. Please check that inbox: only an email arriving there shows that everything works.";
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = "The test email to <code>%s</code> was handed to the server's mail function (PHP mail). Whether it is delivered, only the inbox shows.";
$MESSAGE['TESTMAIL_REASON'] = "Reason: %s";
$MESSAGE['TESTMAIL_RECIPIENT'] = "The test email goes to %s";
$MESSAGE['TESTMAIL_FAILURE'] = "The test email could not be sent to <code>%s</code>.<br />Please check your settings and try again.";
$MESSAGE['TESTMAIL_TIMEOUT'] = "The mail server does not answer. Check the encryption and the port (STARTTLS: 587, SSL/TLS: 465).";
$MESSAGE['THEME_COPY_CURRENT'] = 'Copy the current active theme and save it with a new name.';
$MESSAGE['THEME_ALREADY_EXISTS'] = 'This new theme descriptor already exists.';
$MESSAGE['THEME_INVALID_SOURCE_DESTINATION'] = 'Invalid descriptor for the new theme given!';
$MESSAGE['THEME_DESTINATION_READONLY'] = 'No rights to create new theme directory!';
$MESSAGE['THEME_IMPORT_HTT'] = 'Import additional templates into the current active theme.<br />Use these templates to overwrite the corresponding default template.';
$MESSAGE['UPLOAD_ERR_OK'] = 'File were successful uploaded';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'The uploaded file was only partially uploaded';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'No file was uploaded';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Missing a temporary folder';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Failed to write file to disk';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'File upload stopped by extension';
$MESSAGE['UNKNOW_UPLOAD_ERROR'] = 'Unknown upload error';
$MESSAGE['USERS_ADDED'] = 'User added successfully';
$MESSAGE['USERS_CANT_SELFDELETE'] = 'Function rejected, You can not delete yourself!';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Please note: only enter values in the above fields if you want to change the password';
$MESSAGE['USERS_CONFIRM_DELETE'] = 'Are you sure you want to delete the selected user?';
$MESSAGE['USERS_DELETED'] = 'User deleted successfully';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'The email you entered is already in use';
$MESSAGE['USERS_INVALID_EMAIL'] = 'The email address you entered is invalid';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'No group was selected';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'The passwords you entered do not match';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'The password you entered was too short';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'The password you entered is too long (at most 72 characters)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Another account already uses this display name';
$MESSAGE['USERS_SAVED'] = 'User saved successfully';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'The loginname you entered is already taken';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'The loginname you entered was too short';
$MESSAGE['INVALID_SESSION_NAME'] = 'The session ID you entered contains invalid characters. Only small letters, numbers and a dash are allowed.';


$OVERVIEW['ADMINTOOLS'] = 'Access the WBCE CMS administration tools...';
$OVERVIEW['GROUPS'] = 'Manage user groups and their system permissions...';
$OVERVIEW['HELP'] = 'Got a questions? Find your answer...';
$OVERVIEW['LANGUAGES'] = 'Manage WBCE CMS languages...';
$OVERVIEW['MEDIA'] = 'Manage files stored in the media folder...';
$OVERVIEW['MODULES'] = 'Manage WBCE CMS modules...';
$OVERVIEW['PAGES'] = 'Manage your websites pages...';
$OVERVIEW['PREFERENCES'] = 'Change preferences such as email address, password, etc...';
$OVERVIEW['SETTINGS'] = 'Changes settings for WBCE CMS...';
$OVERVIEW['START'] = 'Administration overview';
$OVERVIEW['TEMPLATES'] = 'Change the look and feel of your website with templates...';
$OVERVIEW['USERS'] = 'Manage users who can log-in to WBCE CMS...';
$OVERVIEW['VIEW'] = 'Quickly view and browse your website in a new window...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Detected %s "%s".';
$SIGNAL['ADDON_STAGED']          = 'The %s "%s" was uploaded — ready to install.';
$SIGNAL['ADDON_UNSTAGED']        = 'The %s "%s" was uninstalled and moved to the staging area.';
$SIGNAL['ADDON_DELETED']         = 'The %s "%s" was permanently deleted.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Could not permanently delete %s "%s" — check permissions.';
$SIGNAL['ADDON_ACTIVATED']       = 'The %s "%s" was activated.';
$SIGNAL['ADDON_DEACTIVATED']     = 'The %s "%s" was deactivated.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = 'Archive for %s "%s" extracted successfully.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = 'Extraction failed for %s "%s".';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Blocked by CodeVet: %s "%s" contains disallowed code and was not staged.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet notice for %s "%s": flagged but not blocked — please review the source.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = 'The %s "%s" was downloaded successfully.';
$SIGNAL['ADDON_FETCH_ERROR']     = 'Download failed for %s "%s".';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s "%s": requirement met.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s "%s": requirement not met — installation aborted.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = 'The %s "%s" was installed successfully.';
$SIGNAL['ADDON_UPDATED_OK']      = 'The %s "%s" was updated successfully.';
$SIGNAL['ADDON_DB_ERROR']        = '%s "%s": a database error occurred.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s "%s": script executed successfully.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s "%s": no script found (skipped).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s "%s": script reported an error.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = 'The %s "%s" was removed from disk.';
$SIGNAL['ADDON_REMOVE_ERROR']    = 'Could not remove %s "%s" from disk — check permissions.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s "%s": reloaded from disk successfully.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Cannot uninstall %s "%s" — it is still in active use.';
$SIGNAL['ADDON_IS_CORE']         = 'Cannot uninstall %s "%s" — this is a core component.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Cannot uninstall %s "%s" — it is currently the active default.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Cannot write to %s "%s" — check folder permissions.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = 'The %s "%s" is already at the current version.';
$SIGNAL['ADDON_TYPE_module']      = 'module';
$SIGNAL['ADDON_TYPE_template']    = 'template';
$SIGNAL['ADDON_TYPE_language']    = 'language';
$SIGNAL['ADDON_UPDATE_AVAILABLE']= 'An update is available for %s "%s".';
$SIGNAL['ADDON_UP_TO_DATE']      = 'The %s "%s" is up to date.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = 'The %s "%s" was not found.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s "%s": info.php is missing or invalid.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Upload error for "%s": see details below.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Upload error: "%s" exceeds the server\'s upload size limit.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Upload error: "%s" exceeds the form\'s size limit.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Upload error: "%s" was only partially uploaded.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Upload error: no file was selected.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Upload error: the server\'s temporary folder is missing.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Upload error: could not write "%s" to disk.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Upload error: a PHP extension stopped the upload of "%s".';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Upload error: an unknown error occurred for "%s".';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Directory `%s` and all its contents were removed successfully.';
$SIGNAL['RM_FILE_OK']                = 'File `%s` was removed successfully.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'The path `%s` does not exist.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'The directory `%s` exists but is not readable.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Could not remove `%s` (permission issue, file locked, or other error).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Permission denied while trying to access `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Could not remove the directory `%s` or one of the files inside it.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'The name of the website. It appears in the browser tab and in search results whenever a page has no title of its own.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Default <meta:description> for all pages that have none of their own. Search engines often show it as the text below the result.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Default keywords <meta:keywords>, separated by commas. The major search engines hardly use them any more.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Text or HTML the template outputs in its header area, e.g. a slogan. Whether and where it appears is up to the template.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Text or HTML for the template\'s footer, e.g. a copyright notice or a link to the legal notice. Whether and where it appears is up to the template.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'When on, deleted pages stay in the page tree, marked as deleted, and can be restored. When off, a deleted page is gone for good at once.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Shows a separate entry page (intro) first when the domain is called, before the start page. When off, it can no longer be reached by visitors or search engines.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Every user gets a folder of their own in the media area and sees only that folder. Administrators still see everything.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'How deeply pages may be nested. With 1 there are only top-level pages, no subpages.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'When on, every page can be given a language in its settings.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Pages can be assigned to one of several menus of the template, e.g. the main or the footer menu. The template must offer more than one menu.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Allows adding several sections (modules) to a page, removing them and changing their order. When off, every page keeps the sections it has.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sections can be assigned to a layout area of the template, e.g. "Content" or "Sidebar". The template must offer more than one block.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'When on, calling the domain redirects to the address of the first page. When off, the first page appears directly under the domain.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Visitors can log in on the website, e.g. for private pages or pages visible to registered users only.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'The group self-registered users are put in. "Disabled" switches self-registration off. (The administrators group is never offered.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'The login form on the website gets random field names on every call. This makes automated login attempts and browser autofill harder. The backend login is not affected.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'How long a message stays on screen after saving before going back, in milliseconds. 0 means at once, -1 means no automatic redirect (back button).';
$HINT['SETTINGS_SEARCH']                     = 'Who may use the website\'s search. Everything else about the search is in the WBCE Search admin tool.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'The default language of the website and the backend. Users can choose their own in their preferences.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'The time zone in which dates and times are shown. Users can choose their own in their preferences.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'This is a fixed offset from an earlier version, without daylight saving time. Please choose your actual time zone (e.g. Europe/Berlin).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'How dates are shown as long as a user has not chosen a format of their own.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'How times are shown as long as a user has not chosen a format of their own.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'The template of the website. Single pages can use a different template in their settings.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'The template of the backend administration area.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'The editor for text sections. "None" shows a plain text field for raw HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'The character encoding of the output. UTF-8 covers all languages; changing it does not convert existing content.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Which PHP errors and warnings appear on the page. On a public website they should be suppressed (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'The name of the session cookie. Lowercase letters, digits, underscore and hyphen only. Changing it logs out every user.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Prefix for the section anchors, e.g. "wbce_" gives "#wbce_12". Leave empty to output no anchors.';
$HINT['SETTINGS_PAGE_SPACER']                = 'This character replaces spaces in the addresses of new pages, e.g. "-": "About us" becomes "about-us".';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'The folder for the page files, e.g. "/pages". Existing pages are not moved when it changes.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'The folder for uploaded files, e.g. "/media". Existing files are not moved when it changes.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'The file extension of the page files, usually ".php". Applies to newly created pages only.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'The operating system of the web server. Windows has no Unix file permissions, so their fields are hidden then.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'File extensions that may not be uploaded in the media area, separated by commas. Patterns such as "ph.*?" cover several extensions.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'The access permissions WBCE gives new files.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'The access permissions WBCE gives new directories.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Sender of all system emails (forgotten password, registration, forms). Best a real mailbox on your own domain, or the mails easily end up as spam.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'The name the recipient sees as the sender.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '"PHP MAIL" uses the server\'s mail function. "SMTP" sends through a mail server of your own and usually arrives more reliably.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'The address of the mail server, e.g. "smtp.example.com".';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'The port of the mail server, usually 587 (STARTTLS) or 465 (SSL/TLS); choosing the encryption fills it in. Empty means the default.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'The encryption of the connection to the mail server. It must match the port.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Switch on if the mail server requires a login. That is almost always the case.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'The user name for the mail server, usually the full email address.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'The password for the mail server. Leave empty to keep the stored one.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'You sign in with it. Only an administrator can change it.';