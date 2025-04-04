<?php  
class Registry {
	
	private static $objects = array();
		
	public function getObjects(){	 
 		return self::$objects; 
	}
		
	private static $settings = array();
	private static $instance;
	private function __construct() {
 
	}
	
	public function storeCoreComponents($cmp){
		$cnt = count($cmp);
		for ($i=0; $i<$cnt; $i++){
			$class = $cmp[$i];
			$this->storeComponent($class, $class);
		} 
	}

	public function storeCoreObjects($obj) {
		foreach ($obj as $key=>$val){
			$this->storeObject( $val, $key );
 		}
	}
	
	public static function singleton() {
		if(CLASS_DEBUG){
			echo " - class init <b>".__CLASS__."</b> <br />";
		}
 		if( !isset( self::$instance ) ) {
 			$obj = __CLASS__;
 			self::$instance = new $obj; 
		} 
 		return self::$instance; 
	}
	
	public function __clone() {
		trigger_error( "Cloning the  is not permitted", E_USER_ERROR );
	}
	
	public function setObject( $object, $key ) {
		self::$objects[ $key ] = new $object( self::$instance );
	}
	
	public function storeObject( $object, $key ) {
		self::$objects[ $key ] = new $object( self::$instance );
	}
	
 public function storeComponent( $component, $key ) {
 $cmp = new $component( self::$instance );
 self::$objects[ $key ] = $cmp;
 
}
 public function storePage( $page, $key ){
 self::$objects[ $key ] = new $page( self::$instance );
 
}
 public function getObject( $key ){
 if( is_object ( self::$objects[ $key ] ) ){
 
 return self::$objects[ $key ];
 
}
 
 return NULL;
 
}
 public function storeSetting( $data, $key ) {
 self::$settings[ $key ] = $data;
 
}
 public function getSetting( $key ) {
 
 return self::$settings[ $key ];
 
}
 public function get( $key ){
 if(isset(self::$settings[ $key ])){
 
 return self::$settings[ $key ];
 
}
 if( isset(self::$objects[ $key ]) && is_object ( self::$objects[ $key ] ) ){
 
 return self::$objects[ $key ];
 
}
 
}
 
}
 ?>