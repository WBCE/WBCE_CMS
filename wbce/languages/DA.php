<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit http://wbce.org to learn more and to join the community.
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
$language_code = 'DA';
$language_name = 'Danish'; // Dansk
$language_version = '2.8';
$language_platform = '2.8.x';
$language_author = 'Allan Christensen';
$language_license = 'GNU General Public License';


$MENU['ACCESS'] = 'Adgang';
$MENU['ADDON'] = 'Tilføjelse';
$MENU['ADDONS'] = 'Tilføjelser';
$MENU['ADMINTOOLS'] = 'Admin-værktøjer';
$MENU['BREADCRUMB'] = 'Du er her: ';
$MENU['FORGOT'] = 'Send login oplysninger';
$MENU['GROUP'] = 'Gruppe';
$MENU['GROUPS'] = 'Grupper';
$MENU['HELP'] = 'Hjælp';
$MENU['LANGUAGES'] = 'Sprog';
$MENU['LOGIN'] = 'Log ind';
$MENU['LOGOUT'] = 'Log ud';
$MENU['MEDIA'] = 'Medie-filer';
$MENU['MODULES'] = 'Moduler';
$MENU['PAGES'] = 'Sider';
$MENU['PREFERENCES'] = 'Præferencer';
$MENU['SETTINGS'] = 'Indstillinger';
$MENU['START'] = 'Hjem';
$MENU['TEMPLATES'] = 'Skabeloner';
$MENU['USERS'] = 'Brugere';
$MENU['VIEW'] = 'Vis';


