<?php
namespace ParsFramework\Controllers\Home;
use ParsFramework\Libraries as L;








if(!class_exists('Home')){
class Home extends \ParsFramework\Controllers\Controller{







function __construct(){
parent::__construct();
}









public function run(){

$this->model=new \ParsFramework\Models\Home\Home();

$this->view=new \ParsFramework\Views\Home\Home();

$this->controller=$_GET['controller'] ?? 'default'; 

$page=new I\Wp\AdminPage([
'pageSlug'=>'parsframeworkHome',
]);

$page->addPages([
[
'pageTitle'=>__('Pars Framework','parsframework'),
'menuTitle'=>__('Pars Framework','parsframework'),
'callback'=>[$this,$this->controller],
'iconUrl'=>'dashicons-editor-code',
'position'=>30,
],
]);

$page->run();

}










public function __call($methodName,$args){

if(method_exists($this->view,$methodName)){
$this->view->{$methodName}();
}

}






}}
