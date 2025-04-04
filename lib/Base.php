<?php  class Base {
 public $response = array("success"=>true);
 public $languageFiles = array();
 public $languageFilesAll = array("common");
 public $lang = '';
 public $route = '';
 public $tools = '';
 private $data = array();
 function __construct() {
 $this->languageFiles = array_merge($this->languageFiles, $this->languageFilesAll);
 
}
 public function render ($registry){
 if(!APP){
 die (" Security level warnning - Unable to open this request ! ");
 
}
 $this->setGlobalObjects($registry);
 $this->loadLangFiles();
 
}
 private function loadLangFiles(){
 if(isset($this->pname) || isset($this->aname)){
 $langItem = isset($this->pname) ? $this->pname : (isset($this->aname) ? $this->aname : "");
 if(strlen($langItem)>0){
 $lang = array();
 foreach ($this->languageFiles as $langFile){
 include_once( APP_PATH . "locale/" . SKIN_NAME . "/" . $this->lang->getSystemLang() ."/".$langFile.".lang.php");
 
}
 include_once( APP_PATH . "locale/" . SKIN_NAME . "/" . $this->lang->getSystemLang() ."/".$langItem.".lang.php");
 $this->lang->setDictioItems($lang);
 unset($lang);
 
}
 
}
 
}
 public function setGlobalObjects($reg){
 $this->lang = $reg->getObject("lang");
 $this->tools = $reg->getObject("tools");
 $this->registry = $reg;
 
}
 public function getPost($name){
 
 return isset($_POST[$name]) ? $_POST[$name] : NULL;
 
}
 public function _throwError($msg){
 $this->response["err"] = true;
 $this->response["msg"] = $msg;
 
 return json_encode($this->response);
 
}
 public function __set($name, $value) {
 $this->data[$name] = $value;
 
}
 public function __get($name) {
 if (array_key_exists($name, $this->data)) {
 
 return $this->data[$name];
 
}
 $trace = debug_backtrace();
 trigger_error( "Undefined property via __get(): " . $name . " in " . $trace[0]["file"] . " on line " . $trace[0]["line"], E_USER_NOTICE);
 
 return null;
 
}
 public function __isset($name) {
 
 return isset($this->data[$name]);
 
}
 public function __unset($name) {
 unset($this->data[$name]);
 
}
 
}
 ?>