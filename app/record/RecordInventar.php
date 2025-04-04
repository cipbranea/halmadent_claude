<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordInventar extends ModelActiveRecord{

	const TABLE = 'inventar';
	
	protected $pk = 'inv_id';
	
	public $inv_id;
	public $inv_m_id;
	public $articolid;
	public $denumire;
	public $depozit;
	public $cant;
	public $procesat;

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
//	we have chitid as Pk
	public function getPk(){
		return "inv_id";
	}	
}