<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordCurs extends ModelActiveRecord{

	const TABLE = 'curs';
	
	protected $pk = 'curs_id';
	
	public $curs_id;
	public $data_curs;
	public $euro;
	public $dolar;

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
//	we have curs_id as Pk
	public function getPk(){
		return "curs_id";
	}	
}