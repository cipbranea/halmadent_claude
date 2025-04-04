<?php

/**
 * Auto Generated Record
 *		-	generated at: 2012-04-30 08:09:36
 */
class RecordDb_config extends ModelActiveRecord{

	const TABLE = 'db_config';
	
	protected $pk = 'ConfigID';
	
	public $ConfigID;
	public $CompanyID;
	public $Host;
	public $User;
	public $Password;
	public $Dbname;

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
//	we have ConfigID as Pk
	public function getPk(){
		return "ConfigID";
	}	
}