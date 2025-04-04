<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordArticole_saga extends ModelActiveRecord{

	const TABLE = 'articole_saga';
	
	protected $pk = 'saga_id';
	
	public $saga_id;
	public $cod;
	public $denumire;
	public $stoc;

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
		return "saga_id";
	}	
}