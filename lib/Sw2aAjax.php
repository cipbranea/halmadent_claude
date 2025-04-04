
<?php /*b3b2a5828ca8645c57d73d634e87b2cf*/?>
<?php  class Sw2aAjax extends Base{
 function __construct(){
 echo "<b>Deprecated: </b> Class <b>".get_class($this)."</b> is deprecated!!!" ;
 
}
 public $registry;
 function __construct(){
 parent::__construct();
 
}
 public $response = array("success" => true);
 public function render ( $registry ){
 parent::render($registry);
 if($this->route->segments[1]!=$this->aname){
 die("Ajax name is not like first segment !");
 
 return;
 
}
 $method = isset($this->route->segments[2]) ? $this->route->segments[2] : null;
 if(!$method){
 echo $this->processForm();
 
}
else{
 echo $this->$method();
 
}
 
}
 
}
 ?>