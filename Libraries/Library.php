<?php
namespace ParsFramework\Libraries;









if(!class_exists('Library')){
class Library{






function __construct(){
}







public function isRtl(){

return function_exists('\is_rtl') ? \is_rtl() : false;

}








public function __($text,$domain='default'){

return function_exists('\__') ? \__($text,$domain) : $text ;

}



public function _e($text,$domain='default'){

return function_exists('\_e') ? \_e($text,$domain) : $text;

}









}}