$TEXT['ACCOUNT_SIGNUP'] = 'Kontoregistrering';
$TEXT['ACTIONS'] = 'Handlinger';
$TEXT['ACTIVE'] = 'Aktiv';
$TEXT['ADD'] = 'Tilføj';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Tilføj sektion';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administrér';
$TEXT['ADMINISTRATION_TOOL'] = 'Administrationsværktøjer';
$TEXT['ADMINISTRATOR'] = 'Administrator';
$TEXT['ADMINISTRATORS'] = 'Administratorer';
$TEXT['ADVANCED'] = 'Avanceret';
$TEXT['ALLOWED_FILETYPES_ON_UPLOAD'] = 'Tilladte filtyper ved overførsel';
$TEXT['ALLOWED_VIEWERS'] = 'Tilladte brugere';
$TEXT['ALLOW_MULTIPLE_SELECTIONS'] = 'Tillad flere valg samtidig';
$TEXT['ANCHOR'] = 'Bogmærke';
$TEXT['ANONYMOUS'] = 'Anonym';
$TEXT['APP_NAME'] = 'Applikationsnavn';
$TEXT['ARE_YOU_SURE'] = 'Er du sikker?';
$TEXT['AUTHOR'] = 'Udvikler/forfatter';
$TEXT['BACK'] = 'Tilbage';
$TEXT['BACKUP'] = 'Backup';
$TEXT['BACKUP_ALL_TABLES'] = 'Lav backup af alle tabeller i databasen';
$TEXT['BACKUP_DATABASE'] = 'Backup af database';
$TEXT['BACKUP_MEDIA'] = 'Lav backup af medie-filer';
$TEXT['BACKUP_WB_SPECIFIC'] = 'Lav kun backup af WB-specifikke tabeller';
$TEXT['BASIC'] = 'Basisindstillinger';
$TEXT['BLOCK'] = 'Blok';
$TEXT['CALENDAR'] = 'Kalender';
$TEXT['CANCEL'] = 'Annullér';
$TEXT['CAN_DELETE_HIMSELF'] = 'Kan slette sig selv';
$TEXT['CAPTCHA_VERIFICATION'] = 'Captcha verifikation';
$TEXT['CAP_EDIT_CSS'] = 'Rediger CSS';
$TEXT['CHANGE'] = 'Ret';
$TEXT['CHANGES'] = 'Ændringer';
$TEXT['CHANGE_SETTINGS'] = 'Skift indstillinger';
$TEXT['CHARSET'] = 'Tegnsæt';
$TEXT['CHECKBOX_GROUP'] = 'Afkrydsningsgruppe';
$TEXT['CLOSE'] = 'Luk';
$TEXT['CODE'] = 'Kode';
$TEXT['CODE_SNIPPET'] = 'Kodestump';
$TEXT['COLLAPSE'] = 'Fold sammen';
$TEXT['COMMENT'] = 'Kommentar';
$TEXT['COMMENTING'] = 'Kommentere';
$TEXT['COMMENTS'] = 'Kommentarer';
$TEXT['CREATE_FOLDER'] = 'Opret mappe';
$TEXT['CURRENT'] = 'Nuværende';
$TEXT['CURRENT_FOLDER'] = 'Nuværende mappe';
$TEXT['CURRENT_PAGE'] = 'Nuværende side';
$TEXT['CURRENT_PASSWORD'] = 'Nuværende adgangskode';
$TEXT['CUSTOM'] = 'Brugerdefineret';
$TEXT['DATABASE'] = 'Database';
$TEXT['DATE'] = 'Dato';
$TEXT['DATE_FORMAT'] = 'Datoformat';
$TEXT['DEFAULT'] = 'Standard';
$TEXT['DEFAULT_CHARSET'] = 'Standard tegnsæt';
$TEXT['DEFAULT_TEXT'] = 'Standardtekst';
$TEXT['DELETE'] = 'Slet';
$TEXT['DELETED'] = 'Slettet';
$TEXT['DELETE_DATE'] = 'Slet dato';
$TEXT['DELETE_ZIP'] = 'Slet zip-arkiv efter udpakning';
$TEXT['DESCRIPTION'] = 'Beskrivelse';
$TEXT['DESIGNED_FOR'] = 'Designet til';
$TEXT['DIRECTORIES'] = 'Biblioteker (mapper)';
$TEXT['DIRECTORY_MODE'] = 'Bibliotekstilstand';
$TEXT['DISABLED'] = 'Deaktiveret';
$TEXT['DISPLAY_NAME'] = 'Vis navn';
$TEXT['EMAIL'] = 'Email-adresse';
$TEXT['EMAIL_ADDRESS'] = 'Email-adresse';
$TEXT['EMPTY_TRASH'] = 'Tøm papirkurv';
$TEXT['ENABLED'] = 'Aktiveret';
$TEXT['END'] = 'Slut';
$TEXT['ERROR'] = 'Der opstod en fejl';
$TEXT['EXECUTE'] = 'Udfør';
$TEXT['EXPAND'] = 'Fold ud';
$TEXT['EXTENSION'] = 'Udvidelse';
$TEXT['FIELD'] = 'Felt';
$TEXT['FILE'] = 'Fil';
$TEXT['FILES'] = 'Filer';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Filesystem - Tilladelser';
$TEXT['FILE_MODE'] = 'Filtilstand';
$TEXT['FINISH_PUBLISHING'] = 'Afslut offentliggørelse';
$TEXT['FOLDER'] = 'Mappe';
$TEXT['FOLDERS'] = 'Mapper';
$TEXT['FOOTER'] = 'Fod (bund)';
$TEXT['FORGOTTEN_DETAILS'] = 'Har du glemt dine login-oplysninger?';
$TEXT['FORGOT_DETAILS'] = 'Glemt login-oplysninger?';
$TEXT['FROM'] = 'Fra';
$TEXT['FRONTEND'] = 'Websted (vis siden)';
$TEXT['FULL_NAME'] = 'Fulde navn';
$TEXT['FUNCTION'] = 'Funktion';
$TEXT['GROUP'] = 'Gruppe';
$TEXT['HEADER'] = 'Hoved (overligger)';
$TEXT['HEADING'] = 'Overskrift';
$TEXT['HEADING_CSS_FILE'] = 'Aktuel modulfil: ';
$TEXT['HEIGHT'] = 'Højde';
$TEXT['HIDDEN'] = 'Skjult';
$TEXT['HIDE'] = 'Skjul';
$TEXT['HIDE_ADVANCED'] = 'Skjul avancerede indstillinger';
$TEXT['HOME'] = 'Hjem';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Viderestilling af hjemmeside';
$TEXT['HOME_FOLDER'] = 'Personlig folder';
$TEXT['HOME_FOLDERS'] = 'Personlige foldere';
$TEXT['HOST'] = 'Vært';
$TEXT['ICON'] = 'Ikon';
$TEXT['IMAGE'] = 'Billede';
$TEXT['INLINE'] = 'Indbygget';
$TEXT['INSTALL'] = 'Installér';
$TEXT['INSTALLATION'] = 'Installation';
$TEXT['INSTALLATION_PATH'] = 'Installationssti';
$TEXT['INSTALLATION_URL'] = 'Installations URL';
$TEXT['INSTALLED'] = 'installeret';
$TEXT['INTRO'] = 'Introduktion';
$TEXT['INTRO_PAGE'] = 'Intro-side';
$TEXT['INVALID_SIGNS'] = 'skal begynde med et bogstav eller indeholder ugyldige tegn';
$TEXT['KEYWORDS'] = 'Nøgleord';
$TEXT['LANGUAGE'] = 'Sprog';
$TEXT['LAST_UPDATED_BY'] = 'Sidst opdateret af:';
$TEXT['LENGTH'] = 'Længde';
$TEXT['LEVEL'] = 'Niveau';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix baseret';
$TEXT['LIST_OPTIONS'] = 'Vis valgmuligheder';
$TEXT['LOGGED_IN'] = 'Logget ind';
$TEXT['LOGIN'] = 'Log ind';
$TEXT['LONG'] = 'Lang';
$TEXT['LONG_TEXT'] = 'Lang tekst';
$TEXT['LOOP'] = 'Liste';
$TEXT['MAIN'] = 'Hovedoversigt';
$TEXT['MAINTENANCE_ON'] = 'MaVedligeholdelse fravalgt';
$TEXT['MAINTENANCE_OFF'] = 'Vedligeholdelse tilvalgt';
$TEXT['MANAGE'] = 'Administrér';
$TEXT['MANAGE_GROUPS'] = 'Administrér grupper';
$TEXT['MANAGE_USERS'] = 'Administrér brugere';
$TEXT['MATCHING'] = 'Matchende';
$TEXT['MAX_SUBMISSIONS_PER_HOUR'] = 'Max. indsendte bidrag pr. time';
$TEXT['MEDIA_DIRECTORY'] = 'Mediebibliotek (mappe)';
$TEXT['MENU'] = 'Menu';
$TEXT['FILENAME'] = 'Filename';
$TEXT['MENU_ICON_0'] = 'Menu-ikon normal';
$TEXT['MENU_ICON_1'] = 'Menu-ikon sværende';
$TEXT['MENU_TITLE'] = 'Menutitel';
$TEXT['MESSAGE'] = 'Indlæg';
$TEXT['MODIFY'] = 'Ret';
$TEXT['MODIFY_CONTENT'] = 'Ret indhold';
$TEXT['MODIFY_SETTINGS'] = 'Skift indstillinger';
$TEXT['MODULE_PERMISSIONS'] = 'Modulrettigheder';
$TEXT['MORE'] = 'Mere';
$TEXT['MOVE_DOWN'] = 'Flyt ned';
$TEXT['MOVE_UP'] = 'Flyt op';
$TEXT['MULTIPLE_MENUS'] = 'Flere menuer';
$TEXT['MULTISELECT'] = 'Multi-valg';
$TEXT['NAME'] = 'Navn';
$TEXT['NEED_CURRENT_PASSWORD'] = 'Bekræft med nuværende adgangskode';
$TEXT['NEED_TO_LOGIN'] = 'Brug for at logge ind?';
$TEXT['NEW_PASSWORD'] = 'Ny adgangskode';
$TEXT['NEW_WINDOW'] = 'Nyt vindue';
$TEXT['NEXT'] = 'Næste';
$TEXT['NEXT_PAGE'] = 'Næste side';
$TEXT['NO'] = 'Nej';
$TEXT['NONE'] = 'Usynlig';
$TEXT['NONE_FOUND'] = 'Ingen fundet';
$TEXT['NOT_FOUND'] = 'Ikke fundet';
$TEXT['NOT_INSTALLED'] = 'ikke installeret';
$TEXT['NO_IMAGE_SELECTED'] = 'intet billede valgt';
$TEXT['NO_RESULTS'] = 'Intet fundet';
$TEXT['OF'] = 'af';
$TEXT['ON'] = 'D.';
$TEXT['OPEN'] = 'Åben';
$TEXT['OPTION'] = 'Mulighed';
$TEXT['OTHERS'] = 'Andre';
$TEXT['OUT_OF'] = 'ud af i alt';
$TEXT['OVERWRITE_EXISTING'] = 'Overskriv eksisterende';
$TEXT['PAGE'] = 'Side';
$TEXT['PAGES_DIRECTORY'] = 'Sidebibliotek (mappe)';
$TEXT['PAGES_PERMISSION'] = 'Sideadgang';
$TEXT['PAGES_PERMISSIONS'] = 'Sideadgange';
$TEXT['PAGE_EXTENSION'] = 'Side-udvidelse';
$TEXT['PAGE_ICON'] = 'Sidebillede';
$TEXT['PAGE_ICON_DIR'] = 'Sti til sider/menu billeder';
$TEXT['PAGE_LANGUAGES'] = 'Sprog';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Max. sideantal';
$TEXT['PAGE_SPACER'] = 'Side pladsmarkør';
$TEXT['PAGE_TITLE'] = 'Titel på side';
$TEXT['PAGE_TRASH'] = 'Papirkurv til sider';
$TEXT['PARENT'] = 'Overliggende niveau';
$TEXT['PASSWORD'] = 'Adgangskode';
$TEXT['PATH'] = 'Sti';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP fejlrapporteringsniveau';
$TEXT['PLEASE_LOGIN'] = 'Log ind';
$TEXT['PLEASE_SELECT'] = 'Vælg venligst';
$TEXT['POST'] = 'Indlæg';
$TEXT['POSTS_PER_PAGE'] = 'Indlæg pr. side';
$TEXT['POST_FOOTER'] = 'Fod (bund) på indlæg';
$TEXT['POST_HEADER'] = 'Hoved på indlæg';
$TEXT['PREVIOUS'] = 'Forrige';
$TEXT['PREVIOUS_PAGE'] = 'Forrige side';
$TEXT['PRIVATE'] = 'Privat';
$TEXT['PRIVATE_VIEWERS'] = 'Private besøgende';
$TEXT['PROFILES_EDIT'] = 'Ret profil';
$TEXT['PUBLIC'] = 'Offentlig';
$TEXT['PUBL_END_DATE'] = 'Slutdato';
$TEXT['PUBL_START_DATE'] = 'Startdato';
$TEXT['RADIO_BUTTON_GROUP'] = 'Radioknap-gruppe';
$TEXT['READ'] = 'Læs';
$TEXT['READ_MORE'] = 'Læs mere';
$TEXT['REDIRECT_AFTER'] = 'Videresend efter';
$TEXT['REGISTERED'] = 'Registrerede';
$TEXT['REGISTERED_VIEWERS'] = 'Registrerede brugere';
$TEXT['RELOAD'] = 'Opdatér';
$TEXT['REMEMBER_ME'] = 'Husk mig';
$TEXT['RENAME'] = 'Omdøb';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Omdøb filer under opload';
$TEXT['REQUIRED'] = 'Krævet';
$TEXT['REQUIREMENT'] = 'Krav';
$TEXT['RESET'] = 'Nulstil';
$TEXT['RESIZE'] = 'Skift størrelse';
$TEXT['RESIZE_IMAGE_TO'] = 'Forstør/formindsk billede til';
$TEXT['RESTORE'] = 'Gendannelse';
$TEXT['RESTORE_DATABASE'] = 'Gendan database';
$TEXT['RESTORE_MEDIA'] = 'Gendan medie-filer';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Skriv ny adgangskode igen';
$TEXT['RETYPE_PASSWORD'] = 'Indtast adgangskode igen';
$TEXT['SAME_WINDOW'] = 'Samme vindue';
$TEXT['SAVE'] = 'Gem';
$TEXT['SEARCH'] = 'Søg';
$TEXT['SEARCHING'] = 'Søgefunktion';
$TEXT['SECTION'] = 'Sektion';
$TEXT['SECTION_BLOCKS'] = 'Sektionsblokke';
$TEXT['SEC_ANCHOR'] = 'Sektionsankertekst';
$TEXT['SELECT_BOX'] = 'Afkrydsningsboks';
$TEXT['SEND_DETAILS'] = 'Send oplysninger';
$TEXT['SEPARATE'] = 'Separat';
$TEXT['SEPERATOR'] = 'Separator';
$TEXT['SERVER_EMAIL'] = 'Server email';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Server operativsystem';
$TEXT['SESSION_IDENTIFIER'] = 'Sessions-ID';
$TEXT['SETTINGS'] = 'Indstillinger';
$TEXT['SHORT'] = 'Kort';
$TEXT['SHORT_TEXT'] = 'Kort tekst';
$TEXT['SHOW'] = 'Vis';
$TEXT['SHOW_ADVANCED'] = 'Vis avancerede indstillnger';
$TEXT['SIGNUP'] = 'Registrering';
$TEXT['SIZE'] = 'Størrelse';
$TEXT['SMART_LOGIN'] = 'Smart Log-ind';
$TEXT['START'] = 'Start';
$TEXT['START_PUBLISHING'] = 'Start offentliggørelse';
$TEXT['SUBJECT'] = 'Emne';
$TEXT['SUBMISSIONS'] = 'Indsendte bidrag';
$TEXT['SUBMISSIONS_STORED_IN_DATABASE'] = 'Indsendte bidrag gemt i databasen';
$TEXT['SUBMISSION_ID'] = 'Tilmeldings-ID';
$TEXT['SUBMITTED'] = 'Indsendt';
$TEXT['SUCCESS'] = 'Oplysninger gemt';
$TEXT['SYSTEM_DEFAULT'] = 'Systemstandard';
$TEXT['SYSTEM_PERMISSIONS'] = 'Systemrettigheder';
$TEXT['TABLE_PREFIX'] = 'Tabelpræfix';
$TEXT['TARGET'] = 'Mål';
$TEXT['TARGET_FOLDER'] = 'Mappeplacering';
$TEXT['TEMPLATE'] = 'Skabelon';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Skabelon-tilladelser';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Tekstområde';
$TEXT['TEXTFIELD'] = 'Tekstfelt';
$TEXT['THEME'] = 'Backend-tema';
$TEXT['TIME'] = 'Tid';
$TEXT['TIMEZONE'] = 'Tidszone';
$TEXT['TIME_FORMAT'] = 'Tidsformat';
$TEXT['TITLE'] = 'Titel';
$TEXT['TO'] = 'Til';
$TEXT['TOP_FRAME'] = 'Top frame';
$TEXT['TRASH_EMPTIED'] = 'Papirkurv tømt';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Rediger CSS definitioner i tekstfeltet nedenfor';
$TEXT['TYPE'] = 'Type';
$TEXT['UNDER_CONSTRUCTION'] = 'Under konstruktion';
$TEXT['UNINSTALL'] = 'Afinstallér';
$TEXT['UNKNOWN'] = 'Ukendt';
$TEXT['UNLIMITED'] = 'Ubegrænset';
$TEXT['UNZIP_FILE'] = 'Overfør og udpak et zip-arkiv';
$TEXT['UP'] = 'Op';
$TEXT['UPGRADE'] = 'Upgrade';
$TEXT['UPLOAD_FILES'] = 'Overfør fil(er)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Bruger';
$TEXT['USERNAME'] = 'Loginname';
$TEXT['USERS_ACTIVE'] = 'Brugeren er sat aktiv';
$TEXT['USERS_CAN_SELFDELETE'] = 'Brugeren kan slette sig selv';
$TEXT['USERS_CHANGE_SETTINGS'] = 'Brugeren kan slette egne indstillinger';
$TEXT['USERS_DELETED'] = 'Brugeren er slettemarkeret';
$TEXT['USERS_FLAGS'] = 'Brugermærker';
$TEXT['USERS_PROFILE_ALLOWED'] = 'Brugeren kan lave udvidet profil';
$TEXT['VERIFICATION'] = 'Indtast verifikationstal';
$TEXT['VERSION'] = 'Version';
$TEXT['VIEW'] = 'Se';
$TEXT['VIEW_DELETED_PAGES'] = 'Vis slettede sider';
$TEXT['VIEW_DETAILS'] = 'Se oplysninger';
$TEXT['VISIBILITY'] = 'Synlighed';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Standard fra-adresse';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Standard afsendernavn';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Angiv standard "FRA"-adresse og "AFSENDER"-navn nedenfor. Det anbefales at angive FRA-adresse som: <strong>admin@dit-domæne.dk</strong>. Nogle udbydere (f.eks. <em>mail.com</em>) kan afvise emails med en FRA-adresse som <em>navn@mail.com</em>, hvis de er sendt via en anden udbyder, for at undgå spam.<br /><br />Standardværdierne benyttes kun, hvis ingen andre værdier angives i WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Mailprogram';
$TEXT['WBMAILER_NOTICE'] = '<strong>SMTP mail-program indstillinger:</strong><br />Indstillingerne nedenfor er kun nødvendige, hvis du vil sende emails via <abbr title="Simple mail transfer protocol">SMTP</abbr>. Hvis du ikke kender adressen på din SMTP-vært eller de krævede indstillinger, så hold dig til standardprogrammet, PHP MAIL.';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP brugeradgangskontrol';
$TEXT['WBMAILER_SMTP_AUTH_NOTICE'] = '- skal kun anvendes hvis din SMTP-vært bruger adgangskontrol';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP-vært';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP adgangskode';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP Loginname';
$TEXT['WEBSITE'] = 'Websted';
$TEXT['WEBSITE_DESCRIPTION'] = 'Beskrivelse af dit websted';
$TEXT['WEBSITE_FOOTER'] = 'Webstedsfod (bund)';
$TEXT['WEBSITE_HEADER'] = 'Webstedshoved';
$TEXT['WEBSITE_KEYWORDS'] = 'Webstedsnøgleord';
$TEXT['WEBSITE_TITLE'] = 'Titel på dit websted';
$TEXT['WELCOME_BACK'] = 'Velkommen igen';
$TEXT['WIDTH'] = 'Bredde';
$TEXT['WINDOW'] = 'Vindue';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Globale skriverettigheder';
$TEXT['WRITE'] = 'Skriv';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG-editor';
$TEXT['WYSIWYG_STYLE'] = 'WYSIWYG-stil';
$TEXT['YES'] = 'Ja';
$TEXT['THEME_COPY_CURRENT'] = 'Copy backend theme.';
$TEXT['THEME_NEW_NAME'] = 'Name of the new Theme';
$TEXT['THEME_CURRENT'] = 'current active theme';
$TEXT['THEME_START_COPY'] = 'copy';
$TEXT['THEME_IMPORT_HTT'] = 'Import additional templates';
$TEXT['THEME_SELECT_HTT'] = 'select templates';
$TEXT['THEME_NOMORE_HTT'] = 'no more available';
$TEXT['THEME_START_IMPORT'] = 'import';
// PHP error levels (since WBCE 1.3.0)
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Use system default (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Hide all errors and notices (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Show all errors and notices (development)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Show errors, hide notices';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Add-On krav er ikke opfyldt';
$HEADING['ADD_CHILD_PAGE'] = 'Tilføj underside';
$HEADING['ADD_GROUP'] = 'Tilføj gruppe';
$HEADING['ADD_GROUPS'] = 'Tilføj grupper';
$HEADING['ADD_HEADING'] = 'Tilføj overskrift';
$HEADING['ADD_PAGE'] = 'Tilføj side';
$HEADING['ADD_USER'] = 'Tilføj bruger';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administrationsværktøjer';
$HEADING['BROWSE_MEDIA'] = 'Gennemse medie-mappe';
$HEADING['CREATE_FOLDER'] = 'Opret mappe';
$HEADING['DEFAULT_SETTINGS'] = 'Standard indstillinger';
$HEADING['DELETED_PAGES'] = 'Slettede sider';
$HEADING['FILESYSTEM_SETTINGS'] = 'Filsystem-indstillinger';
$HEADING['GENERAL_SETTINGS'] = 'Generelle indstillinger';
$HEADING['INSTALL_LANGUAGE'] = 'Installér sprog';
$HEADING['INSTALL_MODULE'] = 'Installér modul';
$HEADING['INSTALL_TEMPLATE'] = 'Installér skabelon';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Håndter sprogfiler manuelt';
$HEADING['INVOKE_MODULE_FILES'] = 'Håndter modulfiler manuelt';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Håndter skabelonfiler manuelt';
$HEADING['LANGUAGE_DETAILS'] = 'Info om sprog';
$HEADING['MANAGE_SECTIONS'] = 'Administrér sektioner';
$HEADING['MODIFY_ADVANCED_PAGE_SETTINGS'] = 'Rediger avancerede indstillinger for hjemmesiden';
$HEADING['MODIFY_DELETE_GROUP'] = 'Ret/slet gruppe';
$HEADING['MODIFY_DELETE_PAGE'] = 'Ret/slet side';
$HEADING['MODIFY_DELETE_USER'] = 'Ret/slet bruger';
$HEADING['MODIFY_GROUP'] = 'Ret gruppe';
$HEADING['MODIFY_GROUPS'] = 'Ret grupper';
$HEADING['MODIFY_INTRO_PAGE'] = 'Rediger intro-side';
$HEADING['MODIFY_PAGE'] = 'Rediger side';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Rediger side-indstillinger';
$HEADING['MODIFY_USER'] = 'Ret bruger';
$HEADING['MODULE_DETAILS'] = 'Info om modul';
$HEADING['MY_EMAIL'] = 'Min email-adresse';
$HEADING['MY_PASSWORD'] = 'Min adgangskode';
$HEADING['MY_SETTINGS'] = 'Mine indstillinger';
$HEADING['SEARCH_SETTINGS'] = 'Søge-indstillinger';
$HEADING['SERVER_SETTINGS'] = 'Server-indstillinger';
$HEADING['TEMPLATE_DETAILS'] = 'Info om skabelon';
$HEADING['UNINSTALL_LANGUAGE'] = 'Afinstallér sprog';
$HEADING['UNINSTALL_MODULE'] = 'Afinstallér modul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Afinstallér skabelon';
$HEADING['UPGRADE_LANGUAGE'] = 'Sprogopgradering';
$HEADING['UPLOAD_FILES'] = 'Overfør fil(er)';
$HEADING['WBMAILER_SETTINGS'] = 'E-mail-indstillinger';


$MESSAGE['ADDON_ERROR_RELOAD'] = 'Fejl under opdatering af tilføjelse.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Sprog indlæst';
$MESSAGE['ADDON_MANUAL_FTP_LANGUAGE'] = '<strong>PAS På!</strong> Af sikkerhedsgrunde bør sprogfiler kun indlæses i folderen /languages/ med FTP, og opgraderingsfunktionen bør bruges til registrering/opdatering.';
$MESSAGE['ADDON_MANUAL_FTP_WARNING'] = 'Advarsel: Eksisterende moduler i databasen vil gå tabt. ';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Når moduler overføres med FTP (anbefales ikke), udføres installatonsfunktionerne  <code>installer</code>, <code>opgrader</code> eller <code>afinstaller</code> ikke automatisk. Modulerne vil måske ikke fungere korrekt eller bliver rigtigt afinstallerett.<br /><br />Du kan nedenfor udføre modulfunktionerne manuelt for moduler, der er overført via FTP.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Advarsel: Eksisterende moduler i databasen vil gå tabt. Brug kun denne funktion, hvis du oplever problemer med moduler, der er overført med FTP.';
$MESSAGE['ADDON_MANUAL_RELOAD_WARNING'] = 'Advarsel: Eksisterende moduler i databasen vil gå tabt. ';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduler er genindlæst';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Overskriv nyere filer';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Installation af tilf&oring;jelsen mislykkedes. Dit system opfylder ikke kravene til denne tilf&oring;jelse. For at få denne tilføjelse til at virke i dit system, skal du rette de forhold, der opregnes nedenfor.';
$MESSAGE['ADDON_RELOAD'] = 'Opdater databasen med information fra tilføjelsesfiler (f.eks. efter FTP-overførsel).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Skabeloner genindlæst';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Du har ikke den nødvendige adgang til dette område';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Adgangskode kan kun nulstilles 1 gang i timen - beklager!';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Kunne ikke sende din adgangskode til din email-adresse - Kontakt en systemadministrator';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Den email-adresse du indtastede findes ikke i vores database';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Indtast din email-adresse nedenfor';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Your loginname and password have been sent to your email address';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Beklager - intet aktivit indhold at vise';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Beklager - du har ikke adgang til at se denne side';
$MESSAGE['GENERIC_ALREADY_INSTALLED'] = 'Er allerede installeret';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kan ikke skrive i det valgte modtagebibliotek (mappe)';
$MESSAGE['GENERIC_BE_PATIENT'] = 'Hav lidt tålmodighed';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Kan ikke afinstallere';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Kan ikke afinstallere: Den valgte fil er i brug';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_TMPL'] = '<br /><br />{{type}} <b>{{type_name}}</b> kan ikke afinstalleres, da den stadig bruges på {{pages}}.<br /><br />';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_TMPL_PAGES'] = 'denne side/disse sider';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Kan ikke afinstallere skabelonen <b>{{name}}</b>, da den er standardskabelonen!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'kan ikek afinstallere skabelonen <b>{{name}}</b>, da den er standard administrator-skabelon!';
$MESSAGE['GENERIC_CANNOT_UNZIP'] = 'Kan ikke udpakke fil';
$MESSAGE['GENERIC_CANNOT_UPLOAD'] = 'Kunne ikke overføre filen';
$MESSAGE['GENERIC_COMPARE'] = ' uden fejl';
$MESSAGE['GENERIC_ERROR_OPENING_FILE'] = 'Fejl ved åbning af filen.';
$MESSAGE['GENERIC_FAILED_COMPARE'] = ' mislykkedes';
$MESSAGE['GENERIC_FILE_TYPE'] = 'OBS: Vær opmærksom på at den fil du vil overføre skal være i flg. format:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'OBS: Vær opmærksom på at den fil du vil overføre skal være i et af flg. formater:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Gå venligst tilbage og udfyld alle felter';
$MESSAGE['GENERIC_FORGOT_OPTIONS'] = 'Du har intet valgt!';
$MESSAGE['GENERIC_INSTALLED'] = 'Installeret';
$MESSAGE['GENERIC_INVALID'] = 'Filen du overførte er fejlbehæftet';
$MESSAGE['GENERIC_INVALID_ADDON_FILE'] = 'WBCE CMS installationsfil ikke i korrekt format. Kontroller *.zip formatet.';
$MESSAGE['GENERIC_INVALID_LANGUAGE_FILE'] = 'WBCE CMS sprogfil ikke i korrekt format. Kontroller tekstfilen.';
$MESSAGE['GENERIC_INVALID_MODULE_FILE'] = 'WBCE CMS modulfil ikke gyldig. Kontroller tekstfilen.';
$MESSAGE['GENERIC_INVALID_TEMPLATE_FILE'] = 'WBCE CMS skabelon ikke gyldig. Kontroller tekstfilen.';
$MESSAGE['GENERIC_IN_USE'] = ' men bruges i ';
$MESSAGE['GENERIC_MISSING_ARCHIVE_FILE'] = 'Arkivfil mangler!';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modulet er ikke korrekt installeret!';
$MESSAGE['GENERIC_NOT_COMPARE'] = ' ikke mulig';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Ikke installeret';
$MESSAGE['GENERIC_NOT_UPGRADED'] = 'Opdatering ikke mulig';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Vær tålmodig, dette kan godt vare et stykke tid.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Kom venligst igen senere...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Sikerhedsbrud! Adgang afslået!';
$MESSAGE['GENERIC_SECURITY_OFFENSE'] = 'Sikerhedsbrud! Lagring nægtet!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Afinstalleret';
$MESSAGE['GENERIC_UPGRADED'] = 'Opgraderet';
$MESSAGE['GENERIC_VERSION_COMPARE'] = 'Versionssammenligning';
$MESSAGE['GENERIC_VERSION_GT'] = 'Opgraderng nødvending!';
$MESSAGE['GENERIC_VERSION_LT'] = 'Nedgraderng';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Websted under konstruktion';
$MESSAGE['GENERIC_WEBSITE_LOCKED'] = 'Dette websted er midlertidigt lukket på grund af vedligeholdelse';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'This group still has members.';
$MESSAGE['GROUPS_ADDED'] = 'Gruppen er tilføjet';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Er du helt sikker på du vil slette denne gruppe (og alle brugere som tilhører den)?';
$MESSAGE['GROUPS_DELETED'] = 'Gruppen er slettet';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Gruppenavn er ikke udfyldt';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Gruppens navn findes allerede';
$MESSAGE['GROUPS_NO_GROUPS_FOUND'] = 'Der blev ikke fundet nogen grupper';
$MESSAGE['GROUPS_SAVED'] = 'Gruppen er gemt';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Loginname or password incorrect';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Please enter your loginname and password below';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Angiv en adgangskode ';
$MESSAGE['LOGIN_PASSWORD_TOO_LONG'] = 'Den indtastede adgangskode er for LANG';
$MESSAGE['LOGIN_PASSWORD_TOO_SHORT'] = 'Den indtastede adgangskode er for KORT';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Please enter a loginname';
$MESSAGE['LOGIN_USERNAME_TOO_LONG'] = 'Supplied loginname to long';
$MESSAGE['LOGIN_USERNAME_TOO_SHORT'] = 'Supplied loginname to short';
$MESSAGE['MEDIA_BLANK_EXTENSION'] = 'Du har ikke angivet en filtype';
$MESSAGE['MEDIA_BLANK_NAME'] = 'Du indtastede ikke et nyt navn';
$MESSAGE['MEDIA_CANNOT_DELETE_DIR'] = 'Kan ikke slette valgte bibliotek (mappe)';
$MESSAGE['MEDIA_CANNOT_DELETE_FILE'] = 'Kan ikke slette den valgte fil';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Omdøbning kunne ikke udføres';
$MESSAGE['MEDIA_CONFIRM_DELETE'] = 'Er du sikker på du ønsker at slette flg. fil/bibliotek (mappe)?';
$MESSAGE['MEDIA_DELETED_DIR'] = 'Bibliotek (mappe) slettet';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Filen er slettet';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Specified directory does not exist or is not allowed.';
$MESSAGE['MEDIA_DIR_DOES_NOT_EXIST'] = 'Mappen eksisterer ikke';
$MESSAGE['MEDIA_DIR_DOT_DOT_SLASH'] = 'Kan ikke inkludere ../ i mappenavnet';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Der findes allerede et bibliotek (en mappe) med det navn du indtastede!';
$MESSAGE['MEDIA_DIR_MADE'] = 'Bibliotek (mappe) blev oprettet';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Kunne ikke oprette biblioteket (mappen)';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Der findes allerede en fil med det navn du indtastede';
$MESSAGE['MEDIA_FILE_NOT_FOUND'] = 'Filen ikke fundet';
$MESSAGE['MEDIA_NAME_DOT_DOT_SLASH'] = 'Kan ikke inkludere ../ i navnet';
$MESSAGE['MEDIA_NAME_INDEX_PHP'] = 'Kan ikke anvende index.php som navn';
$MESSAGE['MEDIA_NO_FILE_UPLOADED'] = 'Ingen fil overført';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Der blev ikke fundet medie-filer i det pågældende bibliotek (mappe)';
$MESSAGE['MEDIA_RENAMED'] = 'Omdøbning udført';
$MESSAGE['MEDIA_SINGLE_UPLOADED'] = 'fil blev overført';
$MESSAGE['MEDIA_TARGET_DOT_DOT_SLASH'] = 'Kan ikke have ../ i placeringen af biblioteket (mappen)';
$MESSAGE['MEDIA_UPLOADED'] = 'filer blev overført';
$MESSAGE['MOD_FORM_EXCESS_SUBMISSIONS'] = 'Beklager! Denne formular er blevet afsendt for mange gange indenfor den sidste time, og du vil derfor blive afvist - Prøv igen om en times tid!';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Verifikationstallene (også kendt som Captcha) som du tastede er ikke korrekte. Hvis du har problemer med at læse Captha tallene, så kontakt venligst sidens Administrator på denne mailadresse: <a href="mailto:{SERVER_EMAIL}">{SERVER_EMAIL}</a>';
$MESSAGE['MOD_FORM_REQUIRED_FIELDS'] = 'Du skal udfylde følgende felter:';
$MESSAGE['PAGES_ADDED'] = 'Siden er tilføjet';
$MESSAGE['PAGES_ADDED_HEADING'] = 'Overskrift til side tilføjet';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Indtast venligst en overskrift til menuen';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Indtast venligst en overskrift til siden';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Fejl under oprettelse af adgangsfil i /pages biblioteket (mappen) (utilstrækkelige rettigheder)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Fejl under sletning af adgangsfil i /pages biblioteket  (utilstrækkelige rettigheder)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Fejl ved forsøg på at omorganisere siden';
$MESSAGE['PAGES_DELETED'] = 'Siden er slettet';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Er du sikker på du ønsker at slette den valgte side (og alle dens undersider)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Du har ikke rettigheder til at ændre denne side';
$MESSAGE['PAGES_INTRO_LINK'] = 'Klik HER for at ændre din intro-side!';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Kan ikke skrive til filen /pages/intro.php (utilstrækkelige rettigheder)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Introside gemt';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Sidste ændring blev foretaget af:';
$MESSAGE['PAGES_NOT_FOUND'] = 'Siden blev ikke fundet';
$MESSAGE['PAGES_NOT_SAVED'] = 'Der opstod en fejl under forsøget på at gemme siden';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Der findes allerede en side med dette eller lign. navn';
$MESSAGE['PAGES_REORDERED'] = 'Siden er omorganiseret';
$MESSAGE['PAGES_RESTORED'] = 'Siden er gendannet';
$MESSAGE['PAGES_RETURN_TO_PAGES'] = 'Tilbage til sider';
$MESSAGE['PAGES_SAVED'] = 'Siden er gemt';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Side-indstillinger er gemt';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Egenskaber for sektion er ændret';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Den (nuværende) adgangskode som du indtastede er ikke korrekt';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Oplysningerne er gemt';
$MESSAGE['PREFERENCES_EMAIL_UPDATED'] = 'Email-adresse opdateret';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Ugyldige tegn i adgangskode';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Adgangskode ændret';
$MESSAGE['RECORD_MODIFIED_FAILED'] = '&Aelig;ndring mislykket';
$MESSAGE['RECORD_MODIFIED_SAVED'] = '&Aelig;ndring udført.';
$MESSAGE['RECORD_NEW_FAILED'] = 'Tilføjelse af nu post mislykkedes.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Ny post tilføjet.';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = '<br>OBS: Ved at klikke på denne knap tabes alle ændringer, der ikke er gemt!';
$MESSAGE['SETTINGS_SAVED'] = 'Indstillingerne er gemt';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Er ikke i stand til at åbne konfigurationsfilen';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Kan ikke skrive til konfigurationsfilen (check rettigheder for filen)';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'OBS! Dette anbefales kun i testmiljøer ';
$MESSAGE['SIGNUP2_ADMIN_INFO'] = '
En ny bruger er registreret.

Loginname: {LOGIN_NAME}
BrugerId: {LOGIN_ID}
Email: {LOGIN_EMAIL}
IP-adresse: {LOGIN_IP}
Registreringsdato: {SIGNUP_DATE}
----------------------------------------
Denne meddelselse er sendt automatisk.&#10;&#10;';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hej {LOGIN_DISPLAY_NAME},

Denne besked er sendt, fordi funktionen  \'Glemt adgangskode\' er blevet anvendt.

Dine nye \'{LOGIN_WEBSITE_TITLE}\' logind-oplysninger er:

Loginname: {LOGIN_NAME}
Adgangskode: {LOGIN_PASSWORD}

Din adgangskode er ændret til ovenstående.
Det betyder, at din gamle adgangskode ikke kan anvendes mere.

hvis du har spørgsmål til eller problemer med dine nye adgangsoplysninger
bør du kontakte webstedet eller administatoren for \'{LOGIN_WEBSITE_TITLE}\'.
Husk at slette din browsers hukommelse (cache) for at undgå problemer med at logge ind.

Venlig hilsen
------------------------------------
Denne besked er sendt automatisk&#10;&#10;';
$MESSAGE['SIGNUP2_BODY_LOGIN_INFO'] = '
Hej {LOGIN_DISPLAY_NAME},

Velkommen til \'{LOGIN_WEBSITE_TITLE}\'.

Dine adgangsoplysninger til \'{LOGIN_WEBSITE_TITLE}\' er:
Loginname: {LOGIN_NAME}
Adgangskode: {LOGIN_PASSWORD}

Venlig hilsen

Hvis du har modtaget denne besked ved en fejl, bedes du straks slette den.
------------------------------------
Denne besked er sendt automatisk&#10;&#10;';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Dine login-oplysninger...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Du skal indtaste en gyldig email-adresse';
$MESSAGE['START_CURRENT_USER'] = 'Du er lige nu logget ind som:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'ADVARSEL! Installationsbiblioteket (mappen) findes stadig på serveren. Du bør slette den straks af hensyn til sikkerheden!';
$MESSAGE['START_UPGRADE_SCRIPT_EXISTS'] = 'Please delete the file "upgrade-script.php" from your webspace.';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Velkommen til administration af din WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'OBS: For at ændre skabelonen skal du gå til punktet indstillinger';
$MESSAGE['UPLOAD_ERR_OK'] = 'File were successful uploaded';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'The uploaded file was only partially uploaded';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'No file was uploaded';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Missing a temporary folder';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Failed to write file to disk';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'File upload stopped by extension';
$MESSAGE['UNKNOW_UPLOAD_ERROR'] = 'Unknown upload error';
$MESSAGE['USERS_ADDED'] = 'Brugeren er oprettet';
$MESSAGE['USERS_CANT_SELFDELETE'] = 'Funktionen udføres ikke - du kan ikke slette dig selv';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'OBS! Du skal kun indtaste værdier i felterne ovenfor, såfremt du ønsker at ændre denne brugers adgangskode';
$MESSAGE['USERS_CONFIRM_DELETE'] = 'Er du sikker på at du vil slette den valgte bruger?';
$MESSAGE['USERS_DELETED'] = 'Brugeren er slettet';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Den email-adresse du indtastede findes i forvejen';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Email-adressen du indtastede er ugyldig';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Ingen gruppe er valgt';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'De to adgangskoder du indtastede  er ikke ens';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Den angivne adgangskode er for kort';
$MESSAGE['USERS_SAVED'] = 'Brugeren er gemt';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'The loginname you entered is already taken';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'The loginname you entered was too short';
$MESSAGE['THEME_COPY_CURRENT'] = 'Copy the current active theme and save it with a new name.';
$MESSAGE['THEME_ALREADY_EXISTS'] = 'This new theme descriptor already exists.';
$MESSAGE['THEME_INVALID_SOURCE_DESTINATION'] = 'Invalid descriptor for the new theme given!';
$MESSAGE['THEME_DESTINATION_READONLY'] = 'No rights to create new theme directory!';
$MESSAGE['THEME_IMPORT_HTT'] = 'Import additional templates into the current active theme.<br />Use these templates to overwrite the corresponding default template.';


$OVERVIEW['ADMINTOOLS'] = 'WBCE CMS administrationsværktøjer...';
$OVERVIEW['GROUPS'] = 'Administrér brugergrupper og deres systemrettigheder...';
$OVERVIEW['HELP'] = 'Spørgsmål? Find dine svar her...';
$OVERVIEW['LANGUAGES'] = 'Administration af sprog i WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Administrér filer i mappen medier...';
$OVERVIEW['MODULES'] = 'Administrér WBCE CMS moduler...';
$OVERVIEW['PAGES'] = 'Administrér dine websider...';
$OVERVIEW['PREFERENCES'] = 'Tilpas præferencer såsom email-adresse, adgangskode, etc... ';
$OVERVIEW['SETTINGS'] = 'Tilpas indstillinger for WBCE CMS...';
$OVERVIEW['START'] = 'Administrationsoversigt';
$OVERVIEW['TEMPLATES'] = 'Skift udseende og layout/design på din webside v.h.a. skabeloner....';
$OVERVIEW['USERS'] = 'Administrér brugere som kan logge ind på WBCE CMS systemet...';
$OVERVIEW['VIEW'] = 'Hurtig visning og gennemsyn af dit Websted i et nyt vindue..';
