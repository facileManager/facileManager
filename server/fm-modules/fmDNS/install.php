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
*/

if (!function_exists('installfmDNSSchema')) {
  function installfmDNSSchema($database, $module, $noisy = 'noisy') {
    global $fmdb;
    
    /** Include module variables */
    @include(ABSPATH . 'fm-modules' . DIRECTORY_SEPARATOR . $module . DIRECTORY_SEPARATOR . 'variables.inc.php');
    
    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}acls` (
    `acl_id` INT(11) NOT NULL AUTO_INCREMENT ,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` varchar(255) NOT NULL DEFAULT '0',
    `acl_parent_id` INT NOT NULL DEFAULT '0',
    `acl_name` VARCHAR(255) NULL DEFAULT NULL,
    `acl_addresses` TEXT NULL DEFAULT NULL,
    `acl_comment` text,
    `acl_status` ENUM( 'active',  'disabled',  'deleted') NOT NULL DEFAULT  'active',
    PRIMARY KEY (`acl_id`)
  ) ENGINE = INNODB DEFAULT CHARSET=utf8;
  TABLESQL;
    
    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (
    `cfg_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` varchar(255) NOT NULL DEFAULT '0',
    `cfg_type` varchar(255) NOT NULL DEFAULT 'global',
    `server_id` int(11) NOT NULL DEFAULT '0',
    `view_id` int(11) NOT NULL DEFAULT '0',
    `domain_id` varchar(100) NOT NULL DEFAULT '0',
    `cfg_isparent` enum('yes','no') NOT NULL DEFAULT 'no',
    `cfg_parent` int(11) NOT NULL DEFAULT '0',
    `cfg_order_id` int(11) NOT NULL DEFAULT '0',
    `cfg_name` varchar(50) NOT NULL,
    `cfg_data` text NOT NULL,
    `cfg_in_clause` enum('yes','no') NOT NULL DEFAULT 'yes',
    `cfg_comment` text,
    `cfg_status` enum('hidden','active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`cfg_id`),
    KEY `idx_domain_id` (`domain_id`)
  ) ENGINE=INNODB  DEFAULT CHARSET=utf8 ;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}controls` (
    `control_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` varchar(255) NOT NULL DEFAULT '0',
    `control_type` enum('controls','statistics') NOT NULL DEFAULT 'controls',
    `control_ip` varchar(15) NOT NULL DEFAULT '*',
    `control_port` int(5) NOT NULL DEFAULT '953',
    `control_addresses` text NOT NULL,
    `control_keys` varchar(255) DEFAULT NULL,
    `control_comment` text,
    `control_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`control_id`)
  ) ENGINE = INNODB DEFAULT CHARSET=utf8;
  TABLESQL;
    
    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}domains` (
    `domain_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `domain_template` ENUM('yes','no') NOT NULL DEFAULT 'no',
    `domain_default` ENUM('yes','no') NOT NULL DEFAULT 'no',
    `domain_template_id` INT(11) NOT NULL DEFAULT '0',
    `domain_ttl` varchar(50) DEFAULT NULL,
    `soa_id` int(11) NOT NULL DEFAULT '0',
    `soa_serial_no` INT(2) NOT NULL DEFAULT  '0',
    `soa_serial_no_previous` INT(2) NOT NULL DEFAULT '0',
    `domain_name` varchar(255) NOT NULL DEFAULT '',
    `domain_groups` varchar(255) NOT NULL DEFAULT '0',
    `domain_name_servers` varchar(255) NOT NULL DEFAULT '0',
    `domain_view` varchar(255) NOT NULL DEFAULT '0',
    `domain_mapping` enum('forward','reverse') NOT NULL DEFAULT 'forward',
    `domain_type` enum('primary','secondary','forward','stub','redirect') NOT NULL DEFAULT 'primary',
    `domain_clone_domain_id` int(11) NOT NULL DEFAULT '0',
    `domain_clone_dname` ENUM('yes','no') NULL DEFAULT NULL,
    `domain_key_id` INT(11) NULL DEFAULT NULL,
    `domain_dynamic` ENUM('yes','no') NOT NULL DEFAULT 'no',
    `domain_dnssec` enum('yes','no') NOT NULL DEFAULT 'no',
    `domain_dnssec_generate_ds` enum('yes','no') NOT NULL DEFAULT 'no',
    `domain_dnssec_ds_rr` text,
    `domain_dnssec_parent_domain_id` int(11) NOT NULL DEFAULT '0',
    `domain_dnssec_sig_expire` int(2) NOT NULL DEFAULT '0',
    `domain_dnssec_signed` INT(2) NOT NULL DEFAULT '0',
    `domain_dnssec_sign_inline` ENUM('yes','no') NOT NULL DEFAULT 'no',
    `domain_comment` TEXT NULL DEFAULT NULL,
    `domain_check_config` ENUM('yes','no') NOT NULL DEFAULT 'yes',
    `domain_reload` enum('yes','no') NOT NULL DEFAULT 'no',
    `domain_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`domain_id`),
    KEY `idx_domain_status` (`domain_status`)
  ) ENGINE=INNODB DEFAULT CHARSET=utf8 ;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}domain_groups` (
    `group_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL,
    `group_name` varchar(128) NOT NULL,
    `group_comment` text NOT NULL,
    `group_status` enum('active','disabled','deleted') NOT NULL,
    PRIMARY KEY (`group_id`)
  ) ENGINE=INNODB DEFAULT CHARSET=utf8;
  TABLESQL;

  $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}files` (
    `file_id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` varchar(255) NOT NULL DEFAULT '0',
    `file_location` ENUM('\$ROOT') NOT NULL DEFAULT '\$ROOT',
    `file_name` VARCHAR(255) NOT NULL,
    `file_contents` mediumtext,
    `file_comment` text,
    `file_status` ENUM( 'active', 'disabled', 'deleted') NOT NULL DEFAULT 'active'
  ) ENGINE = INNODB DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}functions` (
    `def_id` int(11) NOT NULL AUTO_INCREMENT,
    `def_function` enum('options','logging','key','view','http','tls','dnssec-policy') NOT NULL,
    `def_option_type` enum('global','ratelimit','rrset','rpz') NOT NULL DEFAULT 'global',
    `def_option` varchar(255) NOT NULL,
    `def_type` varchar(200) NOT NULL,
    `def_multiple_values` enum('yes','no') NOT NULL DEFAULT 'no',
    `def_clause_support` varchar(10) NOT NULL DEFAULT 'O',
    `def_zone_support` VARCHAR(10) NULL DEFAULT NULL,
    `def_dropdown` enum('yes','no') NOT NULL DEFAULT 'no',
    `def_max_parameters` int(3) NOT NULL DEFAULT '1',
    `def_minimum_version` VARCHAR(20) NULL DEFAULT NULL,
    `def_removed_version` VARCHAR(20) NULL DEFAULT NULL,
    PRIMARY KEY (`def_id`),
    KEY `idx_def_option` (`def_option`)
  ) ENGINE=INNODB  DEFAULT CHARSET=utf8 ;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}keys` (
    `key_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `domain_id` INT(11) NULL DEFAULT NULL,
    `key_type` enum('tsig','dnssec') NOT NULL DEFAULT 'tsig',
    `key_subtype` ENUM('ZSK','KSK') NULL,
    `key_name` varchar(255) NOT NULL,
    `key_algorithm` enum('hmac-md5','hmac-sha1','hmac-sha224','hmac-sha256','hmac-sha384','hmac-sha512','rsamd5','rsasha1','dsa','nsec3rsasha1','nsec3dsa','rsasha256','rsasha512','eccgost','ecdsap256sha256','ecdsap384sha384') NOT NULL DEFAULT 'hmac-md5',
    `key_secret` TEXT NOT NULL,
    `key_public` text,
    `key_size` INT(2) NULL,
    `key_created` INT(2) NULL,
    `key_view` int(11) NOT NULL DEFAULT '0',
    `key_comment` text,
    `key_signing` enum('yes','no') NOT NULL DEFAULT 'no',
    `key_status` enum('active','disabled','revoked','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`key_id`)
  ) ENGINE = INNODB DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}masters` (
    `master_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` varchar(255) NOT NULL DEFAULT '0',
    `master_parent_id` int(11) NOT NULL DEFAULT '0',
    `master_name` varchar(255) DEFAULT NULL,
    `master_addresses` text,
    `master_port` int(5) DEFAULT NULL,
    `master_dscp` int(5) DEFAULT NULL,
    `master_key_id` int(11) NOT NULL DEFAULT '0',
    `master_tls_id` int(11) NOT NULL DEFAULT '0',
    `master_comment` text,
    `master_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`master_id`)
  ) ENGINE=INNODB  DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}records` (
    `record_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `domain_id` int(11) NOT NULL DEFAULT '0',
    `record_ptr_id` int(11) NOT NULL DEFAULT '0',
    `record_skip_id` INT NOT NULL DEFAULT '0',
    `record_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `record_name` varchar(255) DEFAULT '@',
    `record_value` mediumtext,
    `record_ttl` varchar(50) NOT NULL DEFAULT '',
    `record_class` enum('IN','CH','HS') NOT NULL DEFAULT 'IN',
    `record_type` enum('A','AAAA','CAA','CERT','CNAME','DHCID','DLV','DNAME','DNSKEY','DS','HINFO','KEY','KX','MX','NAPTR','NS','OPENPGPKEY','PTR','RP','SMIMEA','SSHFP','SRV','TLSA','TXT','URI','URL','CUSTOM') NOT NULL DEFAULT 'A',
    `record_priority` int(4) DEFAULT NULL,
    `record_weight` int(4) DEFAULT NULL,
    `record_port` int(4) DEFAULT NULL,
    `record_params` varchar(255) DEFAULT NULL,
    `record_regex` varchar(255) DEFAULT NULL,
    `record_os` varchar(255) DEFAULT NULL,
    `record_cert_type` tinyint(4) DEFAULT NULL,
    `record_key_tag` int(11) DEFAULT NULL,
    `record_algorithm` tinyint(4) DEFAULT NULL,
    `record_flags` enum('0','128','256','257','','U','S','A','P') DEFAULT NULL,
    `record_text` varchar(255) DEFAULT NULL,
    `record_comment` varchar(200) DEFAULT NULL,
    `record_append` enum('yes','no') NOT NULL DEFAULT 'no',
    `record_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`record_id`),
    KEY `idx_domain_id` (`domain_id`),
    KEY `idx_record_status` (`record_status`),
    KEY `idx_record_type` (`record_type`)
  ) ENGINE=INNODB DEFAULT CHARSET=utf8 ;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}records_skipped` (
    `skip_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL,
    `domain_id` int(11) NOT NULL,
    `record_id` int(11) NOT NULL,
    `record_status` enum('active','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`skip_id`),
    KEY `idx_record_id` (`record_id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}servers` (
    `server_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` int(10) NOT NULL,
    `server_name` varchar(255) NOT NULL,
    `server_address` varchar(255) DEFAULT NULL,
    `server_os` varchar(50) DEFAULT NULL,
    `server_os_distro` varchar(50) DEFAULT NULL,
    `server_type` enum('bind9','remote','url-only') NOT NULL DEFAULT 'bind9',
    `server_version` varchar(150) DEFAULT NULL,
    `server_run_as_predefined` enum('named','bind','daemon','as defined:') NOT NULL DEFAULT 'named',
    `server_run_as` varchar(50) DEFAULT NULL,
    `server_root_dir` varchar(255) NOT NULL,
    `server_chroot_dir` VARCHAR(255) DEFAULT NULL,
    `server_zones_dir` varchar(255) NOT NULL,
    `server_slave_zones_dir` varchar(255) DEFAULT NULL,
    `server_config_file` varchar(255) NOT NULL DEFAULT '/etc/named.conf',
    `server_url_server_type` enum('httpd','lighttpd','nginx') DEFAULT NULL,
    `server_url_config_file` varchar(255) DEFAULT NULL,
    `server_update_method` enum('http','https','cron','ssh') DEFAULT NULL,
    `server_update_port` int(5) DEFAULT NULL,
    `server_build_config` enum('yes','no') NOT NULL DEFAULT 'no',
    `server_update_config` enum('yes','no','conf') NOT NULL DEFAULT 'no',
    `server_installed` enum('yes','no') NOT NULL DEFAULT 'no',
    `server_client_version` varchar(150) DEFAULT NULL,
    `server_menu_display` enum('include','exclude') NOT NULL DEFAULT 'include',
    `server_key_with_rndc` ENUM('default','yes','no') NOT NULL DEFAULT 'default',
    `server_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'disabled',
    PRIMARY KEY (`server_id`),
    UNIQUE KEY `idx_server_serial_no` (`server_serial_no`)
  ) ENGINE = INNODB  DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}server_groups` (
    `group_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL,
    `group_name` varchar(128) NOT NULL,
    `group_auto_also_notify` ENUM('yes','no') NOT NULL DEFAULT 'no',
    `group_masters` text NOT NULL,
    `group_slaves` text NOT NULL,
    `group_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`group_id`)
  ) ENGINE=INNODB DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}soa` (
    `soa_id` int(11) NOT NULL AUTO_INCREMENT,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `soa_template` ENUM(  'yes',  'no' ) NOT NULL DEFAULT  'no',
    `soa_default` ENUM(  'yes',  'no' ) NOT NULL DEFAULT  'no',
    `soa_name` varchar(255) DEFAULT NULL,
    `soa_ttl` varchar(50) DEFAULT '1200',
    `soa_master_server` varchar(255) NOT NULL DEFAULT '',
    `soa_append` enum('yes','no') NOT NULL DEFAULT 'yes',
    `soa_email_address` varchar(255) NOT NULL DEFAULT '',
    `soa_refresh` varchar(50) DEFAULT '21600',
    `soa_retry` varchar(50) DEFAULT '7200',
    `soa_expire` varchar(50) DEFAULT '604800',
    `soa_ncache` varchar(50) DEFAULT '1200',
    `soa_status` enum('active','disabled','deleted') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`soa_id`)
  ) ENGINE=INNODB DEFAULT CHARSET=utf8 ;
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}track_builds` (
    `domain_id` int(11) NOT NULL,
    `server_serial_no` int(11) NOT NULL
  ) ENGINE=INNODB DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  ALTER TABLE `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}track_builds`
    ADD UNIQUE KEY `uq_domain_server` (`domain_id`,`server_serial_no`);
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}track_reloads` (
    `domain_id` int(11) NOT NULL,
    `server_serial_no` int(11) NOT NULL
  ) ENGINE = INNODB DEFAULT CHARSET=utf8;
  TABLESQL;

    $table[] = <<<TABLESQL
  ALTER TABLE `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}track_reloads`
    ADD UNIQUE KEY `uq_domain_server` (`domain_id`,`server_serial_no`);
  TABLESQL;

    $table[] = <<<TABLESQL
  CREATE TABLE IF NOT EXISTS `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}views` (
    `view_id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY ,
    `account_id` int(11) NOT NULL DEFAULT '1',
    `server_serial_no` varchar(255) NOT NULL DEFAULT '0',
    `view_order_id` int(11) NOT NULL,
    `view_name` VARCHAR(255) NOT NULL ,
    `view_key_id` int(11) NOT NULL DEFAULT '0',
    `view_comment` text,
    `view_status` ENUM( 'active', 'disabled', 'deleted') NOT NULL DEFAULT 'active'
  ) ENGINE = INNODB DEFAULT CHARSET=utf8;
  TABLESQL;


    /** fm_prefix_config inserts */
    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '0', '0', 'directory', '\$ROOT', 'hidden' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE account_id = '0');
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'version', 'none', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'version' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'hostname', 'none', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'hostname' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'recursion', 'no', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'recursion' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'statistics-file', '"\$ROOT/named.stats"', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'statistics-file' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'zone-statistics', 'yes', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'zone-statistics' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'pid-file', '"\$ROOT/named.pid"', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'pid-file' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'dump-file', '"\$ROOT/named.dump"', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'dump-file' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'auth-nxdomain', 'no', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'auth-nxdomain' AND server_serial_no = '0'
    );
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` (account_id, cfg_parent, cfg_name, cfg_data, cfg_status) 
    SELECT '1', '0', 'interface-interval', '0', 'active' FROM DUAL
  WHERE NOT EXISTS
    (SELECT * FROM `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}config` WHERE 
    account_id = '1' AND cfg_parent = '0' AND cfg_name = 'interface-interval' AND server_serial_no = '0'
    );
  INSERTSQL;
    
    
    
    /** fm_prefix_functions inserts*/
    $inserts[] = <<<INSERTSQL
  INSERT IGNORE INTO  `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}functions` (
  `def_function` ,
  `def_option` ,
  `def_type` ,
  `def_multiple_values` ,
  `def_clause_support`,
  `def_zone_support`,
  `def_dropdown`,
  `def_minimum_version`,
  `def_removed_version`
  )
  VALUES 
  ('key', 'algorithm', 'string', 'no', 'K', NULL, 'no', NULL, NULL),
  ('key', 'secret', 'quoted_string', 'no', 'K', NULL, 'no', NULL, NULL),
  ('options', 'acache-cleaning-interval', '( minutes )', 'no', 'OV', NULL, 'no', NULL, '9.18.0'),
  ('options', 'acache-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'additional-from-auth', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'additional-from-cache', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'allow-new-zones', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'allow-notify', '( address_match_element )', 'yes', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'allow-proxy', '( address_match_element )', 'yes', 'OV', NULL, 'no', '9.19.19', NULL),
  ('options', 'allow-proxy-on', '( address_match_element )', 'yes', 'OV', NULL, 'no', '9.19.19', NULL),
  ('options', 'allow-query', '( address_match_element )', 'yes', 'OVZ', 'PSR', 'no', NULL, NULL),
  ('options', 'allow-query-cache', '( address_match_element )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'allow-query-cache-on', '( address_match_element )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'allow-query-on', '( address_match_element )', 'yes', 'OVZ', 'PSR', 'no', NULL, NULL),
  ('options', 'allow-recursion', '( address_match_element )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'allow-recursion-on', '( address_match_element )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'allow-transfer', '( address_match_element )', 'yes', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'allow-update', '( address_match_element )', 'yes', 'OVZ', 'P', 'no', NULL, NULL),
  ('options', 'allow-update-forwarding', '( address_match_element )', 'yes', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'allow-v6-synthesis', '( address_match_element )', 'yes', 'O', NULL, 'no', NULL, '9.18.0'),
  ('options', 'also-notify', '( ipv4_address | ipv6_address ) [ port ( ip_port | * ) ]', 'yes', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'alt-transfer-source', '( ipv4_address | * ) [ port ( ip_port | * ) ]', 'no', 'OVZ', 'PS', 'no', NULL, '9.20.0'),
  ('options', 'alt-transfer-source-v6', '( ipv6_address | * ) [ port ( ip_port | * ) ]', 'no', 'OVZ', 'PS', 'no', NULL, '9.20.0'),
  ('options', 'answer-cookie', '( yes | no )', 'no', 'O', NULL, 'yes', '9.11.4', NULL),
  ('options', 'attach-cache', '( quoted_string )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'auth-nxdomain', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'auto-dnssec', '( allow | maintain | off )', 'no', 'OVZ', 'PS', 'yes', '9.7.0', '9.20.0'),
  ('options', 'automatic-interface-scan', '( yes | no )', 'no', 'O', NULL, 'yes', '9.10.0', NULL),
  ('options', 'avoid-v4-udp-ports', '( range ip_port ip_port )', 'yes', 'O', NULL, 'no', NULL, NULL),
  ('options', 'avoid-v6-udp-ports', '( range ip_port ip_port )', 'yes', 'O', NULL, 'no', NULL, NULL),
  ('options', 'bindkeys-file', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'blackhole', '( address_match_element )', 'yes', 'O', NULL, 'no', NULL, NULL),
  ('options', 'bogus', '( yes | no )', 'no', 'S', NULL, 'yes', NULL, NULL),
  ('options', 'check-dup-records', '( fail | warn | ignore )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-integrity', '( yes | no )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-mx', '( fail | warn | ignore )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-mx-cname', '( fail | warn | ignore )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-names', '( warn | fail | ignore )', 'no', 'Z', 'PS', 'yes', NULL, NULL),
  ('options', 'check-sibling', '( yes | no )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-spf', '( warn | ignore )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-srv-cname', '( fail | warn | ignore )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'check-svcb', '( yes | no )', 'no', 'OVZ', 'P', 'yes', '9.19.6', NULL),
  ('options', 'check-wildcard', '( yes | no )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'checkds', '( explicit | integer )', 'no', 'Z', 'PS', 'no', '9.19.12', NULL),
  ('options', 'cleaning-interval', '( minutes )', 'no', 'OV', NULL, 'no', NULL, '9.18.0'),
  ('options', 'clients-per-query', '( integer )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'cookie-algorithm', '( aes | sha1 | sha256 )', 'no', 'O', NULL, 'yes', '9.11.0', NULL),
  ('options', 'cookie-secret', '( quoted_string )', 'yes', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'coresize', '( size_spec )', 'no', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'database', '( quoted_string )', 'no', 'Z', 'PS', 'no', NULL, NULL),
  ('options', 'datasize', '( size_spec )', 'no', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'delegation-only', '( yes | no )', 'no', 'Z', 'F', 'yes', NULL, NULL),
  ('options', 'deny-answer-addresses', '( address_match_element ) [ except-from { ( address_match_element ) } ]', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'deny-answer-aliases', '( quoted_string ) [ except-from { ( quoted_string ) } ]', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'dialup', '( yes | no | notify | refresh | passive | notify-passive )', 'no', 'OVZ', 'PS', 'yes', NULL, NULL),
  ('options', 'dlz', '( quoted_string )', 'yes', 'Z', 'PSR', 'no', NULL, NULL),
  ('options', 'dns64-contact', '( string )', 'no', 'OV', NULL, 'no', '9.8.0', NULL),
  ('options', 'dns64-server', '( string )', 'no', 'OV', NULL, 'no', '9.8.0', NULL),
  ('options', 'dnskey-sig-validity', '( integer )', 'no', 'OVZ', 'P', 'no', '9.16.0', NULL),
  ('options', 'dnsrps-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.16.0', NULL),
  ('options', 'dnsrps-library', '( quoted_string )', 'no', 'O', NULL, 'no', '9.19.24', NULL),
  ('options', 'dnsrps-options', '( quoted_string )', 'yes', 'OV', NULL, 'no', '9.16.0', NULL),
  ('options', 'dnssec-accept-expired', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'dnssec-dnskey-kskonly', '( yes | no )', 'no', 'OVZ', 'PS', 'yes', NULL, NULL),
  ('options', 'dnssec-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'dnssec-loadkeys-interval', '( minutes )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'dnssec-lookaside', '( auto | no | domain trust-anchor domain )', 'no', 'OV', NULL, 'no', NULL, NU'9.18.0'LL),
  ('options', 'dnssec-must-be-secure', 'domain ( yes | no )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'dnssec-policy', '( default | insecure | none )', 'no', 'OVZ', 'PS', 'yes', '9.16.0', NULL),
  ('options', 'dnssec-secure-to-insecure', '( yes | no )', 'no', 'OVZ', 'P', 'yes', NULL, NULL),
  ('options', 'dnssec-update-mode', '( maintain | no-resign )', 'no', 'OZ', 'PS', 'yes', '9.9.0', NULL),
  ('options', 'dnssec-validation', '( yes | no | auto )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'dnstap', '( auth | auth response | auth query | client | client response | client query | forwarder | forward response | forwarder query | resolver | resolver response | resolver query )', 'yes', 'OV', NULL, 'yes', '9.11.0', NULL),
  ('options', 'dnstap-identity', '( quoted_string | hostname | none )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'dnstap-output', '( file | unix ) ( quoted_string )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'dnstap-version', '( quoted_string | none )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'dscp', '( integer )', 'no', 'O', NULL, 'no', '9.10.0', '9.20.0'),
  ('options', 'dual-stack-servers', '( quoted_string )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'dump-file', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'edns', '( yes | no )', 'no', 'S', NULL, 'yes', NULL, NULL),
  ('options', 'edns-udp-size', '( size_spec )', 'no', 'OSV', NULL, 'no', NULL, NULL),
  ('options', 'edns-version', '( integer )', 'no', 'S', NULL, 'no', '9.11.0', NULL),
  ('options', 'empty-contact', '( string )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'empty-server', '( string )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'empty-zones-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'fetch-quota-params', '( integer fixedpoint fixedpoint fixedpoint )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'fetches-per-server', '( integer [ ( drop | fail ) ] )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'fetches-per-zone', '( integer [ ( drop | fail ) ] )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'files', '( size_spec )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'filter-aaaa', '( address_match_element )', 'yes', 'O', NULL, 'no', NULL, '9.18.0'),
  ('options', 'filter-aaaa-on-v4', '( yes | no | break-dnssec )', 'no', 'O', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'filter-aaaa-on-v6', '( yes | no | break-dnssec )', 'no', 'O', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'flush-zones-on-shutdown', '( yes | no )', 'no', 'O', NULL, 'yes', NULL, NULL),
  ('options', 'forward', '( first | only )', 'no', 'OVZ', 'PSF', 'yes', NULL, NULL),
  ('options', 'forwarders', '[ port ( ip_port | * ) ] { ( ipv4_address | ipv6_address ) } [ port ( ip_port | * ) ]', 'yes', 'OVZ', 'PSF', 'no', NULL, NULL),
  ('options', 'fstrm-set-buffer-hint', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'fstrm-set-flush-timeout', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'fstrm-set-input-queue-size', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'fstrm-set-output-notify-threshold', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'fstrm-set-output-queue-model', '( mpsc | spsc )', 'no', 'O', NULL, 'yes', '9.11.0', NULL),
  ('options', 'fstrm-set-output-queue-size', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'fstrm-set-reopen-interval', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'geoip-directory', '( quoted_string )', 'no', 'O', NULL, 'no', '9.10.0', NULL),
  ('options', 'geoip-use-ecs', '( yes | no )', 'no', 'O', NULL, 'yes', '9.11.0', '9.18.0'),
  ('options', 'glue-cache', '( yes | no )', 'no', 'O', NULL, 'yes', '9.13.0', '9.20.0'),
  ('options', 'heartbeat-interval', '( minutes )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'hostname', '( quoted_string | none )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'http-listener-clients', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'http-port', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'http-streams-per-connection', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'https-port', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'inline-signing', '( yes | no )', 'no', 'Z', 'PS', 'yes', '9.9.0', NULL),
  ('options', 'interface-interval', '( minutes )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'ipv4only-contact', '( quoted_string )', 'no', 'OV', NULL, 'no', '9.18.0', NULL),
  ('options', 'ipv4only-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.18.0', NULL),
  ('options', 'ipv4only-server', '( quoted_string )', 'no', 'OV', NULL, 'no', '9.18.0', NULL),
  ('options', 'ixfr-from-differences', '( yes | no | primary | secondary )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'ixfr-from-differences', '( yes | no )', 'no', 'Z', 'PS', 'yes', NULL, NULL),
  ('options', 'journal', '( quoted_string )', 'no', 'Z', 'PS', 'no', NULL, NULL),
  ('options', 'keep-response-order', '( address_match_element )', 'yes', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'key-directory', '( quoted_string )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'keys', '( key_id )', 'no', 'S', NULL, 'no', NULL, NULL),
  ('options', 'lame-ttl', '( seconds )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'lmdb-mapsize', '( size_spec )', 'no', 'OV', NULL, 'no', '9.11.2', NULL),
  ('options', 'lock-file', '( quoted_string | none )', 'no', 'O', NULL, 'no', '9.11.0', '9.20.0'),
  ('options', 'lwres-clients', '( integer )', 'no', 'R', NULL, 'no', '9.11.0', NULL),
  ('options', 'lwres-tasks', '( integer )', 'no', 'R', NULL, 'no', '9.11.0', NULL),
  ('options', 'managed-keys-directory', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'masterfile-format', '( text | raw | map )', 'no', 'OVZ', 'PSR', 'yes', NULL, NULL),
  ('options', 'masterfile-style', '( relative | full )', 'no', 'OVZ', 'PSBR', 'yes', '9.9.0', NULL),
  ('options', 'primaries', '( { ipv4_address | ipv6_address } )', 'yes', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'match-clients', '( address_match_element )', 'yes', 'V', NULL, 'no', NULL, NULL),
  ('options', 'match-destinations', '( address_match_element )', 'yes', 'V', NULL, 'no', NULL, NULL),
  ('options', 'match-mapped-addresses', '( yes | no )', 'no', 'O', NULL, 'yes', NULL, NULL),
  ('options', 'match-recursive-only', '( yes | no )', 'no', 'V', NULL, 'yes', NULL, NULL),
  ('options', 'max-acache-size', '( size_spec )', 'no', 'OV', NULL, 'no', NULL, '9.18.0'),
  ('options', 'max-cache-size', '( size_spec )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'max-cache-ttl', '( seconds )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'max-clients-per-query', '( integer )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'max-ixfr-ratio', '( unlimited | percentage )', 'no', 'OVZ', 'PS', 'no', '9.16.0', NULL),
  ('options', 'max-journal-size', '( size_spec )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'max-ncache-ttl', '( seconds )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'max-query-count', '( integer )', 'no', 'OV', NULL, 'no', '9.18.33', NULL),
  ('options', 'max-query-restarts', '( integer )', 'no', 'OV', NULL, 'no', '9.20.1', NULL),
  ('options', 'max-records', '( integer )', 'no', 'OVZ', 'PSR', 'no', NULL, NULL),
  ('options', 'max-records-per-type', '( integer )', 'no', 'OVZ', 'PSR', 'no', '9.18.28', NULL),
  ('options', 'max-recursion-depth', '( integer )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'max-recursion-queries', '( integer )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'max-refresh-time', '( seconds )', 'no', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'max-retry-time', '( seconds )', 'no', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'max-rsa-exponent-size', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'max-stale-ttl', '( integer )', 'no', 'OV', NULL, 'no', '9.12.1', NULL),
  ('options', 'max-transfer-idle-in', '( minutes )', 'no', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'max-transfer-idle-out', '( minutes )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'max-transfer-time-in', '( minutes )', 'no', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'max-transfer-time-out', '( minutes )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'max-types-per-name', '( integer )', 'no', 'OVZ', 'PSR', 'no', '9.18.28', NULL),
  ('options', 'max-udp-size', '( size_spec )', 'no', 'OSV', NULL, 'no', NULL, NULL),
  ('options', 'max-validation-failures-per-fetch', '( integer )', 'no', 'OV', NULL, 'no', '9.17.0', NULL),
  ('options', 'max-validations-per-fetch', '( integer )', 'no', 'OV', NULL, 'no', '9.17.0', NULL),
  ('options', 'max-zone-ttl', '( unlimited | integer )', 'no', 'OZ', 'PR', 'no', '9.11.0', NULL),
  ('options', 'memstatistics', '( yes | no )', 'no', 'O', NULL, 'yes', NULL, NULL),
  ('options', 'memstatistics-file', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'message-compression', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.11.0', NULL),
  ('options', 'min-cache-ttl', '( seconds )', 'no', 'OV', NULL, 'no', '9.14.0', NULL),
  ('options', 'min-ncache-ttl', '( seconds )', 'no', 'OV', NULL, 'no', '9.14.0', NULL),
  ('options', 'min-refresh-time', '( seconds )', 'no', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'min-retry-time', '( seconds )', 'no', 'OVZ', 'S', 'no', NULL, NULL),
  ('options', 'min-transfer-rate-in', '( integer integer )', 'no', 'OVZ', 'SB', 'no', '9.20.7', NULL),
  ('options', 'minimal-any', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.11.0', NULL),
  ('options', 'minimal-responses', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'multi-master', '( yes | no )', 'no', 'OVZ', 'S', 'yes', NULL, NULL),
  ('options', 'new-zones-directory', '( quoted_string )', 'no', 'OV', NULL, 'no', '9.12.1', NULL),
  ('options', 'no-case-compress', '( address_match_element )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'nocookie-udp-size', '( integer )', 'no', 'OV', NULL, 'no', '9.11.0', NULL),
  ('options', 'ndots', '( integer )', 'no', 'R', NULL, 'no', NULL, NULL),
  ('options', 'notify', '( yes | no | explicit | primary-only )', 'no', 'OVZ', 'PS', 'yes', NULL, NULL),
  ('options', 'notify-defer', '( integer )', 'no', 'OVZ', 'PS', 'no', '9.21.9', NULL),
  ('options', 'notify-delay', '( seconds )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'notify-rate', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'notify-source', '( ipv4_address | * ) [ port ( ip_port | * ) ]', 'no', 'OSVZ', 'PS', 'no', NULL, NULL),
  ('options', 'notify-source-v6', '( ipv6_address | * ) [ port ( ip_port | * ) ]', 'no', 'OSVZ', 'PS', 'no', NULL, NULL),
  ('options', 'notify-to-soa', '( yes | no )', 'no', 'OVZ', 'PS', 'yes', NULL, NULL),
  ('options', 'nta-lifetime', '( duration )', 'no', 'OV', NULL, 'no', '9.11.0', NULL),
  ('options', 'nta-recheck', '( duration )', 'no', 'OV', NULL, 'no', '9.11.0', NULL),
  ('options', 'nxdomain-redirect', '( quoted_string )', 'no', 'OV', NULL, 'no', '9.11.2', NULL),
  ('options', 'padding', '( integer )', 'no', 'S', NULL, 'no', '9.16.0', NULL),
  ('options', 'pid-file', '( quoted_string | none )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'port', '( ip_port )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'preferred-glue', '( A | AAAA )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'prefetch', '( integer [integer] )', 'no', 'OV', NULL, 'no', '9.10.0', NULL),
  ('options', 'provide-ixfr', '( yes | no )', 'no', 'OSV', 'P', 'yes', NULL, NULL),
  ('options', 'qname-minimization', '( strict | relaxed | disabled | off )', 'no', 'OV', NULL, 'yes', '9.14.0', NULL),
  ('options', 'query-source', 'address ( ipv4_address | * ) [ port ( ip_port | * ) ]', 'no', 'OSVZ', 'PS', 'no', NULL, NULL),
  ('options', 'query-source-v6', 'address ( ipv6_address | * ) [ port ( ip_port | * ) ]', 'no', 'OSVZ', 'PS', 'no', NULL, NULL),
  ('options', 'querylog', '( yes | no )', 'no', 'O', NULL, 'yes', NULL, NULL),
  ('options', 'queryport-pool-ports', '( integer )', 'no', 'S', NULL, 'no', NULL, '9.18.0'),
  ('options', 'queryport-pool-updateinterval', '( integer )', 'no', 'S', NULL, 'no', NULL, '9.18.0'),
  ('options', 'random-device', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'recursing-file', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'recursion', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'recursive-clients', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'request-expire', '( yes | no )', 'no', 'OVSZ', 'S', 'yes', '9.11.0', NULL),
  ('options', 'request-ixfr', '( yes | no )', 'no', 'OSVZ', 'S', 'yes', NULL, NULL),
  ('options', 'request-nsid', '( yes | no )', 'no', 'OSV', NULL, 'yes', NULL, NULL),
  ('options', 'require-cookie', '( yes | no )', 'no', 'S', NULL, 'yes', '9.19.6', NULL),
  ('options', 'require-server-cookie', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.11.0', NULL),
  ('options', 'reserved-sockets', '( integer )', 'no', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'resolver-nonbackoff-tries', '( integer )', 'no', 'O', NULL, 'no', '9.12.1', '9.20.0'),
  ('options', 'resolver-query-timeout', '( integer )', 'no', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'resolver-retry-interval', '( integer )', 'no', 'O', NULL, 'no', '9.12.1', '9.20.0'),
  ('options', 'resolver-use-dns64', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.19.18', NULL),
  ('options', 'response-padding', '( address_match_element ) [ block-size integer ]', 'no', 'O', NULL, 'no', '9.12.0', NULL),
  ('options', 'response-policy', '( string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'responselog', '( yes | no )', 'no', 'O', NULL, 'yes', '9.20.3', NULL),
  ('options', 'reuseport', '( yes | no )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'root-delegation-only exclude', '( quoted_string )', 'yes', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'root-key-sentinel', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.11.4', NULL),
  ('options', 'search', '( quoted_string )', 'yes', 'R', NULL, 'no', NULL, NULL),
  ('options', 'secroots-file', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'send-cookie', '( yes | no )', 'no', 'OSV', NULL, 'yes', '9.11.0', NULL),
  ('options', 'serial-query-rate', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'serial-update-method', '( increment | unixtime | date )', 'no', 'OVZ', 'P', 'yes', '9.9.0', NULL),
  ('options', 'server-id', '( quoted_string | none | hostname )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'servfail-ttl', '( seconds )', 'no', 'OV', NULL, 'no', '9.11.0', NULL),
  ('options', 'session-keyalg', '( hmac-sha1 | hmac-sha224 | hmac-sha256 | hmac-sha384 | hmac-sha512 | hmac-md5 )', 'no', 'O', NULL, 'yes', NULL, NULL),
  ('options', 'session-keyfile', '( quoted_string | none )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'session-keyname', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'sig0key-checks-limit', '( integer )', 'no', 'OV', NULL, 'no', '9.20.7', NULL),
  ('options', 'sig0message-checks-limit', '( integer )', 'no', 'OV', NULL, 'no', '9.20.7', NULL),
  ('options', 'sig0checks-quota', '( integer )', 'no', 'O', NULL, 'no', '9.20.0', NULL),
  ('options', 'sig0checks-quota-exempt', '( address_match_element )', 'yes', 'O', NULL, 'no', '9.20.0', NULL),
  ('options', 'sig-signing-nodes', '( integer )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'sig-signing-signatures', '( integer )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'sig-signing-type', '( integer )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'sig-validity-interval', '( days )', 'no', 'OVZ', 'PS', 'no', NULL, NULL),
  ('options', 'sortlist', '( address_match_element )', 'yes', 'OV', NULL, 'no', NULL, NULL),
  ('options', 'stacksize', '( size_spec )', 'no', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'stale-answer-client-timeout', '( diabled | off | integer )', 'no', 'OV', NULL, 'no', '9.16.0', NULL),
  ('options', 'stale-answer-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.12.1', NULL),
  ('options', 'stale-answer-ttl', '( integer )', 'no', 'OV', NULL, 'no', '9.12.1', NULL),
  ('options', 'stale-cache-enable', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.16.0', NULL),
  ('options', 'stale-refresh-time', '( integer )', 'no', 'OV', NULL, 'no', '9.16.0', NULL),
  ('options', 'startup-notify-rate', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'statistics-file', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'synth-from-dnssec', '( yes | no )', 'no', 'OV', NULL, 'yes', '9.12.0', NULL),
  ('options', 'tcp-advertised-timeout', '( integer )', 'no', 'O', NULL, 'no', '9.12.0', NULL),
  ('options', 'tcp-clients', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'tcp-idle-timeout', '( integer )', 'no', 'O', NULL, 'no', '9.12.0', NULL),
  ('options', 'tcp-initial-timeout', '( integer )', 'no', 'O', NULL, 'no', '9.12.0', NULL),
  ('options', 'tcp-keepalive', '( integer )', 'no', 'S', NULL, 'no', '9.16.0', NULL),
  ('options', 'tcp-keepalive-timeout', '( integer )', 'no', 'O', NULL, 'no', '9.12.0', NULL),
  ('options', 'tcp-listen-queue', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'tcp-receive-buffer', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'tcp-reuse-timeout', '( integer )', 'no', 'O', NULL, 'no', '9.20.26', NULL),
  ('options', 'tcp-send-buffer', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'tcp-only', '( yes | no )', 'no', 'S', NULL, 'yes', '9.11.0', NULL),
  ('options', 'tkey-dhkey', '( quoted_string integer )', 'no', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'tkey-domain', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'tkey-gssapi-credential', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'tkey-gssapi-keytab', '( quoted_string )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'tls-port', '( integer )', 'no', 'O', NULL, 'no', '9.19.0', NULL),
  ('options', 'topology', '( address_match_element )', 'yes', 'O', NULL, 'no', NULL, '9.20.0'),
  ('options', 'transfer-format', '( many-answers | one-answer )', 'no', 'OSVZ', 'P', 'yes', NULL, NULL),
  ('options', 'transfer-message-size', '( integer )', 'no', 'O', NULL, 'no', '9.11.0', NULL),
  ('options', 'transfer-source', '( ipv4_address | * ) [ port ( ip_port | * ) ]', 'no', 'OSVZ', 'S', 'no', NULL, NULL),
  ('options', 'transfer-source-v6', '( ipv6_address | * ) [ port ( ip_port | * ) ]', 'no', 'OSVZ', 'S', 'no', NULL, NULL),
  ('options', 'transfers', '( integer )', 'no', 'S', NULL, 'no', NULL, NULL),
  ('options', 'transfers-in', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'transfers-out', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'transfers-per-ns', '( integer )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'trust-anchor-telemetry', '( integer )', 'no', 'OV', NULL, 'no', '9.11.0', NULL),
  ('options', 'try-tcp-refresh', '( yes | no )', 'no', 'OVZ', 'S', 'yes', NULL, NULL),
  ('options', 'udp-receive-buffer', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'udp-send-buffer', '( integer )', 'no', 'O', NULL, 'no', '9.18.0', NULL),
  ('options', 'update-check-ksk', '( yes | no )', 'no', 'OVZ', 'PS', 'yes', NULL, NULL),
  ('options', 'update-policy', '( local | { update-policy-rule } )', 'no', 'Z', 'P', 'no', NULL, NULL),
  ('options', 'update-quota', '( integer )', 'no', 'O', NULL, 'no', '9.19.9', NULL),
  ('options', 'use-alt-transfer-source', '( yes | no )', 'no', 'OVZ', 'PS', 'yes', NULL, '9.20.0'),
  ('options', 'use-queryport-pool', '( yes | no )', 'no', 'S', NULL, 'yes', NULL, '9.18.0'),
  ('options', 'use-v4-udp-ports', '( range ip_port ip_port )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'use-v6-udp-ports', '( range ip_port ip_port )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'v6-bias', '( integer )', 'no', 'OV', NULL, 'no', '9.10.0', NULL),
  ('options', 'validate-except', '( domain_select )', 'yes', 'OV', NULL, 'no', '9.13.3', NULL),
  ('options', 'view', '( quoted_string )', 'no', 'R', NULL, 'no', NULL, NULL),
  ('options', 'version', '( quoted_string | none )', 'no', 'O', NULL, 'no', NULL, NULL),
  ('options', 'zero-no-soa-ttl', '( yes | no )', 'no', 'OVZ', 'PS', 'yes', NULL, NULL),
  ('options', 'zero-no-soa-ttl-cache', '( yes | no )', 'no', 'OV', NULL, 'yes', NULL, NULL),
  ('options', 'zone-statistics', '( full | terse | none | yes | no )', 'no', 'OVZ', 'PSR', 'yes', NULL, NULL),
  ('http', 'endpoints', '( quoted_string )', 'yes', 'H', NULL, 'no', '9.18.0', NULL),
  ('http', 'listener-clients', '( integer )', 'no', 'H', NULL, 'no', '9.18.0', NULL),
  ('http', 'streams-per-connection', '( integer )', 'no', 'H', NULL, 'no', '9.18.0', NULL),
  ('tls', 'ca-file', '( quoted_string )', 'no', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'cert-file', '( quoted_string )', 'no', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'cipher-suites', '( string )', 'no', 'T', NULL, 'no', '9.19.0', NULL),
  ('tls', 'ciphers', '( quoted_string )', 'no', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'dhparam-file', '( quoted_string )', 'no', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'key-file', '( quoted_string )', 'no', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'prefer-server-ciphers', '( yes | no )', 'no', 'T', NULL, 'yes', '9.18.0', NULL),
  ('tls', 'protocols', '( quoted_string )', 'yes', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'remote-hostname', '( quoted_string )', 'no', 'T', NULL, 'no', '9.18.0', NULL),
  ('tls', 'session-tickets', '( yes | no )', 'no', 'T', NULL, 'yes', '9.18.0', NULL),
  ('dnssec-policy', 'cdnskey', '( yes | no )', 'no', 'D', NULL, 'yes', '9.19.16', NULL),
  ('dnssec-policy', 'cds-digest-types', '( string )', 'yes', 'D', NULL, 'no', '9.19.11', NULL),
  ('dnssec-policy', 'dnskey-ttl', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'inline-signing', '( yes | no )', 'no', 'D', NULL, 'yes', '9.19.16', NULL),
  ('dnssec-policy', 'max-zone-ttl', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'nsec3param', '( [ iterations <integer> ] [ optout <boolean> ] [ salt-length <integer> ] )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'parent-ds-ttl', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'parent-propagation-delay', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'publish-safety', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'purge-keys', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'retire-safety', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'signatures-jitter', '( duration )', 'no', 'D', NULL, 'no', '9.18.27', NULL),
  ('dnssec-policy', 'signatures-refresh', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'signatures-validity', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'signatures-validity-dnskey', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL),
  ('dnssec-policy', 'zone-propagation-delay', '( duration )', 'no', 'D', NULL, 'no', '9.16.0', NULL)
  ;
  INSERTSQL;
    
    $inserts[] = <<<INSERTSQL
  INSERT IGNORE INTO  `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}functions` (
  `def_function` ,
  `def_option_type`,
  `def_option` ,
  `def_type` ,
  `def_multiple_values` ,
  `def_clause_support`,
  `def_dropdown`,
  `def_minimum_version`
  )
  VALUES 
  ('options', 'ratelimit', 'all-per-second', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'errors-per-second', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'exempt-clients', '( address_match_element )', 'yes', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'ipv4-prefix-length', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'ipv6-prefix-length', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'log-only', '( yes | no )', 'no', 'OV', 'yes', '9.9.4'),
  ('options', 'ratelimit', 'max-table-size', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'min-table-size', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'nodata-per-second', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'nxdomains-per-second', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'qps-scale', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'referrals-per-second', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'slip', '( integer )', 'no', 'OV', 'no', '9.9.4'),
  ('options', 'ratelimit', 'window', '( integer )', 'no', 'OV', 'no', '9.9.4')
  ;
  INSERTSQL;

  $inserts[] = <<<INSERTSQL
  INSERT IGNORE INTO  `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}functions` (
  `def_function` ,
  `def_option_type`,
  `def_option` ,
  `def_type` ,
  `def_multiple_values` ,
  `def_clause_support`,
  `def_zone_support`,
  `def_dropdown`,
  `def_minimum_version`
  )
  VALUES 
  ('options', 'rpz', 'add-soa', '( yes | no )', 'no', 'OV', 'all', 'yes', '9.18.0'),
  ('options', 'rpz', 'max-policy-ttl', '( duration )', 'no', 'OV', 'all', 'no', '9.10.0'),
  ('options', 'rpz', 'min-update-interval', '( duration )', 'no', 'OV', 'all', 'no', '9.18.0'),
  ('options', 'rpz', 'recursive-only', '( yes | no )', 'no', 'OV', 'all', 'yes', '9.10.0'),
  ('options', 'rpz', 'nsip-enable', '( yes | no )', 'no', 'OV', 'all', 'yes', '9.18.0'),
  ('options', 'rpz', 'nsdname-enable', '( yes | no )', 'no', 'OV', 'all', 'yes', '9.18.0'),
  ('options', 'rpz', 'break-dnssec', '( yes | no )', 'no', 'OV', 'global', 'yes', '9.10.0'),
  ('options', 'rpz', 'min-ns-dots', '( integer )', 'no', 'OV', 'global', 'no', '9.10.0'),
  ('options', 'rpz', 'nsip-wait-recurse', '( yes | no )', 'no', 'OV', 'global', 'yes', '9.10.0'),
  ('options', 'rpz', 'nsdname-wait-recurse', '( yes | no )', 'no', 'OV', 'global', 'yes', '9.18.0'),
  ('options', 'rpz', 'qname-wait-recurse', '( yes | no )', 'no', 'OV', 'global', 'yes', '9.10.0'),
  ('options', 'rpz', 'dnsrps-enable', '( yes | no )', 'no', 'OV', 'global', 'yes', '9.18.0'),
  ('options', 'rpz', 'dnsrps-options', '( string )', 'no', 'OV', 'global', 'no', '9.18.0'),
  ('options', 'rpz', 'log', '( yes | no )', 'no', 'OV', 'domain', 'yes', '9.10.0'),
  ('options', 'rpz', 'ede', '( none | forged | blocked | censored | filtered | prohibited )', 'no', 'OV', 'domain', 'yes', '9.19.0'),
  ('options', 'rpz', 'policy', '( cname | disabled | drop | given | no-op | nodata | nxdomain | passthru | tcp-only )', 'no', 'OV', 'domain', 'yes', '9.10.0')
  ;
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT IGNORE INTO  `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}functions` (
  `def_function` ,
  `def_option` ,
  `def_type` ,
  `def_clause_support`,
  `def_zone_support`,
  `def_max_parameters`
  )
  VALUES 
  ('options', 'include', '( quoted_string )', 'OVZ', 'P', '-1')
  ;
  INSERTSQL;

    $inserts[] = <<<INSERTSQL
  INSERT IGNORE INTO  `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}functions` (
  `def_function` ,
  `def_option_type`,
  `def_option` ,
  `def_type` ,
  `def_multiple_values` ,
  `def_clause_support`,
  `def_dropdown`,
  `def_max_parameters`,
  `def_minimum_version`
  )
  VALUES 
  ('options', 'ratelimit', 'responses-per-second', '( integer )', 'no', 'OV', 'no', '5', NULL),
  ('options', 'global', 'check-names', '( primary | secondary | response ) ( warn | fail | ignore )', 'no', 'OV', 'yes', '-1', NULL),
  ('options', 'global', 'disable-algorithms', 'domain { algorithm; [ algorithm; ] }', 'no', 'OV', 'no', '-1', NULL),
  ('options', 'global', 'disable-ds-digests', 'domain { digest_type; [ digest_type; ] }', 'no', 'OV', 'no', '-1', '9.10.0'),
  ('options', 'global', 'disable-empty-zone', '( quoted_string )', 'no', 'OV', 'no', '-1', NULL),
  ('options', 'global', 'listen-on', '[ port ( ip_port | * ) ] { ( ipv4_address ) }', 'yes', 'OR', 'no', '-1', NULL),
  ('options', 'global', 'listen-on-v6', '[ port ( ip_port | * ) ] { ( ipv6_address ) }', 'yes', 'O', 'no', '-1', NULL),
  ('options', 'rrset', 'rrset-order', '( rrset_order_spec )', 'no', 'OV', 'no', '-1', NULL)
  ;
  INSERTSQL;

    
    /** fm_options inserts */
    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_options` (option_name, option_value, module_name) 
    SELECT 'version', '{$__FM_CONFIG[$module]['version']}', '$module' FROM DUAL
  WHERE NOT EXISTS
    (SELECT option_name FROM `$database`.`fm_options` WHERE option_name = 'version'
      AND module_name='$module');
  INSERTSQL;
    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_options` (option_name, option_value, module_name) 
    SELECT 'client_version', '{$__FM_CONFIG[$module]['client_version']}', '$module' FROM DUAL
  WHERE NOT EXISTS
    (SELECT option_name FROM `$database`.`fm_options` WHERE option_name = 'client_version'
      AND module_name='$module');
  INSERTSQL;
    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_options` (option_name, option_value, module_name) 
    SELECT 'clones_use_dnames', '{$__FM_CONFIG[$module]['default']['options']['clones_use_dnames']['default_value']}', '$module' FROM DUAL
  WHERE NOT EXISTS
    (SELECT option_name FROM `$database`.`fm_options` WHERE option_name = 'clones_use_dnames'
      AND module_name='$module');
  INSERTSQL;

    /** localhost domain and records */
    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}domains` (`domain_name`, `domain_mapping`) VALUES 
    ('localhost', 'forward'), 
    ('0.0.127.in-addr.arpa', 'reverse'),
    ('0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.ip6.arpa', 'reverse');
  INSERTSQL;
    $inserts[] = <<<INSERTSQL
  INSERT INTO `$database`.`fm_{$__FM_CONFIG[$module]['prefix']}records` (`domain_id`, `record_name`, `record_value`, `record_ttl`, `record_type`, `record_append`) VALUES 
    (1, '@', '127.0.0.1', '', 'A', 'yes'),
    (1, '@', '::1', '', 'AAAA', 'yes'),
    (1, '@', '@', '', 'NS', 'no'),
    (2, '1', 'localhost.', '', 'PTR', 'yes'),
    (2, '@', 'localhost.', '', 'NS', 'no'),
    (3, '1', 'localhost.', '', 'PTR', 'yes'),
    (3, '@', 'localhost.', '', 'NS', 'no');
  INSERTSQL;


    /** Create table schema */
    foreach ($table as $schema) {
      $result = $fmdb->query($schema);
      if ($fmdb->last_error) {
        return (function_exists('displayProgress')) ? displayProgress($module, $fmdb->result, $noisy, $fmdb->last_error) : $fmdb->result;
      }
    }

    /** Insert site values if not already present */
    foreach ($inserts as $query) {
      $fmdb->query($query);
      if ($fmdb->last_error) {
        return (function_exists('displayProgress')) ? displayProgress($module, $fmdb->result, $noisy, $fmdb->last_error) : $fmdb->result;
      }
    }

    if (function_exists('displayProgress')) {
      return displayProgress($module, $fmdb->result, $noisy);
    } else {
      return ($fmdb->result) ? 'Success' : 'Failed';
    }
  }
}
