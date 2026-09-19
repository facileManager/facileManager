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
 | fmDNS: Easily manage one or more ISC BIND servers                       |
 +-------------------------------------------------------------------------+
 | http://www.facilemanager.com/modules/fmdns/                             |
 +-------------------------------------------------------------------------+
 | Add more form elements                                                  |
 +-------------------------------------------------------------------------+
*/

if (!defined('AJAX')) define('AJAX', true);
require_once('../../../fm-init.php');

$zone_access_allowed = true;

include(ABSPATH . 'fm-modules/' . $_SESSION['module'] . '/classes/class_records.php');

if (is_array($_POST) && count($_POST)) {
	if (!isset($_POST['record_type'])) $_POST['record_type'] = 'ALL';

	if (isset($_POST['action']) && $_POST['action'] == 'get-record-value-form' && isset($_POST['record_type'])) {
		$results = null;
		extract($_POST);
		$index = 1;
		if (isset($id_index)) {
			preg_match('/\[\d+\]/', $id_index, $matches);
			if ($matches) {
				$index = intval(str_replace(array('[', ']'), '', $matches[0]));
			}
		}
		if (isset($page_record_type)) {
			$results = new stdClass();
			$results->page_record_type = $page_record_type;
		}
		echo $fm_dns_records->getInputForm($record_type, true, $domain_id, $results, 'record-value-group-only', $index);
		exit;
	}
	if (isset($_POST['action']) && $_POST['action'] == 'get-record-overwrite-form' && isset($_POST['record_type'])) {
		$results = null;
		extract($_POST);
		$get_original = (bool) ($get_original ?? false);
		if (isset($get_original) && $get_original) {
			basicGet('fm_' . $__FM_CONFIG['fmDNS']['prefix'] . 'records', getNameFromID($record_id, "fm_{$__FM_CONFIG['fmDNS']['prefix']}records", 'record_', 'record_id', 'record_skip_id'), 'record_', 'record_id');
			$include = 'get-original-record';
			$index = 1;
		} else {
			basicGet('fm_' . $__FM_CONFIG['fmDNS']['prefix'] . 'records', $record_id, 'record_', 'record_id');
			$include = 'get-record-overwrite-form';
			$index = $record_id;
		}
		if ($fmdb->num_rows) {
			$results = $fmdb->last_result[0];
			if (isset($page_record_type)) {
				$record_type = $page_record_type;
			}
			
			echo $fm_dns_records->getInputForm($record_type, !$get_original, $domain_id, $results, 'get-record-overwrite-form', $index);
		}
		exit;
	}
	if (currentUserCan('manage_records', $_SESSION['module'])) {
		if (array_key_exists('domain_id', $_POST) && array_key_exists('record_type', $_POST)) {
			extract($_POST);
			$additional_lines = $fm_dns_records->getInputForm($record_type, true, $domain_id, null, 'no-actions', ($clicks) + 1);
			echo $additional_lines;
		}
	}
}
