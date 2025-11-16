<?php
namespace ParsFramework\Views;
use ParsFramework\Includes as I;
use ParsFramework\Models as M;








if(!class_exists('View')){
class View{

protected $post=[];
protected $get=[];
protected $model;
protected $db;
protected $settingDb;









function __construct(){

foreach($_POST as $key=>$value){
$this->post[I\Validation\Validation::str($key)]=I\Validation\Validation::smart($value);
}

foreach($_GET as $key=>$value){
$this->get[I\Validation\Validation::str($key)]=I\Validation\Validation::smart($value);
}

$this->model=new M\Model();

$this->settingDb=new I\Db\ParsDb('parsframework_setting');

}








protected function url(array $params=[],$url=''){
return I\Os\Url::urlParam($params,$url);
}





}}

