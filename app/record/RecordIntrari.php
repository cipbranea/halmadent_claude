<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordIntrari extends ModelActiveRecord{

	const TABLE = 'intrari';
	
	protected $pk = 'intrareid';
	
	public $intrareid;
	public $id_intrare;
	public $data_intrare;
	public $data_receptie;
	public $gestiune;
	public $nir;
	public $factura;
	public $tip;
	public $furnizor;
	public $furnizorid;
	public $status;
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
		return "intrareid";
	}	
}