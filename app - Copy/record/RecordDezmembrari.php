<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordDezmembrari extends ModelActiveRecord{

	const TABLE = 'dezmembrari';
	
	protected $pk = 'dez_id';
	
	public $dez_id;
	public $articolid;
	public $denumire;
	public $serie;
	public $out_articolid;
	public $out_denumire;
	public $out_serie;
	public $cant;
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
		return "dez_id";
	}	
}