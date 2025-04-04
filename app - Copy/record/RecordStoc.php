<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordStoc extends ModelActiveRecord{

	const TABLE = 'stoc';
	
	protected $pk = 'stocid';
	
	public $stocid;
	public $articolid;
	public $depozit;
	public $stoc_initial;
	public $stoc_inventar;
	public $stoc_scriptic;
	public $diferente;
	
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
		return "stocid";
	}	
}