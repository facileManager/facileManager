<?php
/*
 +-------------------------------------------------------------------------+
 | Copyright (C) The facileManager Team                                    |
 |                                                                         |
 | This program is free software; you can redistribute it and/or           |
 | modify it under the terms of the GNU General Public License             |
 | as published by the Free Software Foundation; either version 2          |
 | of the License, or (at your option) any later version.                  |
 |                                                                         |
 | This program is distributed in the hope that it will be useful,         |
 | but WITHOUT ANY WARRANTY; without even the implied warranty of          |
 | MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the           |
 | GNU General Public License for more details.                            |
 +-------------------------------------------------------------------------+
 | facileManager: Easy System Administration                               |
 +-------------------------------------------------------------------------+
 | http://www.facilemanager.com/                                           |
 +-------------------------------------------------------------------------+
*/

/**
 * Bootstrap file for setting the ABSPATH constant
 * and loading the config.php file.
 *
 * If the fm-config.php file is not found then an error
 * will be displayed asking the visitor to set up the
 * config.php file.
 *
 * @internal This file must be parsable by PHP5.
 *
 * @package facileManager
 */

/** Define ABSPATH as this files directory */
if (!defined('ABSPATH')) define('ABSPATH', dirname(__FILE__) . '/');
if (!defined('AJAX')) {
	$GLOBALS['RELPATH'] = rtrim(dirname($_SERVER['PHP_SELF']), '/') . '/';
} else {
	$GLOBALS['RELPATH'] = rtrim(substr($_SERVER['PHP_SELF'], 0, strpos($_SERVER['PHP_SELF'], 'fm-modules')), '/') . '/';
}

$_SERVER['REQUEST_URI'] = !strpos($_SERVER['REQUEST_URI'], '.php') ? str_replace('?', '.php?', $_SERVER['REQUEST_URI']) : $_SERVER['REQUEST_URI'];
$path_parts = parse_url($_SERVER['REQUEST_URI']);
$path_parts = array_merge($path_parts, pathinfo($path_parts['path']));
if (isset($path_parts['basename']) && $path_parts['basename'] == '.php') {
	$path_parts['path'] = str_replace($path_parts['basename'], '', $path_parts['path']);
	$path_parts['dirname'] = dirname($path_parts['path']);
}

/** Invoking API? */
$invoke_api = false;
if (isset($path_parts['path']) && strpos($path_parts['path'], '/api/') !== false) {
	if (!defined('CLIENT')) {
		define('CLIENT', true);
	}
	$GLOBALS['basename'] = 'api.php';
	$invoke_api = true;
	$api_call_from_client_app = false;
}

