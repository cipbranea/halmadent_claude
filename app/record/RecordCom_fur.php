<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordCom_fur extends ModelActiveRecord{

	const TABLE = 'com_fur';
	
	protected $pk = 'com_fur_id';
	
	public $com_fur_id;
	public $angajatid;
	public $tip;
	public $furnizorid;
	public $data_comanda;
	public $status;
	public $data_livrare;
	public $observatii;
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
		return "com_fur_id";
	}	
}