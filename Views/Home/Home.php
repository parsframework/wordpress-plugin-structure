<?php
namespace ParsFramework\Views\Home;
use ParsFramework\Includes as I;
use ParsFramework\Models as M;









if(!class_exists('Home')){
class Home extends \ParsFramework\Views\View{

protected $defaults=[
];






function __construct(){
parent::__construct();

$this->model=new M\Home\Home();

$this->defaults=array_merge($this->model->defaults(),$this->defaults);

$this->db=new I\Db\ParsDb('parsframework_main');

}










public function default(){

$activeModules=$this->model->getActiveModules();

$modules=$this->model->getModules();


I\Ui\Tab::define([

_(Libs).' <i class="fa fa-file-signature"></i>',

_(Add).' <i class="fa fa-plus"></i>',

],$_GET['tab'] ?? null);










I\Ui\Tab::add();
$tab='modules';


//de($modules);


I\Ui\Ui::box(['title'=>__('Modules','parsframework'),'id'=>'modulesBox']);

echo '<div class="table-responsive"><table class="table table-bmoduleed table-sm table-striped table-hover">

<thead><tr>
<th>#</th>
<th>'.__('Neme','parsframework').'</th>
<th>'.__('Display','parsframework').'</th>

</tr></thead>
<tbody>';

$i=1;
foreach($modules as $moduleName=>$module){

echo '<tr>

<td>'.$i.'</td>

<td>'.$module['name'].'</td>

<td>
<a href="?page='.$_GET['page'].'&controller=displayModule&moduleName='.$moduleName.'&tab='.$tab.'">
'.__('Modules','parsframework').'
</a>
</td>

</tr>';

$i++;
}

echo '</tbody></table></div>';

I\Ui\Ui::boxEnd(['helpMsg'=>__('Guide: Modules Are Displayed in This Section','parsframework')]);













I\Ui\Tab::add();
$tab='addModule';

echo '<form action="?page='.$_GET['page'].'&controller=addModule&tab='.$tab.'" method="post" enctype="multipart/form-data">';


I\Ui\Ui::box(['title'=>__('Add Module','parsframework'),'id'=>'addModuleBox']);

I\Ui\Ui::wpMedia([
'name'=>'moduleUrl',
'label'=>__('Choose File','parsframework'),
'type'=>'btnBootstrap',
]);

I\Ui\Ui::boxEnd(['helpMsg'=>__('Guide: You Can Add a New Module in This Section','parsframework')]);



echo '<div><input class="btn btn-theme" value="'.__('Save','parsframework').'" type="submit"></div>
</form>';

I\Ui\Tab::close();

}














public function displayModule(){

$post=array_merge([
],$this->post);
$get=array_merge([
],$this->get);
$defaults=array_merge([
],$this->defaults);

if(empty($get['moduleName'])){
$_SESSION['alert'][]=[__('Required Fields Must Be Filled Out','parsframework'),'yellow'];
I\Os\Url::redirect('back');
}


$tab='modules';

$module=$this->model->getModule();


//de($module);


I\Ui\Ui::box(['title'=>__('Module','parsframework').' '.$get['moduleName'],]);

echo '<div class="table-responsive"><table class="table table-bmoduleed table-sm table-striped table-hover">

<thead><tr>
<th>#</th>
<th>'.__('Neme','parsframework').'</th>
<th>'.__('Status','parsframework').'</th>
<th>'.__('Manegment','parsframework').'</th>
</tr></thead>
<tbody>';

$i=1;
foreach($modules as $moduleName=>$module){

echo '<tr>

<td>'.$i.'</td>

<td>'.$module['name'].'</td>

<td><a href="?page='.$_GET['page'].'&controller=activeModule&moduleName='.$moduleName.'&tab='.$tab.'">
'.($module['active']==1 ? __('Active','parsframework') : __('Unactive','parsframework')).'
</a></td>

<td class="h5">

<a href="?page='.$_GET['page'].'&controller=delModule&moduleName='.$moduleName.'&tab='.$tab.'" class="px-1 fa fa-trash"></a>

</td>

</tr>';

$i++;

}

echo '</tbody></table></div>';

I\Ui\Ui::boxEnd(['helpMsg'=>__('Guide: Modules Are Displayed in This Section','parsframework')]);

}










public function addModule(){

$post=array_merge([
],$this->post);
$get=array_merge([
],$this->get);
$defaults=array_merge([
],$this->defaults);

if(empty($post['moduleUrl'])){
$_SESSION['alert'][]=[__('Required Fields Must Be Filled Out','parsframework'),'yellow'];
I\Os\Url::redirect('back');
}

$sourcePath=I\Os\Url::toPath($post['moduleUrl']);

$destinationPath=parsframeworkPluginPath.'/Modules';

$cb=I\Compress\Compress::unzip($sourcePath,$destinationPath);


if($cb){
$_SESSION['alert'][]=[__('Successfully Added','parsframework')];
}else{
$_SESSION['alert'][]=[__('Failed to Add','parsframework')];
}

I\Os\Url::redirect('?page='.$_GET['page'].'&tab='.$get['tab']);

}











public function delModule(){

$post=array_merge([
],$this->post);
$get=array_merge([
],$this->get);
$defaults=array_merge([
],$this->defaults);

if(empty($get['moduleName'])){
$_SESSION['alert'][]=[__('Required Fields Must Be Filled Out','parsframework'),'yellow'];
I\Os\Url::redirect('back');
}


if(!isset($get['confirm'])){


echo parsframeworkBackBtn;

I\Ui\Ui::box(['title'=>__('Delete Confirm','parsframework')]);

echo '<div class="text-center">
<p class="mb-3">'.__('Are You Sure You Want to Delete This Item?','parsframework').'</p>
<a href="'.$this->url(['confirm'=>1,]).'" class="btn btn-theme px-4">'.__('Yes','parsframework').'</a>
</div>';

I\Ui\Ui::boxEnd(['helpMsg'=>__('Guide: Confirm Final Action to Delete','parsframework')]);


}elseif($get['confirm']==1){


$delCb=I\Os\Manager::customDelete(parsframeworkPluginPath.'/Modules/'.$get['moduleName'].'.php');

$cb=$this->settingDb->delete([
'category'=>'module',
'type'=>$get['moduleName'],
]);


if($cb){
$_SESSION['alert'][]=[__('Successfully Deleted','parsframework')];
}else{
$_SESSION['alert'][]=[__('Failed to Delete','parsframework')];
}

I\Os\Url::redirect('?page='.$_GET['page'].'&tab='.$get['tab']);

}

}












public function activeModule(){

$post=array_merge([
],$this->post);
$get=array_merge([
],$this->get);
$defaults=array_merge([
],$this->defaults);

if(empty($get['moduleName'])){
$_SESSION['alert'][]=[__('Required Fields Must Be Filled Out','parsframework'),'yellow'];
I\Os\Url::redirect('back');
}


if(!isset($get['confirm'])){


echo parsframeworkBackBtn;

I\Ui\Ui::box(['title'=>__('Active/Deactive Confirm','parsframework')]);

echo '<div class="text-center">
<p class="mb-3">'.__('Are You Sure You Want to Change the Status?','parsframework').'</p>
<a href="'.$this->url(['confirm'=>1,]).'" class="btn btn-theme px-4">'.__('Yes','parsframework').'</a>
</div>';

I\Ui\Ui::boxEnd(['helpMsg'=>__('Guide: Confirm Final Action to Enable or Disable','parsframework')]);


}elseif($get['confirm']==1){


$cb=$this->settingDb->active([
'category'=>'module',
'type'=>$get['moduleName'],
]);


if($cb){
$_SESSION['alert'][]=[__('Status Successfully Updated','parsframework')];
}else{
$_SESSION['alert'][]=[__('Failed to Update Status','parsframework')];
}

I\Os\Url::redirect('?page='.$_GET['page'].'&tab='.$get['tab']);

}

}









}}
