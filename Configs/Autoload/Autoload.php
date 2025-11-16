<?php





spl_autoload_register(static function($nameSpace){
/* 13---echo strlen('ParsFramework'); */
if(strncmp($nameSpace,'ParsFramework\\',13)!==0) return;
$classPath=dirname(__FILE__,3).strtr(substr($nameSpace,13),'\\','/').'.php';
if(is_file($classPath)) require_once $classPath;
});



