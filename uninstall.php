<?php
if(!defined('ABSPATH') || !defined('WP_UNINSTALL_PLUGIN')){exit;}
global $wpdb;










require_once 'Configs/Autoload/Autoload.php';

\ParsFramework\Configs\ActivePlugin\ActivePlugin::uninstall();





