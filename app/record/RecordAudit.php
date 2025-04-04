<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordAudit extends ModelActiveRecord{

	const TABLE = 'audit';
	
	protected $pk = 'auditid';
	
	public $auditid;
	public $date;
	public $tabel;
	public $query;
	public $userid;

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
		return "auditid";
	}	
}