<?php

/**
 * Auto Generated Record
 *		-	generated at: 2012-04-30 08:09:36
 */
class RecordModule extends ModelActiveRecord{

	const TABLE = 'module';
	
	protected $pk = 'ModuleID';
	
	public $ModuleID;
	public $Name;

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
//	we have ModuleID as Pk
	public function getPk(){
		return "ModuleID";
	}	
}