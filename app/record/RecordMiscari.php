<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordMiscari extends ModelActiveRecord{

	const TABLE = 'miscari';
	
	protected $pk = 'miscari_id';
	
	public $miscari_id;
	public $data;	
	public $data_livrare;
	public $tip;
	public $tip_id;
	public $partener;
	public $factura;
	public $data_factura;
	public $awb;
	public $angajat_in;
	public $angajat_out;
	public $observatii;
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
		return "miscari_id";
	}	
}