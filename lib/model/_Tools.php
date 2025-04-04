<?php  class Tools{
 private $app;
 function __construct() {
 global $app;
 $this->app = $app;
 if(CLASS_DEBUG){
 echo "- class init <b>".__CLASS__."</b> <br />";
 
}
 
}
 public function sendEmail($HTML,$from,$to,$subject, $Name=""){
 if(IsLocal){
 
 return true;
 
}
 $mail_body = $HTML;
 $header = "From: ". $Name . " <" . $from . ">
";
 
 return mail($to, $subject, $mail_body, $header);
 
}
 public function makeSeoLink($str) {
 $str = str_replace("  ", " ", $str);
 $str = str_replace('"', '', $str);
 $str = str_replace("/", SEO_SEPARATOR, $str);
 $str = str_replace(" ", SEO_SEPARATOR, $str);
 $str = str_replace(" ", SEO_SEPARATOR, $str);
 $str = str_replace(" ", SEO_SEPARATOR, $str);
 $str = str_replace(",", '', $str);
 $str = str_replace(", ", SEO_SEPARATOR, $str);
 $str = str_replace("&nbsp;", SEO_SEPARATOR, $str);
 
 return strtolower($str).SEO_EXT;
 
}
 public function prt($obj){
 echo "<pre>";
 print_r ($obj);
 echo "</pre>";
 
}
 public function array_insert(&$array, $insert, $position = -1) {
 $position = ($position == -1) ? (count($array)) : $position ;
 if($position != (count($array))) {
 $ta = $array;
 for($i = $position;
 $i < (count($array));
 $i++) {
 if(!isset($array[$i])) {
 die(print_r($array, 1)."
Invalid array: All keys must be numerical and in sequence.");
 
}
 $tmp[$i+1] = $array[$i];
 unset($ta[$i]);
 
}
 $ta[$position] = $insert;
 $array = $ta + $tmp;
 
}
 else {
 $array[$position] = $insert;
 
}
 ksort($array);
 
 return true;
 
}
 public function openPage($name, $index = 0, $lang = NULL) {
 if(!$lang){
 $lang = $this->app->getObject("lang")->getSystemLang();
 
}
 $arr_data = '';
 $links = $this->app->getSetting("route");
 $gasit = FALSE;
 foreach ($links[$lang] as $key => $val){
 if($key == $name){
 if(is_array($val)){
 $gasit = TRUE;
 $arr_data = $val[$index];
 
}
else{
 $gasit = TRUE;
 $arr_data = $val;
 
}
 break;
 
}
 if($gasit){
 break;
 
}
 
}
 
 return $arr_data;
 
}
 public function generateRandomString(){
 $char = strtoupper(substr(str_shuffle("abcdefghjkmnpqrstuvwxyz"), 0, 4));
 $str = rand(1, 7) . rand(1, 7) . $char;
 
 return $str;
 
}
 function arrayShuffle($my_array = array()) {
 $copy = array();
 while (count($my_array)) {
 $element = array_rand($my_array);
 $copy[$element] = $my_array[$element];
 unset($my_array[$element]);
 
}
 
 return $copy;
 
}
 public function captchaReset(){
 $char = strtoupper(substr(str_shuffle("abcdefghjkmnpqrstuvwxyz"), 0, 4));
 $str = rand(1, 7) . rand(1, 7) . $char;
 $_SESSION["captcha_id"] = $str;
 
}
 public function cutString($str, $n, $delim="...") {
 $len = strlen($str);
 if ($len > $n) {
 preg_match("/(.{" . $n . "}.*?)\b/", $str, $matches);
 
 return rtrim($matches[1]) . $delim;
 
}
 else {
 
 return $str;
 
}
 
}
 
}
 ?>