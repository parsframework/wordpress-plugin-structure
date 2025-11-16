<?php
if(session_status()===PHP_SESSION_NONE){session_start();}
use ParsFramework\Libraries as L;
/**
* Plugin Name: Pars Framework
* Description: Comprehensive tools for developers and users
* Plugin URI: https://parsframework.com
* Author: Pars Group
* Author URI: https://parsframework.com
* Text Domain: parsframework
* Domain Path: /Languages
* License: GPL-2.0+
* Version: 1.0.0
**/
if(!defined('ABSPATH')) exit;








if(!defined('parsframeworkPluginPath')){

spl_autoload_register(static function($nameSpace){
/* 13---echo strlen('ParsFramework'); */
if(strncmp($nameSpace,'ParsFramework\\',13)!==0) return;
$classPath=__DIR__.strtr(substr($nameSpace,13),'\\','/').'.php';
if(is_file($classPath)) require_once $classPath;
});

}









register_activation_hook(__FILE__,['ParsFramework\Configs\ActivePlugin\ActivePlugin','active']);
register_deactivation_hook(__FILE__,['ParsFramework\Configs\ActivePlugin\ActivePlugin','deactive']);
/*
register_uninstall_hook(__FILE__,['ParsFramework\Configs\ActivePlugin\ActivePlugin::class','uninstall']);
register_uninstall_hook(__FILE__,function(){if(class_exists(\ParsFramework\Configs\ActivePlugin\ActivePlugin)){\ParsFramework\Configs\ActivePlugin\ActivePlugin::uninstall();}});
*/







ParsFramework\Configs\LoadConfigs::run();





