<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordSetari extends ModelActiveRecord{

	const TABLE = 'setari';
	
	protected $pk = 'set_id';
	
	public $set_id;
	public $set_name;
	public $set_option;

	public static function finder( $fields = '*', $className = __CLASS__ ){
		return parent::finder($fields, $className);
	}

	
	public static function strictFields( $strict ){
		return parent::strictFields($strict);
	}
	
	
	/**
	 * get table name.
	 */
	public function getTable(){
		return self::TABLE;
	}
//	we have set_id as Pk
	public function getPk(){
		return "set_id";
	}	
}