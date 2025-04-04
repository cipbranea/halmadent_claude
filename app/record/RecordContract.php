<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordContract extends ModelActiveRecord{

	const TABLE = 'contract';
	
	protected $pk = 'contractid';
	
	public $contractid;
	public $clientid;
	public $adresaid;
	public $livrare_adresaid;
	public $nrcontract;
	public $tipcontract;
	public $data_contract;
	public $end_contract;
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
		return "contractid";
	}	
}