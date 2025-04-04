<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordSolicitari extends ModelActiveRecord{

	const TABLE = 'solicitari';
	
	protected $pk = 'solicitareid';
	
	public $solicitareid;
	public $angajatIn;
	public $angajatOut;
	public $clientid;
	public $adresaid;
	public $deranjament;
	public $solicitant;
	public $tel_solicitant;	
	public $urgenta;
	public $solData;
	public $status;
	public $observatii;
	public $constatare;
	public $remediere;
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
		return "solicitareid";
	}	
}