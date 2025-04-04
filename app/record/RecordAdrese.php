<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordAdrese extends ModelActiveRecord{

	const TABLE = 'adrese';
	
	protected $pk = 'adresaid';
	
	public $adresaid;
	public $clientid;
	public $isClient;
	public $sediu;
	public $urban;
	public $adresa1;
	public $adresa2;
	/**/
	public $strada;
	public $nr;
	public $bl;
	public $sc;
	public $ap;
	
	public $localitate;
	public $judet;
	public $codpost;
	public $telefon;
	public $gps;
	public $distanta;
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
		return "adresaid";
	}	
}