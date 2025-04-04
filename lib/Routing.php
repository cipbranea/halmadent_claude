<?php /*8bf1f4b5459ae400d53fd1e54c514760*/?>
<?php  class Routing {
 function __construct(){
 echo "<b>Deprecated: </b> Class <b>".get_class($this)."</b> is deprecated!!!" ;
 
}
 private $defaultPage = "PageHome";
 public $segments = array();
 private $app;
 public $currentPage = "PageHome";
 public $links = array();
 function __construct() {
 global $app;
 $this->app = $app;
 if(CLASS_DEBUG){
 echo "- class init <b>".__CLASS__."</b> <br />";
 
}
 
}
 public function buildSegments(){
 $url = str_replace(SEO_EXT,'',$_SERVER["REQUEST_URI"]);
 $_PX = explode("/", $url);
 foreach($_PX as $item){
 if($item && $item!=WEB_NAME){
 $this->segments[] = $item;
 
}
 
}
 
}
 public function setCurrentPage(){
 $segments = $this->segments;
 if(empty($segments)){
 $this->currentPage = $this->defaultPage;
 $this->app->getObject("lang")->setSystemLang(DEFAULT_LANG);
 
 return;
 
}
 $this->currentPage = $this->defaultPage;
 $segments = count($this->segments);
 $accept_pages = $this->app->getSetting("accept_pages");
 if(isset($this->segments[0])){
 if(function_exists("customRouting")){
 die("please use: customRouting");
 
}
 if(in_array($this->segments[0], $accept_pages)){
 $currentPage = "Page".ucfirst($this->segments[0]);
 $this->currentPage = $currentPage;
 $this->app->getObject("lang")->setSystemLang(DEFAULT_LANG);
 
 return;
 
}
 
}
 if($segments!=0){
 $s_lang = isset($this->segments[0]) ? ($this->segments[0]==WEB_NAME ? DEFAULT_LANG : $this->segments[0]) : DEFAULT_LANG;
 $all_langs = explode("_", ALL_LANGUAGES);
 if(!in_array($s_lang, $all_langs)){
 $this->app->getObject("lang")->setSystemLang(DEFAULT_LANG);
 
}
else{
 $this->app->getObject("lang")->setSystemLang($s_lang);
 
}
 $s_url = isset($this->segments[1]) ? $this->segments[1] : '';
 $s_url = str_replace(SEO_EXT, '', $s_url);
 $links = $this->app->getSetting("route");
 $final = "home";
 $lang = $this->app->getObject("lang")->getSystemLang();
 $links = $links[$lang];
 foreach ($links as $item => $link){
 $found = FALSE;
 if(!is_array($link)){
 if($s_url==$link){
 $final = $item;
 break;
 
}
 
}
else{
 foreach ($link as $link_index){
 if($s_url == $link_index){
 $found = true;
 break;
 
}
 
}
 
}
 if($found){
 $final = $item;
 break;
 
}
 
}
 $this->currentPage = "Page".ucfirst($final);
 
}
 
}
 function getFlagsLinks($lang){
 $seg = $this->segments;
 $final = '';
 $seg_c = count($seg);
 if($seg_c<1){
 $final = $this->links[$lang]["topline"]["home"][0]["url"];
 
}
else{
 for ($i=1;
 $i<$seg_c;
 $i++){
 $final .= WEB_PATH . $lang. "/" . $this->translateSegment($seg[$i], $lang, $i)."/";
 
}
 
}
 
 return $final;
 
}
 function translateSegment($seg){
 
 return $seg;
 
}
 public function getSegment($count){
 
 return isset($this->segments[$count]) ? $this->segments[$count] : NULL;
 
}
 public function getCurrentPage(){
 
 return $this->currentPage;
 
}
 
}
 ?>