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
$language_code = 'PL';
$language_name = 'Polish'; // Polski
$language_version = '3.2';
$language_platform = '1.3.0';
$language_author = 'Marek Stepien;';
$language_license = 'GNU General Public License';


$MENU['ACCESS'] = 'Dostęp';
$MENU['ADDON'] = 'Dodatek';
$MENU['ADDONS'] = 'Dodatki';
$MENU['ADMINTOOLS'] = 'Narzędzia admina';
$MENU['BREADCRUMB'] = 'Jestes tu: ';
$MENU['FORGOT'] = 'Odzyskaj dane logowania';
$MENU['GROUP'] = 'Groupa';
$MENU['GROUPS'] = 'Grupy';
$MENU['HELP'] = 'Pomoc';
$MENU['LANGUAGES'] = 'Języki';
$MENU['LOGIN'] = 'Zaloguj się';
$MENU['LOGOUT'] = 'Wyloguj';
$MENU['MEDIA'] = 'Media';
$MENU['MODULES'] = 'Moduły';
$MENU['PAGES'] = 'Strony';
$MENU['PREFERENCES'] = 'Preferencje';
$MENU['SETTINGS'] = 'Ustawienia';
$MENU['START'] = 'Początek';
$MENU['TEMPLATES'] = 'Szablony';
$MENU['USERS'] = 'Użytkownicy';
$MENU['VIEW'] = 'Podgląd';


