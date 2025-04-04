
<?php /*9d7d54544c09cc77c31c78741488e4b3*/?>
<?php  class Sw2aDao extends Base{
 public $table;
 function __construct(){
 $app = $GLOBALS["app"];
 $this->setGlobalObjects($app);
 echo "<b>Deprecated: </b> Class <b>".get_class($this)."</b> is deprecated!!!" ;
 
}
 public function find($table="", $criteria="", $fields="*"){
 $this->findAll($table, $criteria, $fields, true);
 
}
 public function findAll($table="", $criteria="", $fields="*", $single=false){
 $table = strlen($table)>0 ? $table : $this->table;
 if(strlen($table)<1){
 die("Table: $table, not found in findAll method");
 
}
;
 $str_sql = "SELECT ".$fields." FROM ".$table." ".$criteria;
 $this->db->executeQuery($str_sql);
 if($this->db->isError()) die($this->db->getError());
 if($single){
 
 return $this->db->getRows();
 
}
 $data = array();
 while(($ret = $this->db->getRows())==TRUE){
 $data[] = $ret;
 
}
 
 return $data;
 
}
 
}
 ?>