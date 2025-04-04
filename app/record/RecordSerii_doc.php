<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordSerii_doc extends ModelActiveRecord{

	const TABLE = 'serii_doc';
	
	protected $pk = 'serieid';
	
	public $serieid;
	public $tip;
	public $an;
	public $serie;
	public $start;
	public $end;
	public $current;
	public $isActive;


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
//	we have ant_id as Pk
	public function getPk(){
		return "serieid";
	}	
}