$TEXT['ACCOUNT_SIGNUP'] = 'Nowe konto';
$TEXT['ACTIONS'] = 'Czynności';
$TEXT['ACTIVE'] = 'Aktywne';
$TEXT['ADD'] = 'Dodaj';
$TEXT['ADDON'] = 'Dodatek';
$TEXT['ADD_SECTION'] = 'Dodaj sekcji;';
$TEXT['ADMIN'] = 'Administrator';
$TEXT['ADMINISTRATION'] = 'Administracja';
$TEXT['ADMINISTRATION_TOOL'] = 'Narzędzie administracyjne';
$TEXT['ADMINISTRATOR'] = 'Administrator';
$TEXT['ADMINISTRATORS'] = 'Administratorzy';
$TEXT['ADVANCED'] = 'Zaawansowane';
$TEXT['ALLOWED_FILETYPES_ON_UPLOAD'] = 'Dozwolone pliki do uploadu';
$TEXT['ALLOWED_VIEWERS'] = 'Dozwoleni obserwatorzy';
$TEXT['ALLOW_MULTIPLE_SELECTIONS'] = 'Pozwól na wielokrotne wybory';
$TEXT['ANCHOR'] = 'Kotwica';
$TEXT['ANONYMOUS'] = 'Anonimowy';
$TEXT['APP_NAME'] = 'Nazwa aplikacji';
$TEXT['ARE_YOU_SURE'] = 'Czy aby na pewno?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Wstecz';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Kopia zapasowa';
$TEXT['BACKUP_ALL_TABLES'] = 'Backup all tables in database';
$TEXT['BACKUP_DATABASE'] = 'Kopia zapasowa bazy danych';
$TEXT['BACKUP_MEDIA'] = 'Kopia zapasowa mediów';
$TEXT['BACKUP_WB_SPECIFIC'] = 'Kopia zapasowa tylko tabel WB_';
$TEXT['BASIC'] = 'Podstawowe';
$TEXT['BLOCK'] = 'Blokuj';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Sending test mail…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Check email configuration';
$TEXT['CALENDAR'] = 'Calentarz';
$TEXT['CANCEL'] = 'Anuluj';
$TEXT['CAN_DELETE_HIMSELF'] = 'Can delete himself';
$TEXT['CAPTCHA_VERIFICATION'] = 'Weryfikacja Captcha';
$TEXT['CAP_EDIT_CSS'] = 'Edytuj CSS';
$TEXT['CHANGE'] = 'Zmień;';
$TEXT['CHANGES'] = 'Zmiany';
$TEXT['CHANGE_SETTINGS'] = 'Zmień ustawienia';
$TEXT['CHARACTERS'] = 'Characters';
$TEXT['CHARSET'] = 'Kodowanie znaków';
$TEXT['CHECKBOX_GROUP'] = 'Grupa pól zaznaczanych';
$TEXT['CLOSE'] = 'Zamknij';
$TEXT['CODE'] = 'Kod';
$TEXT['CODE_SNIPPET'] = 'Kod snippeta';
$TEXT['COLLAPSE'] = 'Zwin;';
$TEXT['COMMENT'] = 'Komentarz';
$TEXT['COMMENTING'] = 'Komentowanie';
$TEXT['COMMENTS'] = 'Komentarze';
$TEXT['CREATE_FOLDER'] = 'Utwórz folder';
$TEXT['CURRENT'] = 'Bieżący';
$TEXT['CURRENT_FOLDER'] = 'Bieżący folder';
$TEXT['CURRENT_PAGE'] = 'Bieżąca strona';
$TEXT['CURRENT_PASSWORD'] = 'Bieżące hasło';
$TEXT['CUSTOM'] = 'Wlasny';
$TEXT['DATABASE'] = 'Baza danych';
$TEXT['DATE'] = 'Data';
$TEXT['DATE_FORMAT'] = 'Format daty';
$TEXT['DEFAULT'] = 'Domyślne';
$TEXT['DEFAULT_CHARSET'] = 'Domyślne kodowanie znaków';
$TEXT['DEFAULT_TEXT'] = 'Domyślny tekst';
$TEXT['DELETE'] = 'Usuń;';
$TEXT['DELETED'] = 'Usunięte';
$TEXT['DELETE_DATE'] = 'Usuń date';
$TEXT['DELETE_ZIP'] = 'Usuń archiwum zip po rozpakowaniu';
$TEXT['DESCRIPTION'] = 'Opis';
$TEXT['DESIGNED_FOR'] = 'Zaprojektowane dla';
$TEXT['DIRECTORIES'] = 'Katalogi';
$TEXT['DIRECTORY_MODE'] = 'Tryb katalogów';
$TEXT['DISABLED'] = 'Wyłączone';
$TEXT['DISPLAY_NAME'] = 'Nazwa';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['EMAIL_ADDRESS'] = 'Adres e-mail';
$TEXT['EMPTY_TRASH'] = 'Opróżnij śmietnik';
$TEXT['ENABLED'] = 'Wlaczone';
$TEXT['END'] = 'Koniec';
$TEXT['ERROR'] = 'Bląd';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Ustawienie domyślne systemu (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Nie wyświetlać jakichkolwiek notyfikacji (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Wyświetlać wszelkie notyfikacje (development)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Wyświetlać errors, nie wyświetlać notices';
$TEXT['EXECUTE'] = 'Wykonaj';
$TEXT['EXPAND'] = 'Rozwin';
$TEXT['EXTEND_SESSION'] = 'Przedłuż sesję';
$TEXT['EXTENSION'] = 'Rozszerzenie';
$TEXT['FIELD'] = 'Pole';
$TEXT['FILE'] = 'plik';
$TEXT['FILENAME'] = 'Nazwa pliku';
$TEXT['FILES'] = 'pliki';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Uprawnienia systemu plików';
$TEXT['FILE_MODE'] = 'Tryb plików';
$TEXT['FINISH_PUBLISHING'] = 'Zakoncz publikowanie';
$TEXT['FOLDER'] = 'folder';
$TEXT['FOLDERS'] = 'foldery';
$TEXT['FOOTER'] = 'Stopka';
$TEXT['FORGOTTEN_DETAILS'] = 'Zapomniałes(-as) hasła?';
$TEXT['FORGOT_DETAILS'] = 'Zapomniałes(-as) szczegółów?';
$TEXT['FROM'] = 'Od';
$TEXT['FRONTEND'] = 'Panel przedni';
$TEXT['FULL_NAME'] = 'Imie i nazwisko';
$TEXT['FUNCTION'] = 'Funkcja';
$TEXT['GO_TO_NEW_PAGE'] = 'Przejdź do nowej strony';
$TEXT['GROUP'] = 'Grupa';
$TEXT['HEADER'] = 'Nagłówek';
$TEXT['HEADING'] = 'Nagłówek';
$TEXT['HEADING_ADD_USER'] = 'Add User';
$TEXT['HEADING_MODIFY_USER'] = 'Modify User';
$TEXT['HEADING_CSS_FILE'] = 'Aktualny plik modułu: ';
$TEXT['HEIGHT'] = 'Wysokość;';
$TEXT['HIDDEN'] = 'Ukryty';
$TEXT['HIDE'] = 'Schowaj';
$TEXT['HIDE_ADVANCED'] = 'Schowaj opcje zaawansowane';
$TEXT['HOME'] = 'Strona domowa';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Przekierowanie strony domowej';
$TEXT['HOME_FOLDER'] = 'Osobisty Folder';
$TEXT['HOME_FOLDERS'] = 'Osobiste Foldery';
$TEXT['HOST'] = 'Host';
$TEXT['ICON'] = 'Ikona';
$TEXT['IMAGE'] = 'Obrazek';
$TEXT['INLINE'] = 'Inline';
$TEXT['INSTALL'] = 'Zainstaluj';
$TEXT['INSTALLATION'] = 'Instalacja';
$TEXT['INSTALLATION_PATH'] = 'Ścieżka instalacji';
$TEXT['INSTALLATION_URL'] = 'URL instalacji';
$TEXT['INSTALLED'] = 'zainstalowane';
$TEXT['INTRO'] = 'Intro';
$TEXT['INTRO_PAGE'] = 'Strona wprowadzajaca';
$TEXT['INVALID_SIGNS'] = 'musi zaczynac się od litery badz niedozwolonych znaków';
$TEXT['KEYWORDS'] = 'slow kluczowe';
$TEXT['LANGUAGE'] = 'Język';
$TEXT['LAST_UPDATED_BY'] = 'Ostatnio zmienione przez';
$TEXT['LENGTH'] = 'Dlugość';
$TEXT['LEVEL'] = 'Poziom';
$TEXT['LINK'] = 'Odnośnik (link)';
$TEXT['LINUX_UNIX_BASED'] = 'oparty na Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Listuj opcje';
$TEXT['LOGGED_IN'] = 'Zalogowany';
$TEXT['LOGIN'] = 'Zaloguj';
$TEXT['LONG'] = 'Długi';
$TEXT['LONG_TEXT'] = 'Długi tekst';
$TEXT['LOOP'] = 'Pętla';
$TEXT['MAIN'] = 'Główny';
$TEXT['MAINTENANCE_ON'] = 'Maintenance on';
$TEXT['MAINTENANCE_OFF'] = 'Maintenance off';
$TEXT['MANAGE'] = 'Zarządzaj';
$TEXT['MANAGE_GROUPS'] = 'Zarządzaj grupami';
$TEXT['MANAGE_USERS'] = 'Zarządzaj użytkownikami';
$TEXT['MATCHING'] = 'Pasujące';
$TEXT['MAX_SUBMISSIONS_PER_HOUR'] = 'Maksymalna ilość zgłoszeń na godzinę';
$TEXT['MEDIA_DIRECTORY'] = 'Katalog mediów';
$TEXT['MENU'] = 'Menu';
$TEXT['MENU_ICON_0'] = 'Menu-Icon normal';
$TEXT['MENU_ICON_1'] = 'Menu-Icon hover';
$TEXT['MENU_TITLE'] = 'Tytuł menu';
$TEXT['MESSAGE'] = 'Wiadomość';
$TEXT['MODIFY'] = 'Zmień';
$TEXT['MODIFY_CONTENT'] = 'Zmień zawartość';
$TEXT['MODIFY_SETTINGS'] = 'Zmień ustawienia';
$TEXT['MODULE_PERMISSIONS'] = 'Uprawnienia do modułów';
$TEXT['MORE'] = 'Więcej';
$TEXT['MOVE_DOWN'] = 'W dół';
$TEXT['MOVE_UP'] = 'Do góry';
$TEXT['MULTIPLE_MENUS'] = 'Wielokrotne menu';
$TEXT['MULTISELECT'] = 'Wybór wielokrotny';
$TEXT['NAME'] = 'Nazwa';
$TEXT['NEED_CURRENT_PASSWORD'] = 'potwierdż obecnym hasłem';
$TEXT['NEED_TO_LOGIN'] = 'Potrzebujesz się zalogować?';
$TEXT['NEW_PASSWORD'] = 'Nowe hasło';
$TEXT['NEW_WINDOW'] = 'Nowe okno';
$TEXT['NEXT'] = 'Następny';
$TEXT['NEXT_PAGE'] = 'Następna strona';
$TEXT['NO'] = 'Nie';
$TEXT['NONE'] = 'Brak';
$TEXT['NONE_FOUND'] = 'Nie odnaleziono';
$TEXT['NOT_FOUND'] = 'Nie odnaleziono';
$TEXT['NOT_INSTALLED'] = 'nie zainstalowane';
$TEXT['NO_IMAGE_SELECTED'] = 'nie wybrano obrazu';
$TEXT['NO_RESULTS'] = 'Brak wyników';
$TEXT['OF'] = 'z';
$TEXT['ON'] = 'dnia';
$TEXT['OPEN'] = 'Otwórz';
$TEXT['OPTION'] = 'Opcja';
$TEXT['OTHERS'] = 'Inni';
$TEXT['OUT_OF'] = 'z poza';
$TEXT['OVERWRITE_EXISTING'] = 'Nadpisz istniejący(-e)';
$TEXT['PAGE'] = 'Strona';
$TEXT['PAGES_DIRECTORY'] = 'Katalog stron';
$TEXT['PAGES_PERMISSION'] = 'Prawa do strony';
$TEXT['PAGES_PERMISSIONS'] = 'Prawa do stron';
$TEXT['PAGE_EXTENSION'] = 'Rozszerzenie strony';
$TEXT['PAGE_ICON'] = 'Obrazek strony';
$TEXT['PAGE_ICON_DIR'] = 'Scieżka stron/obrazki menu';
$TEXT['PAGE_LANGUAGES'] = 'Języki stron';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Limit poziomów stron';
$TEXT['PAGE_SPACER'] = 'Odstęp strony';
$TEXT['PAGE_TITLE'] = 'Tytuł strony';
$TEXT['PAGE_TRASH'] = 'Śmietnik stron';
$TEXT['PARENT'] = 'Nadrzędny';
$TEXT['PASSWORD'] = 'Hasło';
$TEXT['PATH'] = 'Scieżka';
$TEXT['PHP_ERROR_LEVEL'] = 'Poziom raportowania błędów PHP';
$TEXT['PLEASE_LOGIN'] = 'Podaj login';
$TEXT['PLEASE_SELECT'] = 'Proszę wybrać';
$TEXT['POST'] = 'Wiadomość';
$TEXT['POSTS_PER_PAGE'] = 'Wiadomości na stronę';
$TEXT['POST_FOOTER'] = 'Stopka wiadomości';
$TEXT['POST_HEADER'] = 'Naglówek wiadomości';
$TEXT['PREVIOUS'] = 'Poprzedni';
$TEXT['PREVIOUS_PAGE'] = 'Poprzednia strona';
$TEXT['PRIVATE'] = 'Prywatna';
$TEXT['PRIVATE_VIEWERS'] = 'Prywatni obserwatorzy';
$TEXT['PROFILES_EDIT'] = 'Zmień profil';
$TEXT['PUBLIC'] = 'Publiczna';
$TEXT['PUBL_END_DATE'] = 'Data zakończenia';
$TEXT['PUBL_START_DATE'] = 'Data rozpoczęcia';
$TEXT['RADIO_BUTTON_GROUP'] = 'Grupa pól przełączanych';
$TEXT['READ'] = 'Odczytaj';
$TEXT['READ_MORE'] = 'Czytaj dalej';
$TEXT['REDIRECT_AFTER'] = 'Przekierowanie po';
$TEXT['REGISTERED'] = 'Zarejestrowany';
$TEXT['REGISTERED_VIEWERS'] = 'Zarejestrowani obserwatorzy';
$TEXT['RELOAD'] = 'Przeładuj, odswież';
$TEXT['RELOAD_PAGE'] = 'Odśwież stronę';
$TEXT['REMAINING'] = 'Remaining';
$TEXT['REMEMBER_ME'] = 'Zapamietaj mnie';
$TEXT['RENAME'] = 'Zmień nazwe';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'No upload for this filetypes';
$TEXT['REQUIRED'] = 'Wymagany';
$TEXT['REQUIREMENT'] = 'Wymagania';
$TEXT['RESET'] = 'Resetuj';
$TEXT['RESIZE'] = 'Zmień rozmiar';
$TEXT['RESIZE_IMAGE_TO'] = 'Zmień rozmiar obrazków na';
$TEXT['RESTORE'] = 'Przywróc';
$TEXT['RESTORE_DATABASE'] = 'Przywróc baze danych';
$TEXT['RESTORE_MEDIA'] = 'Przywróc media';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Powtórz nowe hasło';
$TEXT['RETYPE_PASSWORD'] = 'Powtórz hasło';
$TEXT['SAME_WINDOW'] = 'To samo okno';
$TEXT['SAVE'] = 'Zapisz';
$TEXT['SEARCH'] = 'Szukaj';
$TEXT['SEARCHING'] = 'Wyszukiwanie';
$TEXT['SECTION'] = 'Sekcja';
$TEXT['SECTION_BLOCKS'] = 'Bloki sekcji';
$TEXT['SEC_ANCHOR'] = 'Przedrostek tabeli (prefix)';
$TEXT['SELECT_BOX'] = 'Pole wyboru';
$TEXT['SEND_DETAILS'] = 'Wyslij szczególy';
$TEXT['SEND_TESTMAIL'] = 'To verify that the email settings are working properly, you can send a test email to the email adress above by clicking on the button. Please notice that you have to save the settings at first.';
$TEXT['SEPARATE'] = 'Osobno';
$TEXT['SEPERATOR'] = 'Separator';
$TEXT['SERVER_EMAIL'] = 'E-mail serwera';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'System operacyjny serwera';
$TEXT['SESSION_IDENTIFIER'] = 'Identyfikator sesji';
$TEXT['SETTINGS'] = 'Ustawienia';
$TEXT['SHORT'] = 'Krótki';
$TEXT['SHORT_TEXT'] = 'Krótki tekst';
$TEXT['SHOW'] = 'Wyświetl';
$TEXT['SHOW_ADVANCED'] = 'Wyświetl opcje zaawansowane';
$TEXT['SIGNUP'] = 'Zapisz się';
$TEXT['SIZE'] = 'Rozmiar';
$TEXT['SMART_LOGIN'] = 'Inteligentne logowanie';
$TEXT['START'] = 'Start';
$TEXT['START_PUBLISHING'] = 'Rozpocznij publikowanie';
$TEXT['SUBJECT'] = 'Temat';
$TEXT['SUBMISSIONS'] = 'Zgłoszenia';
$TEXT['SUBMISSIONS_STORED_IN_DATABASE'] = 'Zgłoszenia przechowywane w bazie danych';
$TEXT['SUBMISSION_ID'] = 'ID zgłoszenia';
$TEXT['SUBMITTED'] = 'Zgloszone';
$TEXT['SUCCESS'] = 'Sukces';
$TEXT['SYSTEM_DEFAULT'] = 'Domyślne ustawienia systemu';
$TEXT['SYSTEM_PERMISSIONS'] = 'Uprawnienia systemowe';
$TEXT['TABLE_PREFIX'] = 'Przedrostek tabeli';
$TEXT['TARGET'] = 'Cel';
$TEXT['TARGET_FOLDER'] = 'Folder docelowy';
$TEXT['TEMPLATE'] = 'Szablon';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Uprawnienia szablonów';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Obszar tekstowy';
$TEXT['TEXTFIELD'] = 'Pole tekstowe';
$TEXT['THEME'] = 'Szablon panelu administracji';
$TEXT['THEME_COPY_CURRENT'] = 'Copy backend theme.';
$TEXT['THEME_NEW_NAME'] = 'Name of the new Theme';
$TEXT['THEME_CURRENT'] = 'current active theme';
$TEXT['THEME_START_COPY'] = 'copy';
$TEXT['THEME_IMPORT_HTT'] = 'Import additional templates';
$TEXT['THEME_SELECT_HTT'] = 'select templates';
$TEXT['THEME_NOMORE_HTT'] = 'no more available';
$TEXT['THEME_START_IMPORT'] = 'import';
$TEXT['TIME'] = 'Czas';
$TEXT['TIMEZONE'] = 'Strefa czasowa';
$TEXT['TIME_FORMAT'] = 'Format czasu';
$TEXT['TITLE'] = 'Tytuł';
$TEXT['TO'] = 'Do';
$TEXT['TOP_FRAME'] = 'Glówna ramka';
$TEXT['TRASH_EMPTIED'] = 'Śmietnik opróżniony';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Edycja CSS w polu tekstowym poniżej.';
$TEXT['TYPE'] = 'Rodzaj';
$TEXT['UNDER_CONSTRUCTION'] = 'W trakcie tworzenia';
$TEXT['UNINSTALL'] = 'Odinstaluj';
$TEXT['UNKNOWN'] = 'Nieznany';
$TEXT['UNLIMITED'] = 'Nieograniczony';
$TEXT['UNZIP_FILE'] = 'Wrzuc i rozpakuj archiwum';
$TEXT['UP'] = 'Góra';
$TEXT['UPGRADE'] = 'Aktualizuj';
$TEXT['UPLOAD_FILES'] = 'Załaduj plik(i)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Użytkownik';
$TEXT['USERNAME'] = 'Loginname';
$TEXT['USERS_ACTIVE'] = 'Aktywni użytkownicy';
$TEXT['USERS_CAN_SELFDELETE'] = 'Użytkownik może usunąć się sam';
$TEXT['USERS_CHANGE_SETTINGS'] = 'Użytkownik może zmienić swoje ustawienia';
$TEXT['USERS_DELETED'] = 'Użytkownicy usunieci';
$TEXT['USERS_FLAGS'] = 'Flagi użytkowników';
$TEXT['USERS_PROFILE_ALLOWED'] = 'Użytkownik może tworzyc profil rozszerzony';
$TEXT['VERIFICATION'] = 'Weryfikacja';
$TEXT['VERSION'] = 'Wersja';
$TEXT['VIEW'] = 'Widok';
$TEXT['VIEW_DELETED_PAGES'] = 'Wyświetl usunięte strony';
$TEXT['VIEW_DETAILS'] = 'Pokaz szczególy';
$TEXT['VISIBILITY'] = 'Widoczność';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Domyślny mail nadawcy';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Domyślna nazwa nadawcy';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Określ domyślny adres odbiorcy "FROM" i nadawcy "SENDER". Zaleca się stosowanie ODBIORCY tak jak na przykladzie: <strong>admin@yourdomain.com</strong>. Niektórzy dostawcy maili (np. <em>mail.com</em>) moga odrzucic maile od ODBIORCY adresu takiego jak np <em>name@mail.com</em> ze wzgledu na potraktowanie tego jako spam.<br /><br /> Wartości domyślne sa używane tylko wtedy inne wartości sa określone przez WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Funkcja maila';
$TEXT['WBMAILER_NOTICE'] = '<strong>Ustawienia poczty SMTP:</strong><br />The settings below are only required if you want to send mails via <abbr title="Simple mail transfer protocol">SMTP</abbr>. If you do not know your SMTP host or you are not sure about the required settings, simply stay with the default mail routine: PHP MAIL.';
$TEXT['WBMAILER_PHP'] = 'mail PHP';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'Weryfikacja SMTP';
$TEXT['WBMAILER_SMTP_AUTH_NOTICE'] = 'Aktywuj tylko jesli serwer wymaga uwierzytelnienia SMTP';
$TEXT['WBMAILER_SMTP_HOST'] = ' Host SMTP';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'Hasło poczty SMTP';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP Loginname';
$TEXT['WEBSITE'] = 'Witryna';
$TEXT['WEBSITE_DESCRIPTION'] = 'Opis witryny';
$TEXT['WEBSITE_FOOTER'] = 'Stopka witryny';
$TEXT['WEBSITE_HEADER'] = 'Naglówek witryny';
$TEXT['WEBSITE_KEYWORDS'] = 'Słowa kluczowe witryny';
$TEXT['WEBSITE_TITLE'] = 'Tytuł witryny';
$TEXT['WELCOME_BACK'] = 'Witamy ponownie';
$TEXT['WIDTH'] = 'Szerokość';
$TEXT['WINDOW'] = 'Okno';
$TEXT['WINDOWS'] = 'Okna';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Uprawnienia zapisywania plików przez wszystkich';
$TEXT['WRITE'] = 'Zapisz';
$TEXT['WYSIWYG_EDITOR'] = 'Edytor WYSIWYG';
$TEXT['WYSIWYG_STYLE'] = 'Styl WYSIWYG';
$TEXT['YES'] = 'Tak';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Wymagania dodatku nie zostały spełnione';
$HEADING['ADD_CHILD_PAGE'] = 'Dodaj podstronęo"';
$HEADING['ADD_GROUP'] = 'Dodaj grupę';
$HEADING['ADD_GROUPS'] = 'Dodak grupy';
$HEADING['ADD_HEADING'] = 'Dodaj naglówek';
$HEADING['ADD_PAGE'] = 'Dodaj stronę';
$HEADING['ADD_USER'] = 'Dodaj użytkownika';
$HEADING['ADMINISTRATION_TOOLS'] = 'Narzędzia administracyjne';
$HEADING['BROWSE_MEDIA'] = 'Przeglądaj media';
$HEADING['CREATE_FOLDER'] = 'Utwórz folder';
$HEADING['DEFAULT_SETTINGS'] = 'Ustawienia domyślne';
$HEADING['DELETED_PAGES'] = 'Usunięte strony';
$HEADING['FILESYSTEM_SETTINGS'] = 'Ustawienia systemu plików';
$HEADING['GENERAL_SETTINGS'] = 'Ustawienia ogólne';
$HEADING['INSTALL_LANGUAGE'] = 'Zainstaluj język';
$HEADING['INSTALL_MODULE'] = 'Zainstaluj moduól';
$HEADING['INSTALL_TEMPLATE'] = 'Zainstaluj szablon';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Uaktywnij pliki językowe recznie';
$HEADING['INVOKE_MODULE_FILES'] = 'Uaktywnij pliki modułów recznie';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Uaktywnij pliki szablonów recznie';
$HEADING['LANGUAGE_DETAILS'] = 'Szczególy języka';
$HEADING['MANAGE_SECTIONS'] = 'Zarządzaj sekcjami';
$HEADING['MODIFY_ADVANCED_PAGE_SETTINGS'] = 'Zmień zaawansowane ustawienia strony';
$HEADING['MODIFY_DELETE_GROUP'] = 'Zmień/usun grupę';
$HEADING['MODIFY_DELETE_PAGE'] = 'Zmień/usun stronę';
$HEADING['MODIFY_DELETE_USER'] = 'Zmień/usun użytkownika';
$HEADING['MODIFY_GROUP'] = 'Zmień grupę';
$HEADING['MODIFY_GROUPS'] = 'Zmień grupy';
$HEADING['MODIFY_INTRO_PAGE'] = 'Zmień stronę poczatkowa';
$HEADING['MODIFY_PAGE'] = 'Zmień stronę';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Zmień ustawienia strony';
$HEADING['MODIFY_USER'] = 'Zmień użytkownika';
$HEADING['MODULE_DETAILS'] = 'Szczegóły modułu';
$HEADING['MY_EMAIL'] = 'Mój e-mail';
$HEADING['MY_PASSWORD'] = 'Moje hasło';
$HEADING['MY_SETTINGS'] = 'Moje ustawienia';
$HEADING['SEARCH_SETTINGS'] = 'Ustawienia wyszukiwania';
$HEADING['SEO_SETTINGS'] = 'Ustawienia SEO';
$HEADING['SERVER_SETTINGS'] = 'Ustawienia serwera';
$HEADING['TEMPLATE_DETAILS'] = 'Szczególy szablonu';
$HEADING['UNINSTALL_LANGUAGE'] = 'Odinstaluj język';
$HEADING['UNINSTALL_MODULE'] = 'Odinstaluj moduł';
$HEADING['UNINSTALL_TEMPLATE'] = 'Odinstaluj szablon';
$HEADING['UPGRADE_LANGUAGE'] = 'Language register/upgrading';
$HEADING['UPLOAD_FILES'] = 'Załaduj plik(i)';
$HEADING['WBMAILER_SETTINGS'] = 'Ustawienia rozsylania maili';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>PLEASE NOTE:</b> currently the mailer settings below are being overriden by settings in the file <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />'
                                        . 'In order to use the mailer settings below you\'ll need to disable the array in named file.';

/* NEW DIRECTORY REMOVAL STRINGS SINCE WBCE 1.7.0 */
$MESSAGE['RM_DIR_OK']                 = 'Katalog `%s` oraz cała jego zawartość zostały pomyślnie usunięte.';
$MESSAGE['RM_FILE_OK']                = 'Plik `%s` został pomyślnie usunięty.';
$MESSAGE['RM_PATH_NOT_FOUND']         = 'Ścieżka `%s` nie istnieje.';
$MESSAGE['RM_PATH_NOT_READABLE']      = 'Katalog `%s` istnieje, ale nie jest czytelny.';
$MESSAGE['RM_PATH_COULD_NOT_REMOVE']  = 'Nie można usunąć `%s` (problem z uprawnieniami, plik zablokowany lub inny błąd).';
$MESSAGE['RM_PATH_PERMISSION_DENIED'] = 'Odmowa dostępu podczas próby uzyskania dostępu do `%s`.';
/* END:NEW DIRECTORY REMOVAL STRINGS SINCE WBCE 1.7.0 */


$MESSAGE['ADDON_ERROR_RELOAD'] = 'Bląd podczas aktualizacji dodatku.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Pomyślnie zainstalowano ponownie pliki językowe';
$MESSAGE['ADDON_MANUAL_FTP_LANGUAGE'] = '<strong>UWAGA!</strong> Ze wzgledów bezpieczeństwa przesłanie plików językowych do folderu /languages/ powinno odbyć się tylko przez FTP.';
$MESSAGE['ADDON_MANUAL_FTP_WARNING'] = 'Uwaga istniejace wpisy modułu moga zostac utracone w bazie danych.';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Jesli moduły sa przesylane za pomocą protokolu FTP (nie polecane), to funkcje takie jak <code>instalacja</code>, <code>aktualizacja</code> lub <code>odinstalowanie</code> moga nie dzialac prawidłowo. <br /><br />';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Uwaga istniejace wpisy modułu moga zostac utracone w bazie danych. Uzyj tej opcji tylko wtedy gdy masz problemy z przesłaniem przez FTP.';
$MESSAGE['ADDON_MANUAL_RELOAD_WARNING'] = 'Uwaga istniejace wpisy modułu moga zostac utracone w bazie danych.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Pomyślnie zainstalowano ponownie moduły';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Zastap nowsze pliki';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Instalacja dodatku. Twój system nie spelnia wymogów niniejszego dodatku. Aby system pracował z tym dodatkiem nalezy rozwiazac kwestie przedstawione poniżej.';
$MESSAGE['ADDON_RELOAD'] = 'Aktualizacja bazy danych z informacjami dodatków (np. po FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Szablony zostały pomyślnie załadowane ponownie';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Niewystarczające uprawnienia do oglądania tej strony.';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Hasło można resetować tylko raz na godzine';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Nie udalo się wysłac hasła, proszę się skontaktować z administratorem';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Wprowadzonego adresu e-mail nie ma w bazie danych';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Proszę wprowadzić poniżej swój adres e-mail';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Twoje hasło zostało przesłane na adres maila';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Niestety, nie ma aktywnej zawartości do wyświetlenia';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Niestety, nie masz uprawnień do oglądania tej strony.';
$MESSAGE['GENERIC_ALREADY_INSTALLED'] = 'Już zainstalowany';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Nie moża zapisać do katalogu docelowego';
$MESSAGE['GENERIC_BE_PATIENT'] = 'Prosimy o cierpliwość';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Nie można odinstalować';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Cannot uninstall core modules!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Nie można odinstalować: wybrany plik jest obecnie używany';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_TMPL'] = '<br /><br />{{type}} <b>{{type_name}}</b> nie może być odinstalowany, ponieważ jest używany przez {{pages}}:<br /><br />';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_TMPL_PAGES'] = 'następujaca strona/następujace strony';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Template <b>{{name}}</b> nie może być odinstalowany, ponieważ jest ustawiony jako template domyślny!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Nie można odinstalować szablonu <b>{{name}}</b>, ponieważ jest ustawiony jako domyślny!';
$MESSAGE['GENERIC_CANNOT_UNZIP'] = 'Nie można rozpakować pliku';
$MESSAGE['GENERIC_CANNOT_UPLOAD'] = 'Nie można załadować pliku';
$MESSAGE['GENERIC_COMPARE'] = ' pomyślnie';
$MESSAGE['GENERIC_ERROR_OPENING_FILE'] = 'Bląd podczas otwierania pliku.';
$MESSAGE['GENERIC_FAILED_COMPARE'] = ' niepomyślnie';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Proszę zwrócić uwagę, że ładowany plik musi być w formacie:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Proszę zwrócić uwagę, że ładowany plik musi być w jednym z formatów:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Proszę się cofnąć i wypełnić wszystkie pola';
$MESSAGE['GENERIC_FORGOT_OPTIONS'] = 'Nie dokonano żadnego wyboru!';
$MESSAGE['GENERIC_INSTALLED'] = 'Zainstalowano pomyślnie';
$MESSAGE['GENERIC_INVALID'] = 'Załadowany plik jest nieprawidłowy';
$MESSAGE['GENERIC_INVALID_ADDON_FILE'] = 'Nieprawidłowy plik instalacyjny WBCE CMS. Sprawdź format *.zip.';
$MESSAGE['GENERIC_INVALID_LANGUAGE_FILE'] = 'Nieprawidłowy plik językowy WBCE CMS. Proszę sprawdzić w pliku tekstowym.';
$MESSAGE['GENERIC_INVALID_MODULE_FILE'] = 'Nieprawidłowy plik modułu WBCE CMS. Proszę sprawdzić w pliku tekstowym.';
$MESSAGE['GENERIC_INVALID_TEMPLATE_FILE'] = 'Nieprawidłowy plik szablonu WBCE CMS. Proszę sprawdzić w pliku tekstowym.';
$MESSAGE['GENERIC_IN_USE'] = ' może być użyte w ';
$MESSAGE['GENERIC_MISSING_ARCHIVE_FILE'] = 'Brak archiwum pliku!';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Moduł nie jest poprawnie zainstalowany! Błędna wersja!';
$MESSAGE['GENERIC_NOT_COMPARE'] = 'nie jest możliwe';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nie zainstalowano';
$MESSAGE['GENERIC_NOT_UPGRADED'] = 'Aktualizacja nie może nastąpić';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Prosimy o cierpliwość, to może trochę potrwać.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Zapraszamy wkrótce...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Naruszenie bezpieczeństwa!! Odmowa dostępu!';
$MESSAGE['GENERIC_SECURITY_OFFENSE'] = 'Naruszenia bezpieczeństwa! Przechowywanie danych zostało odrzucone!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Odinstalowano pomyślnie';
$MESSAGE['GENERIC_UPGRADED'] = 'Zaktualizowano pomyślnie';
$MESSAGE['GENERIC_VERSION_COMPARE'] = 'Porównyanie wersji';
$MESSAGE['GENERIC_VERSION_GT'] = 'Wymagana aktualizacja!';
$MESSAGE['GENERIC_VERSION_LT'] = 'Aktualizacja do nizszej wersji';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Witryna w trakcie tworzenia';
$MESSAGE['GENERIC_WEBSITE_LOCKED'] = 'Ta strona jest chwilowo niedostępna';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Ta grupa zawiera użytkowników.';
$MESSAGE['GROUPS_ADDED'] = 'Grupa została dodana';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Czy aby na pewno usunąć wybraną grupę (i wszystkich użytkowników, którzy do niej należą)?';
$MESSAGE['GROUPS_DELETED'] = 'Grupa została usunięta';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Nazwa grupy jest pusta';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Grupa o takiej nazwie już istnieje';
$MESSAGE['GROUPS_NO_GROUPS_FOUND'] = 'Nie odnaleziono żadnych grup';
$MESSAGE['GROUPS_SAVED'] = 'Grupa została zapisana';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Loginname or password incorrect';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Please enter your loginname and password below';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Proszę wprowadzić hasło';
$MESSAGE['LOGIN_PASSWORD_TOO_LONG'] = 'Wprowadzone hasło jest zbyt krótkie';
$MESSAGE['LOGIN_PASSWORD_TOO_SHORT'] = 'Wprowadzone hasło jest zbyt krótkie';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Please enter a loginname';
$MESSAGE['LOGIN_USERNAME_TOO_LONG'] = 'Supplied loginname to long';
$MESSAGE['LOGIN_USERNAME_TOO_SHORT'] = 'Supplied loginname to short';
$MESSAGE['MEDIA_BLANK_EXTENSION'] = 'Nie wprowadzono rozszerzenia pliku';
$MESSAGE['MEDIA_BLANK_NAME'] = 'Nie wprowadzono nazwy użytkownika';
$MESSAGE['MEDIA_CANNOT_DELETE_DIR'] = 'Nie można usunąć wybranego folderu';
$MESSAGE['MEDIA_CANNOT_DELETE_FILE'] = 'Nie można usunąć wybranego pliku';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Nie udalo się zmienić nazwy';
$MESSAGE['MEDIA_CONFIRM_DELETE'] = 'Czy aby na pewno usunąć następujace pliki lub foldery?';
$MESSAGE['MEDIA_DELETED_DIR'] = 'Folder został usunięty';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Plik został usunięty';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Określony katalog nie istnieje lub nie jest dozwolony.';
$MESSAGE['MEDIA_DIR_DOES_NOT_EXIST'] = 'Katalog nie istnieje';
$MESSAGE['MEDIA_DIR_DOT_DOT_SLASH'] = 'Nazwa folderu nie może zawierać ../';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Folder pasujący do wprowadzonej nazwy już istnieje';
$MESSAGE['MEDIA_DIR_MADE'] = 'Folder został utworzony';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Nie udalo się utworzyc folderu';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Plik pasujący do wprowadzonej nazwy już istnieje';
$MESSAGE['MEDIA_FILE_NOT_FOUND'] = 'Plik nieodnaleziony';
$MESSAGE['MEDIA_NAME_DOT_DOT_SLASH'] = 'Nazwa nie może zawierać ../';
$MESSAGE['MEDIA_NAME_INDEX_PHP'] = 'Nie można użyć index.php jako nazwy';
$MESSAGE['MEDIA_NO_FILE_UPLOADED'] = 'Nie przyjeto pliku';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Nie odnaleziono żadnych mediów w bieżącym folderze';
$MESSAGE['MEDIA_RENAMED'] = 'Nazwa została zmieniona';
$MESSAGE['MEDIA_SINGLE_UPLOADED'] = ' plik został pomyślnie załadowany';
$MESSAGE['MEDIA_TARGET_DOT_DOT_SLASH'] = 'Folder docelowy nie może zawierać ../';
$MESSAGE['MEDIA_UPLOADED'] = ' pliki zostały pomyślnie załadowane';
$MESSAGE['MOD_FORM_EXCESS_SUBMISSIONS'] = 'Niestety, ten formularz został wysłany zbyt wiele razy w ciagu tej godziny. Prosimy spróbować ponownie za godzine.';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Wprowadzony numer weryfikacyjny (tzw. Captcha) jest nieprawidłowy. Jesli masz problemy z odczytaniem Captcha, napisz do: <a href="mailto:{SERVER_EMAIL}">{SERVER_EMAIL}</a>';
$MESSAGE['MOD_FORM_REQUIRED_FIELDS'] = 'Należy wprowadzić szczególy dla następujacych pól';
$MESSAGE['PAGES_ADDED'] = 'Strona została dodana';
$MESSAGE['PAGES_ADDED_HEADING'] = 'Naglówek strony został dodany';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Proszę wprowadzić tytuł menu';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Proszę wprowadzić tytuł strony';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Bląd podczas tworzenia pliku dostępowego w katalogu /pages (niewystarczające uprawnienia)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Bląd podczas usuwania pliku dostępowego w katalogu /pages (niewystarczające uprawnienia)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Bląd podczas zmieniania kolejnośći stron';
$MESSAGE['PAGES_DELETED'] = 'Strona została usunięta';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Czy aby na pewno usunąć wybraną stronę (i wszystkie jej podstrony)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Nie masz uprawnień do modyfikowania tej strony';
$MESSAGE['PAGES_INTRO_LINK'] = 'Kliknij TUTAJ by zmienić stronę wprowadzajaca';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Nie można zapisać pliku /pages/intro.php (niewystarczające uprawnienia)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Strona wprowadzajaca została zapisana';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Ostatnio zmodyfikowane przez';
$MESSAGE['PAGES_NOT_FOUND'] = 'Strona nie znaleziona';
$MESSAGE['PAGES_NOT_SAVED'] = 'Bląd podczas zapisywania strony';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Strona o tym lub podobnym tytule już istnieje';
$MESSAGE['PAGES_REORDERED'] = 'Zmieniono kolejność stron';
$MESSAGE['PAGES_RESTORED'] = 'Strona została przywrócona';
$MESSAGE['PAGES_RETURN_TO_PAGES'] = 'Powrót do stron';
$MESSAGE['PAGES_SAVED'] = 'Strona została zapisana';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Ustawienia strony zostały zapisane';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Właściwości sekcji zostały zapisane';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Podane hasło jest nieprawidłowe. <br /><b>Dane muszą być potwierdzone bieżącym hasłem</b>';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Szczególy zostały zapisane';
$MESSAGE['PREFERENCES_EMAIL_UPDATED'] = 'E-mail został zaktualizowany';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Bląd. Hasło zawiera nieprawidłowe znaki';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Hasło zostało zmienione';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Zmiana tego rekordu nie powiodła się';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Zmiana rekordu została zaktualizowana pomyślnie.';
$MESSAGE['RECORD_NEW_FAILED'] = 'Dodanie nowego rekordu się nie powiodlo.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Nowy rekord został dodany pomyślnie.';
$MESSAGE['SESSION_EXPIRED'] = 'Twoja sesja wygasła. Odśwież stronę i zaloguj się ponownie – niezapisane zmiany zostaną utracone.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Twoja sesja wygasła – ostatnia czynność nie została wykonana, nic nie zostało zapisane. Odśwież stronę i zaloguj się ponownie.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Twoja sesja wygaśnie za %s. Zapisz zmiany lub przedłuż sesję.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Ta strona była otwarta zbyt długo i jej klucz bezpieczeństwa wygasł – ostatnia czynność nie została wykonana. Odśwież stronę i spróbuj ponownie.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'zostało %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d za dużo';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Ta wartość jest nieprawidłowa';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Uwaga: nacisniecie tego przycisku resetuje wszystkie niezapisane zmiany';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'To pole jest wymagane';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 należy do STARTTLS, port 465 do SSL/TLS. Wybierz pasujące szyfrowanie lub port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'To jest adres zastępczy (example.com, .test, .invalid …): nie można z niego wysyłać ani na niego odbierać poczty.';
$MESSAGE['SETTINGS_SAVED'] = 'Ustawienia zostały zapisane';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Nie można otworzyć pliku konfiguracyjnego';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Nie można zapisać pliku konfiguracyjnego';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Uwaga: zalecane wyłącznie w srodowiskach testowych';
$MESSAGE['SIGNUP2_ADMIN_INFO'] = '
Nowe konto użytkownika zostało utworzone.

Loginname: {LOGIN_NAME}
ID użytkownika: {LOGIN_ID}
E-Mail: {LOGIN_EMAIL}
Adres IP: {LOGIN_IP}
Data rejestracji: {SIGNUP_DATE}

----------------------------------------
Ta wiadomość została wygenerowana automatycznie.&#10;&#10;';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Witaj {LOGIN_DISPLAY_NAME},

Ten mail został wysłany ponieważ zapomiano hasła funkcja odzyskania twojego konta została uruchomiona.

Szczególy twojego nowego konta {LOGIN_WEBSITE_TITLE} poniżej:

Loginname: {LOGIN_NAME}
Hasło: {LOGIN_PASSWORD}

Powyżej zostało podane twoje hasło.
Oznacza to, ze stare hasło nie bedzie już dzialac!

Jesli masz pytania badz problemy z nowym loginem lub hasłem skontaktuj się z administratorem \'{LOGIN_WEBSITE_TITLE}\'.
Aby uniknac nieoczekiwanych awarii proszę pamietac o czyszczeniu pamieci podrecznej cache przeglądarki

------------------------------------
Ta wiadomość została wygenerowana automatycznie.&#10;&#10;';
$MESSAGE['SIGNUP2_BODY_LOGIN_INFO'] = '
Hello {LOGIN_DISPLAY_NAME},

Witamy {LOGIN_WEBSITE_TITLE}.

Szczególy konta {LOGIN_WEBSITE_TITLE} poniżej:
Loginname: {LOGIN_NAME}
Hasło: {LOGIN_PASSWORD}

Prosba:
Jesli otrzymales te wiadomość przez pomylke, usun ja niezwlocznie!

-------------------------------------
Ta wiadomość została wygenerowana automatycznie&#33;&#10;';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Twoje dane logowania...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Należy wprowadzić adres e-mail';
$MESSAGE['START_CURRENT_USER'] = 'Jestes obecnie zalogowany(-a) jako:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Uwaga: katalog instalacyjny wciaz istnieje!';
$MESSAGE['START_UPGRADE_SCRIPT_EXISTS'] = 'Please delete the file "upgrade-script.php" from your webspace.';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Witamy w panelu administracyjnym WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Uwaga: aby zmienić szablon, nalezy przejsc do sekcji Ustawienia';
$MESSAGE['TESTMAIL_SUCCESS'] = "Serwer poczty przyjął wiadomość testową do <code>%s</code>. Sprawdź tę skrzynkę: dopiero gdy wiadomość tam dotrze, wszystko działa.";
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = "Wiadomość testowa do <code>%s</code> została przekazana funkcji poczty serwera (PHP mail). Czy zostanie dostarczona, pokaże tylko skrzynka.";
$MESSAGE['TESTMAIL_REASON'] = "Powód: %s";
$MESSAGE['TESTMAIL_RECIPIENT'] = "Wiadomość testowa trafi do %s";
$MESSAGE['TESTMAIL_FAILURE'] = "The test email could not be sent to <code>%s</code>.<br />Please check your settings and try again.";
$MESSAGE['TESTMAIL_TIMEOUT'] = "Serwer poczty nie odpowiada. Sprawdź szyfrowanie i port (STARTTLS: 587, SSL/TLS: 465).";
$MESSAGE['THEME_COPY_CURRENT'] = 'Copy the current active theme and save it with a new name.';
$MESSAGE['THEME_ALREADY_EXISTS'] = 'This new theme descriptor already exists.';
$MESSAGE['THEME_INVALID_SOURCE_DESTINATION'] = 'Invalid descriptor for the new theme given!';
$MESSAGE['THEME_DESTINATION_READONLY'] = 'No rights to create new theme directory!';
$MESSAGE['THEME_IMPORT_HTT'] = 'Import additional templates into the current active theme.<br />Use these templates to overwrite the corresponding default template.';
$MESSAGE['UPLOAD_ERR_OK'] = 'Wysłanie pliku/plików powiodło się';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'The uploaded file was only partially uploaded';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'No file was uploaded';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Folder /temp/ nie został odnaleziony';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Zapisanie pliku ba serwerze nie powiodło się';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'File upload stopped by extension';
$MESSAGE['UNKNOW_UPLOAD_ERROR'] = 'Nieoczekiwany błąd';
$MESSAGE['USERS_ADDED'] = 'Użytkownik został dodany';
$MESSAGE['USERS_CANT_SELFDELETE'] = 'Zadanie odrzucone, Nie możesz usunąć sam siebie!';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Uwaga: Powyższe pola należy wypełnić tylko, jeśli ma być zmienione hasło';
$MESSAGE['USERS_CONFIRM_DELETE'] = 'Czy aby na pewno usunąć wybranego użytkownika?';
$MESSAGE['USERS_DELETED'] = 'Użytkownik został usunięty';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Wprowadzony adres e-mail jest już używany';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Wprowadzony adres e-mail jest nieprawidłowy';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Nie wybrano grupy';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Wprowadzone hasła nie pasuja';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Wprowadzone hasło było za krótkie';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Wprowadzone hasło jest za długie (najwyżej 72 znaki)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Inne konto używa już tej nazwy wyświetlanej';
$MESSAGE['USERS_SAVED'] = 'Użytkownik został zapisany';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Wprowadzona nazwa użytkownika już istnieje';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Wprowadzona nazwa użytkownika była za krótkie';


$OVERVIEW['ADMINTOOLS'] = 'Narzędzia administracji WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Zarządzaj grupami użytkowników i ich uprawnieniami systemowymi...';
$OVERVIEW['HELP'] = 'Masz pytania? Znajdź odpowiedzi...';
$OVERVIEW['LANGUAGES'] = 'Zarządzaj językami WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Zarządzaj plikami przechowywanymi w folderze mediów...';
$OVERVIEW['MODULES'] = 'Zarządzaj modułami WBCE CMS...';
$OVERVIEW['PAGES'] = 'Zarządzaj stronami...';
$OVERVIEW['PREFERENCES'] = 'Zmień preferencje, takie jak adres e-mail, hasło itp... ';
$OVERVIEW['SETTINGS'] = 'Zmień ustawienia WBCE CMS...';
$OVERVIEW['START'] = 'Panel administracyjny';
$OVERVIEW['TEMPLATES'] = 'Zmień wygląd swojej strony za pomocą szablonów...';
$OVERVIEW['USERS'] = 'Zarządzaj użytkownikami mogacymi logować się do WBCE CMS...';
$OVERVIEW['VIEW'] = 'Podgląd witryny w nowym oknie...';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Nazwa witryny. Pojawia się na karcie przeglądarki i w wynikach wyszukiwania, jeśli strona nie ma własnego tytułu.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Domyślny <meta:description> dla wszystkich stron, które nie mają własnego. Wyszukiwarki często pokazują go jako tekst pod wynikiem.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Domyślne słowa kluczowe <meta:keywords>, oddzielone przecinkami. Duże wyszukiwarki prawie ich już nie uwzględniają.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst lub HTML, który szablon wyświetla w miejscu nagłówka, np. slogan. Czy i gdzie się pojawi, decyduje szablon.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst lub HTML dla stopki szablonu, np. prawa autorskie lub link do noty prawnej. Czy i gdzie się pojawi, decyduje szablon.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Gdy włączone, usunięte strony pozostają oznaczone w drzewie stron i można je przywrócić. Gdy wyłączone, usunięta strona znika od razu na zawsze.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Przy wywołaniu domeny najpierw pokazuje osobną stronę wejściową (intro), jeszcze przed stroną główną. Wyłączona nie jest już dostępna dla odwiedzających ani wyszukiwarek.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Każdy użytkownik dostaje w obszarze mediów własny folder i widzi tylko jego. Administratorzy nadal widzą wszystko.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Jak głęboko strony mogą być zagnieżdżone. Przy 1 istnieją tylko strony główne bez podstron.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Gdy włączone, każdej stronie można w jej ustawieniach przypisać język.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Strony można przypisać do jednego z kilku menu szablonu, np. menu głównego lub menu w stopce. Szablon musi oferować kilka menu.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Pozwala dodawać do strony kilka sekcji (modułów), usuwać je i zmieniać ich kolejność. Gdy wyłączone, każda strona zachowuje swoje obecne sekcje.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sekcje można przypisać do obszaru układu szablonu, np. "Treść" lub "Pasek boczny". Szablon musi oferować kilka bloków.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Gdy włączone, wywołanie domeny przekierowuje na adres pierwszej strony. Gdy wyłączone, pierwsza strona pojawia się bezpośrednio pod domeną.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Odwiedzający mogą logować się na stronie, np. do stron prywatnych lub widocznych tylko dla zarejestrowanych użytkowników.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Grupa, do której trafiają samodzielnie zarejestrowani użytkownicy. "Wyłączone" blokuje samodzielną rejestrację. (Grupa administratorów nigdy nie jest dostępna.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Formularz logowania na stronie przy każdym wywołaniu otrzymuje losowe nazwy pól. Utrudnia to automatyczne próby logowania i autouzupełnianie przez przeglądarkę. Logowanie do panelu pozostaje bez zmian.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Jak długo komunikat pozostaje widoczny po zapisaniu, zanim nastąpi powrót, w milisekundach. 0 oznacza natychmiast, -1 brak automatycznego przekierowania (przycisk powrotu).';
$HINT['SETTINGS_SEARCH']                     = 'Kto może korzystać z wyszukiwarki witryny. Wszystkie pozostałe ustawienia wyszukiwania są w narzędziu WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Domyślny język witryny i panelu administracyjnego. Użytkownicy mogą wybrać własny w swoich preferencjach.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Strefa czasowa, w której wyświetlane są data i godzina. Użytkownicy mogą wybrać własną w swoich preferencjach.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'To stałe przesunięcie z wcześniejszej wersji, bez czasu letniego. Wybierz rzeczywistą strefę czasową (np. Europe/Warsaw).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Jak wyświetlane są daty, dopóki użytkownik nie wybierze własnego formatu.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Jak wyświetlane są godziny, dopóki użytkownik nie wybierze własnego formatu.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Szablon witryny. Poszczególne strony mogą w swoich ustawieniach używać innego szablonu.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Szablon panelu administracyjnego.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Edytor sekcji tekstowych. "Brak" pokazuje proste pole tekstowe na czysty HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Kodowanie znaków na wyjściu. UTF-8 obejmuje wszystkie języki; zmiana nie przekształca automatycznie istniejących treści.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Które błędy i ostrzeżenia PHP pojawiają się na stronie. Na publicznej witrynie powinny być ukryte (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Nazwa ciasteczka sesji. Tylko małe litery, cyfry, podkreślnik i myślnik. Zmiana wylogowuje wszystkich zalogowanych użytkowników.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Przedrostek kotwic sekcji, np. "wbce_" daje "#wbce_12". Pozostaw puste, aby nie tworzyć kotwic.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Ten znak zastępuje spacje w adresach nowych stron, np. "-": z "O nas" powstaje "o-nas".';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Folder na pliki stron, np. "/pages". Istniejące strony nie są przenoszone przy zmianie.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Folder na przesłane pliki, np. "/media". Istniejące pliki nie są przenoszone przy zmianie.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Rozszerzenie plików stron, zwykle ".php". Dotyczy tylko nowo tworzonych stron.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'System operacyjny serwera WWW. Windows nie ma uprawnień plików Unix, dlatego pola dla nich są wtedy ukryte.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Rozszerzenia plików, których nie wolno przesyłać w obszarze mediów, oddzielone przecinkami. Wzorce takie jak "ph.*?" obejmują kilka rozszerzeń.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Uprawnienia, z jakimi WBCE tworzy nowe pliki.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Uprawnienia, z jakimi WBCE tworzy nowe katalogi.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Nadawca wszystkich e-maili systemowych (zapomniane hasło, rejestracja, formularze). Najlepiej prawdziwa skrzynka we własnej domenie, inaczej wiadomości łatwo trafiają do spamu.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Nazwa, którą odbiorca widzi jako nadawcę.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '"mail PHP" korzysta z funkcji pocztowej serwera. "SMTP" wysyła przez własny serwer pocztowy i zwykle dociera pewniej.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Adres serwera pocztowego, np. "smtp.example.com".';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Port serwera pocztowego, zwykle 587 (STARTTLS) lub 465 (SSL/TLS); wybór szyfrowania wpisuje go automatycznie. Puste oznacza wartość domyślną.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Szyfrowanie połączenia z serwerem pocztowym. Musi pasować do portu.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Włącz, jeśli serwer pocztowy wymaga logowania. Prawie zawsze tak jest.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Nazwa użytkownika dla serwera pocztowego, zwykle pełny adres e-mail.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Hasło do serwera pocztowego. Pozostaw puste, aby zachować zapisane.';

// "Moje dane" (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Służy do logowania. Zmienić ją może tylko administrator.';