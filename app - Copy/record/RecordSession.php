<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordSession extends ModelActiveRecord{

	const TABLE = 'session';

	protected $pk = 'SessionID';

	public $SessionID;
	public $UserID;
	public $IP;
	public $DateCreated;
	public $Session;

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
//	we have achit_id as Pk
	public function getPk(){
		return "SessionID";
	}
}