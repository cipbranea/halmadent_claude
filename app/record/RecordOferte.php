<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordOferte extends ModelActiveRecord{

	const TABLE = 'oferte';
	
	protected $pk = 'ofertaid';
	
	public $ofertaid;
	public $angajatid;
	public $clientid;
	public $adresaid;
	public $livrare_adresaid;
	public $tip;
	public $urgent;
	public $tehn_v_id;
	public $versiune;
	public $leadid;
	public $comandaid;
	public $data;
	public $valabil;
	public $solicitare;
	public $observatii_interne;
	public $valoare;
	public $reducere_procent;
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
		return "ofertaid";
	}	
}