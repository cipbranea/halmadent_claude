<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordContract_det extends ModelActiveRecord{

	const TABLE = 'contract_det';
	
	protected $pk = 'contract_det_id';
	
	public $contract_det_id;
	public $contractid;
	public $articolid;
	public $comanda_det_id;
	public $denumire;
	public $cant;	
	public $serie;
	public $data_service;
	public $data_revizie;
	public $data_garantie;
	public $frecventa;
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
		return "contract_det_id";
	}	
}