<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordContract_detalii extends ModelActiveRecord{

	const TABLE = 'contract_detalii';
	
	protected $pk = 'c_detaliid';
	
	public $c_detaliid;
	public $contractid;
	public $operatiuneid;
	public $denumire;
	public $cant;	
	public $pret;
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
//	we have achit_id as Pk
	public function getPk(){
		return "c_detaliid";
	}	
}