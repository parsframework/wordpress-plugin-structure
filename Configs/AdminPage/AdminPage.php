<?php
namespace ParsFramework\Configs\AdminPage;
use ParsFramework\Controllers as C;






if(!class_exists('AdminPage')){
final class AdminPage{






static function run(){

$controller=new C\Home\Home();$controller->run();

}






}}
