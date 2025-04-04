<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordIesiri extends ModelActiveRecord{

	const TABLE = 'iesiri';
	
	protected $pk = 'iesireid';
	
	/*
	public $iesireid;
	public $data;
	public $tip;
	public $tip_id;
	public $articolid;
	public $cant;	
	public $isActive;
	*/
	
	public $iesireid;
	public $data;
	public $tip;
	public $tip_id;
	public $miscari_id;
	public $clientid;
	public $factura;
	public $data_factura;
	public $awb;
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
		return "iesireid";
	}	
}