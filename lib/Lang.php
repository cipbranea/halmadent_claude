<?php  class Lang{
 private $items = array();
 private $links = array();
 private $lang = DEFAULT_LANG;
 private $defaultLang = DEFAULT_LANG;
 private $dbLangs = array();
 private $app;
 function __construct(){
 global $app;
 $this->app = $app;
 if(CLASS_DEBUG){
 echo "- class init <b>".__CLASS__."</b> <br />";
 
}
 
}
 function setDictioItems($items){
 $this->items = $items;
 
}
 function getDictioItems(){
 
 return $this->items;
 
}
 function getDictioItem($key){
 if(isset($this->items[$key])){
 
 return $this->items[$key];
 
}
else{
 
 return "[$key]";
 
}
 
}
 function setSystemLang($lang = NULL){
 $_SESSION["language"] = $lang ? $lang : $this->defaultLang;
 
}
 function getSystemLang(){
 
 return isset($_SESSION["language"]) ? $_SESSION["language"] : $this->getDefaultLang();
 
}
 function getDefaultLang(){
 
 return $this->defaultLang;
 
}
 
}
 ?>