if (file_exists(ABSPATH . 'config.inc.php')) {
	/** Ensure session variables are not manually set */
	if (isset($_POST['_SESSION']) || isset($_GET['_SESSION']) || isset($_REQUEST['_SESSION'])) {
		unset($_POST['_SESSION'], $_GET['_SESSION'], $_REQUEST['_SESSION']);
		header('Location: ' . $GLOBALS['RELPATH']);
		exit;
	}
	
	/** The config file resides in ABSPATH */
	require_once(ABSPATH . 'config.inc.php');
	if (!function_exists('functionalCheck') && is_array($__FM_CONFIG['db'])) {
		require_once(ABSPATH . 'fm-modules/facileManager/functions.php');
	} elseif (!function_exists('functionalCheck') || !is_array($__FM_CONFIG['db'])) {
		/** A config file is empty */
		header('Location: ' . $GLOBALS['RELPATH'] . 'fm-install.php');
		exit;
	}
	
	/** Include Composer autoload */
	if (file_exists(dirname(ABSPATH) . '/vendor/autoload.php')) {
		include(dirname(ABSPATH) . '/vendor/autoload.php');
	}

	/** Load language */
	include_once(ABSPATH . 'fm-includes/i18n.php');
	
	/** Load fmdb class */
	require_once(ABSPATH . 'fm-includes/fm-db.php');

	$GLOBALS['URI'] = convertURIToArray();

	if (!$invoke_api) {
		$GLOBALS['basename'] = (($path_parts['filename'] && $path_parts['filename'] != str_replace('/', '', $GLOBALS['RELPATH'])) && substr($_SERVER['REQUEST_URI'], -1) != '/') ? $path_parts['filename'] . '.php' : 'index.php';
	}
	
	if (!defined('INSTALL') && !defined('CLIENT') && !defined('FM_NO_CHECKS') && !$invoke_api) {
		$fmdb = new fmdb($__FM_CONFIG['db']['user'], $__FM_CONFIG['db']['pass'], $__FM_CONFIG['db']['name'], $__FM_CONFIG['db']['host']);
		include(ABSPATH . 'fm-modules/' . $fm_name . '/variables.inc.php');

		/** Trim and sanitize inputs */
		if (array_key_exists('uri_params', $_POST) && !is_array($_POST['uri_params']) && json_validate($_POST['uri_params'])) {
			$_POST['uri_params'] = json_decode($_POST['uri_params'], true);
		}
		$_POST = cleanAndTrimInputs($_POST);
		$_REQUEST = cleanAndTrimInputs($_REQUEST);
		$_GET = cleanAndTrimInputs($_GET);
		if (isset($_SERVER['HTTP_AUTHKEY'])) {
			$_SERVER['HTTP_AUTHKEY'] = sanitize($_SERVER['HTTP_AUTHKEY']);
		}

		/** Handle special cases with config.inc.php */
		handleHiddenFlags();
	
		/** Enforce SSL if applicable */
		if (getOption('fm_db_version') >= 23 && getOption('enforce_ssl')) {
			if (!isSiteSecure()) {
				$fm_port_ssl = getOption('fm_port_ssl') ? getOption('fm_port_ssl') : 443;
				header('Location: https://' . $_SERVER['HTTP_HOST'] . ':' . $fm_port_ssl . $_SERVER['REQUEST_URI']);
				exit;
			}
		}
		
		require_once(ABSPATH . 'fm-modules/facileManager/classes/class_logins.php');

		if (!$is_logged_in = $fm_login->isLoggedIn()) {
			require_once(ABSPATH . 'fm-includes/init.php');
			checkAppVersions();
		}
			
		/** Do the logout */
		if (isset($_GET) && array_key_exists('logout', $_GET)) {
			$fm_login->logout();
			header('Location: ' . $GLOBALS['RELPATH']);
			exit;
		}
		
		/** Process password resets */
		if (!$is_logged_in && array_key_exists('forgot_password', $_GET)) {
			$message = array_key_exists('keyInvalid', $_GET) ? sprintf('<p class="failed">%s</p>', _('The specified key is invalid.')) : null;
			if (count($_POST)) {
				$result = $fm_login->processUserPwdResetForm($_POST['user_login']);
				if ($result === true) {
					$message = sprintf('<p class="success"><i class="fa fa-check fa-lg ok"></i> %s</p>', _('Your password reset e-mail has been sent to the address on file.'));
				} elseif ($result === false) {
					$message = $result;
				} else {
					$message = sprintf('<div class="failed"><p><i class="fa fa-times fa-lg fail"></i> %s</p></div>', $result);
				}
				
				if (isset($_POST['is_ajax']) && $_POST['is_ajax']) {
					exit($message);
				}
			}
			
			$fm_login->printUserForm($message);
			
			exit;
		}
		
		if (array_key_exists('otp_2fa', $_POST)) return;
		/** Process 2FA */
		if (!$is_logged_in
			&& ($path_parts['basename'] == 'two-factor'
			|| ($path_parts['basename'] == 'recovery' && substr($path_parts['dirname'], -10) == 'two-factor'))
			) {
			/** Send 404 if we don't have a session */
			if (!isset($_SESSION['user']) || (isset($_SESSION['user']['2fa_status']) && $_SESSION['user']['2fa_status'] != 'pending')) {
				throwHTTPError(404);
				exit;
			}

			$fm_login->print2FAForm($path_parts['basename']);
			
			exit;
		}
		
		/** Process authentication */
		if (!$is_logged_in && is_array($_POST) && count($_POST)) {
			$user_login = $_POST['username'];
			$user_pass  = $_POST['password'];
			
			$logged_in = $fm_login->checkPassword($user_login, $user_pass);
			if (array_key_exists('is_ajax', $_POST) && $_POST['is_ajax']) {
				$is_maintanance_mode = isMaintenanceMode();
				if ($is_maintanance_mode) {
					$maintenance_message = sprintf(_('%s is currently undergoing maintenance. Please try again later.'), $fm_name);
				}
				if ($logged_in === false) {
					echo (array_key_exists('username', $_POST) && $_POST['username']) ? 'failed' : 'force_logout';
				} elseif (is_array($logged_in)) {
					if ($logged_in['type'] == '2fa') {
						echo $GLOBALS['RELPATH'] . 'two-factor/';
					} else {
						list($reset_key, $user_login) = $logged_in['content'];
						echo "password_reset.php?key=$reset_key&login=$user_login";
					}
				} elseif ($logged_in !== true) {
					printf('<p class="failed">%s</p>', $logged_in);
				} elseif (isUpgradeAvailable()) {
					if (currentUserCan(array('do_everything', 'manage_modules')) || (getOption('fm_db_version') < 32 && $_SESSION['user']['fm_perms'] & 1)) {
						echo $GLOBALS['RELPATH'] . 'fm-upgrade.php';
					} else {
						$fm_login->logout();
						$message = ($is_maintanance_mode) ? $maintenance_message : sprintf(_('The database for %s and its modules still needs to be upgraded.<br />Please contact a privileged user.'), $fm_name);
						printf('<p class="failed">%s</p>', $message);
					}
				} elseif ($is_maintanance_mode) {
					if (currentUserCan('manage_modules')) {
						echo $_SERVER['REQUEST_URI'];
					} else {
						$fm_login->logout();
						printf('<p class="failed">%s</p>', $maintenance_message);
					}
				} else {
					echo $_SERVER['REQUEST_URI'];
				}
			} else {
				if (!$logged_in) {
					$fm_login->printLoginForm();
				} else {
					header('Location: ' . $_SERVER['REQUEST_URI']);
					exit;
				}
			}
			
			exit;
		}
	
		/** Enforce authentication */
		if (!$is_logged_in) {
			if (defined('AJAX')) {
				exit('force_logout');
			}
			$fm_login->printLoginForm();
		}
		
		/** Show/Hide errors */
		if (getOption('show_errors')) {
			error_reporting(E_ALL);
			ini_set('display_errors', true);
		} else {
			ini_set('display_errors', false);
			error_reporting(0);
		}
		
		/** Include module variables */
		if (isset($_SESSION['module'])) include(ABSPATH . 'fm-modules/' . $_SESSION['module'] . '/variables.inc.php');

		/** Handle module change request */
		if (isset($_REQUEST['module']) && !isset($_REQUEST['action'])) {
			session_start();
			setUserModule($_REQUEST['module']);
			session_write_close();
			header('Location: ' . $GLOBALS['RELPATH']);
			exit;
		}
		
		/** Ensure fM version meets the module minimum required version */
		if (isset($_SESSION['module']) && $_SESSION['module'] != $fm_name) {
			$module_version = getOption('version', 0, $_SESSION['module']);
			if ($module_version !== false) {
				$active_modules = getActiveModules();
				if (in_array($_SESSION['module'], $active_modules)) {
					// Deactivate module if fM version less than required
					require(ABSPATH . 'fm-includes/version.php');
					if (version_compare($fm_version, $__FM_CONFIG[$_SESSION['module']]['required_fm_version'], '<')) {
						include(ABSPATH . 'fm-modules' . DIRECTORY_SEPARATOR . $fm_name . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR . 'class_tools.php');
						if ($fm_tools->manageModule(sanitize($_SESSION['module']), 'deactivate')) {
							addLogEntry(sprintf(_('%s was deactivated'), $_SESSION['module']), $fm_name);
						}
					}
				}
			}
		}
		
		/** Ensure selected module is indeed active */
		if (isset($_SESSION['module']) && $_SESSION['module'] != $fm_name && !in_array($_SESSION['module'], getActiveModules())) {
			session_start();
			$_SESSION['module'] = $fm_name;
			session_write_close();
			header('Location: ' . $GLOBALS['RELPATH'] . 'modules.php');
			exit;
		}
		
		if (!defined('UPGRADE')) {
			/** Once logged in process the menuing */
			if ($is_logged_in) {
				if (isUpgradeAvailable() || (isMaintenanceMode() && !currentUserCan('manage_modules'))) {
					if (defined('AJAX')) {
						exit('<div class="hidden">force_logout</div>');
					}
					$fm_login->logout();
					header('Location: ' . $GLOBALS['RELPATH']);
					exit;
				}
			}
		}
		
		/** Handle sort orders */
		if (array_key_exists('sort_by', $_GET)) {
			handleSortOrder();
		}
		
		/** Handle pagination record counts */
		if (array_key_exists('rc', $_GET)) {
			session_start();
			$_SESSION['user']['record_count'] = in_array($_GET['rc'], $__FM_CONFIG['limit']['records']) ? $_GET['rc'] : $__FM_CONFIG['limit']['records'][0];
		} else {
			if (!isset($_SESSION['user']['record_count'])) {
				session_start();
				$_SESSION['user']['record_count'] = $__FM_CONFIG['limit']['records'][0];
			}
		}
		session_write_close();
		
		/** Debug mode */
		if (array_key_exists('debug', $_GET)) {
			echo '<pre>';
			print_r($_SESSION);
			echo '</pre>';
		}
		
		$page = isset($_GET['p']) && intval($_GET['p']) > 0 ? intval($_GET['p']) : 1;
		
		/** Build the user menu */
		include(ABSPATH . 'fm-modules' . DIRECTORY_SEPARATOR . 'facileManager' . DIRECTORY_SEPARATOR . 'menu.php');
	} elseif (defined('CLIENT')) {
		$fmdb = new fmdb($__FM_CONFIG['db']['user'], $__FM_CONFIG['db']['pass'], $__FM_CONFIG['db']['name'], $__FM_CONFIG['db']['host']);

		/** Trim and sanitize inputs */
		$_POST = cleanAndTrimInputs($_POST);
	}
	
	if ($invoke_api) {
		/** Set the module_name from URI path if available */
		if (strpos($GLOBALS['path_parts']['path'] . '/', '/api/') !== false) {
			$_path_parts = explode('/', $GLOBALS['path_parts']['path']);
			$_api_key = array_search('api', $_path_parts);
			/** Get the module_name */
			if (isset($_path_parts[$_api_key + 1])) {
				$_module = $_path_parts[$_api_key + 1];
				$_module_arr = getAvailableModules();
				if (($_arr_key = array_search(strtolower($_module), array_map('strtolower', $_module_arr))) !== false) {
					$_POST['module_name'] = $module_name = $_module_arr[$_arr_key];
				}
			}
			unset($_path_parts, $_api_key, $_module, $_module_arr, $_arr_key);
		}

		/** Get API input body */
		parse_str(file_get_contents('php://input'), $api_input);
		if (count($api_input)) {
			if (isset($api_input['module_name'])) {
				$_POST['module_name'] = $api_input['module_name'];
			}
			if (isset($api_input['server_client_version'])) {
				$api_call_from_client_app = true;
			}
		}
	}
	
	if (isset($_POST['module_name'])) {
		session_start();
		$_SESSION['module'] = $_POST['module_name'];
		session_write_close();
	}

	/** Include module functions file */
	if (isset($_SESSION['module']) && $_SESSION['module'] != $fm_name) {
		/** Get available module variables */
		$module_var_file = ABSPATH . 'fm-modules' . DIRECTORY_SEPARATOR . $_SESSION['module'] . DIRECTORY_SEPARATOR . 'variables.inc.php';
		if (file_exists($module_var_file)) {
			include($module_var_file);
		}
		
		/** Get available module functions */
		$module_functions_file = ABSPATH . 'fm-modules' . DIRECTORY_SEPARATOR . $_SESSION['module'] . DIRECTORY_SEPARATOR . 'functions.php';
		if (is_file($module_functions_file) && !function_exists('moduleFunctionalCheck')) {
			include_once($module_functions_file);
		}

		if (!defined('CLIENT') && !defined('INSTALL') && !defined('UPGRADE') && !defined('FM_NO_CHECKS')) {
			if (function_exists('buildModuleMenu')) {
				buildModuleMenu();
			}
		}
	}

} elseif (!defined('FM_NO_CHECKS')) {

	/** A config file doesn't exist */
	header('Location: ' . $GLOBALS['RELPATH'] . 'fm-install.php');
	exit;

}
