<?php

/**
 * Auto Generated Record
 *		-	generated at: 2012-04-30 08:09:36
 */
class RecordWfLogins extends ModelActiveRecord{

	const TABLE = 'wflogins';
	
	protected $pk = 'id';
	
	public $ctime;
	public $fail;
	public $action;
	public $username;
	public $userID;
	public $IP;
	public $UA;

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
		return "id";
	}	
}