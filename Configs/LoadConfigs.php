<?php
namespace ParsFramework\Configs;
use ParsFramework\Libraries as L;








if(!class_exists('LoadConfigs')){
final class LoadConfigs{








static function run(){

$isPluginUrls=I\Os\Url::isPluginUrls();

Variable\Variable::run();

if($isPluginUrls){
Asset\StyleScript::run();
}

AdminPage\AdminPage::run();

Main\Main::run();

}







}}
