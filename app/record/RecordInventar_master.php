<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordInventar_master extends ModelActiveRecord{

	const TABLE = 'inventar_master';
	
	protected $pk = 'inv_m_id';
	
	public $inv_m_id;
	public $inv_data;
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
//	we have recallId as Pk
	public function getPk(){
		return "inv_m_id";
	}	
}