<?php
/**
 *
 * @category        modules
 * @package         miniform
 * @author          Ruud Eisinga / Dev4me
 * @link			http://www.dev4me.nl/modules-snippets/opensource/miniform/
 * @license         http://www.gnu.org/licenses/gpl.html
 * @platform        WebsiteBaker 2.8.x / WBCE CMS 1.x
 * @requirements    PHP 8.0 and higher
 * @version         0.24.7
 * @lastmodified    November 27, 2026
 *
 * v0.24.7 - the mail server's TLS certificate is verified again: miniform no
 *           longer switches the check off for every form mail; the core
 *           Mailer settings apply                                     (Stefanek)
 * v0.24.6 - visitor input is written into the page with its droplet brackets
 *           encoded (form refill, {PREVIOUS}, file name in errors, stored
 *           messages in the backend), so [[...]] sent by a visitor never runs
 *           a droplet; reported by Fernando via Rik van Loenhout   (Stefanek)
 * v0.24.5 - captcha checked with Captcha::verify() (ALTCHA proof-of-work)
 *           instead of comparing the session token, which the page published;
 *           reported by Rik van Loenhout                              (Stefanek)
 * v0.24.4 - messages of anonymous visitors are stored again (user_id NULL
 *           was refused by the NOT NULL column; reported by Rik van
 *           Loenhout); no curl_close() any more (no effect since PHP 8.0,
 *           deprecated in 8.5; reported by Florian Meerwinck)         (Stefanek)
 * v0.24.3 - "Manage template": the IDKEY moved to its own parameter
 *           section_key (purpose 'section'); in section_id it was turned into
 *           a section number by modules/admin.php whenever it began with a
 *           digit, and the link failed. view.php initialises $fields
 *           before use ("Undefined variable $fields" warning on submit).
 *           Both reported by Rik van Loenhout.
 * v0.24.2 - security: submissions readable/deletable only by users with admin
 *           rights on the form's page (AJAX load/delete, AdminTool list);
 *           FTAN on settings save and AJAX delete, GET delete removed,
 *           IDKEY for the new_frontend.css link; template names validated;
 *           unserialize() without classes. Special thanks to Rik van Loenhout 
 *           for his findings and an extensive report                           (Stefanek)
 * v0.24.1 - multi-driver SQL corrections (MySQL/SQLite) as preparation for
 *           experimental SQLite readiness                                      (Stefanek)
 * v0.24.0 - finish PDO migration (parameterized queries + PDO API)
 * v0.23.3 - Fix issue with AJAX message delete	(reported by Peter Reporter)    (Florian)
 * v0.23.2 - Fix for the fix							(Ruud)
 * v0.23.1 - Fix issue with AJAX message delete	(reported by young pope)        (Ruud)
 * v0.23   - fix for missing captcha in linked forms				(Ruud)
 * v0.22   - MYSQL_ASSOC -> MYSQLI_ASSOC                                        (Bernd)
 * v0.21   - Move 'modify template' to separate page.                           (Stefanek)
 * v0.20   - Handles a bug with save file reported by user colinax.             (Stefanek)
 * v0.19   - Implement AdminTool functionality (WBCE CMS only).                 (Stefanek)
 * v0.18   - Small correction in Ajax delete function.                          (Stefanek)
 *           Added support for Bootstrap alerts.                                (Stefanek)
 * v0.17   - Ajax integration to "delete" messages without page reload.         (Stefanek)
 * v0.16   - Ajax integration to "load more" messages in the backend.           (Stefanek)
 * v0.15   - fixed bug when quotes are used in values
 *         - fixed compatibility issue with WBCE 1.4
 * v0.14   - fixed ajax file-upload issue IOS
 * v0.13   - fixed ajax caching problem for IOS
 * 	       added referer for email-template. use {REFERER}
 * v0.12   - added sender_email, session-data storing, removed autoTLS disable
 * v0.11   - added ajax handling
 *
 */

$module_directory   = 'miniform';
$module_name        = 'MiniForm WBCE CMS Edition';
$module_function    = 'page';
$module_version     = '0.24.7';
$module_platform    = '1.7.0';
$module_author      = 'Ruud / Dev4me';
$module_license     = 'GNU General Public License';
$module_description = 'This module allows you to create a quick and simple form without complicated settings.';

if(defined('WBCE_VERSION')){
	// Additional vars for WBCE CMS complementing the Page Module with AdminTool functionality
	$module_function = 'page, tool';
	$tool_name = 'MiniForm Overview';
	$tool_description = 'View Settings and Entries of all MiniForm Sections.';
}
