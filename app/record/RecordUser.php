<?php

/**
 * Auto Generated Record
 *		-	generated at: 2012-04-30 08:09:36
 */
class RecordUser extends ModelActiveRecord{

	const TABLE = 'user';
	
	protected $pk = 'UserID';
	
	public $UserID;
	public $Email;
	public $Password;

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
//	we have UserID as Pk
	public function getPk(){
		return "UserID";
	}	
}