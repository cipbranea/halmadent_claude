<?php   
class ModelDbDriver extends ModelMySqlDriver {
	private $tName = '';
	private $pKeyName = '';
	private $pKeyValue = 0;
	//modificare driver
	public $link;
	 
	function __contruct(){
	 	
		$this->tName = $this->getTable();
	 	 
	}
	
	public function getTName(){
	 
	 	return $this->tName;
	 
	}
	
	public function setPKeyName($p){
	 	$this->pKeyName = $p;	 
	}
	
	 public function setPKeyValue($pv){
	 	$this->pKeyValue = $pv;	 
	}
 public function getPKeyName(){
 
 return $this->pKeyName;
 
}
 public function getPKeyValue(){
 
 return $this->pKeyValue;
 
}
 
}
