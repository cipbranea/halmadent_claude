<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordAwb extends ModelActiveRecord{

	const TABLE = 'awb';
	
	protected $pk = 'awb_id';
	
	public $awb_id;
	public $data_awb;
	public $company;
	public $angajatid;
	public $clientid;
	public $adresaid;
	public $awb;
	public $tip;
	public $banca;
	public $iban;
	public $nr_plic;
	public $nr_colet;
	public $greutate;
	public $plata_expeditii;
	public $ramburs;
	public $plata_ramburs_la;
	public $valoare;
	public $pers_cont_exp;
	public $observatii;
	public $continut;
	public $destinatar;
	public $pers_cont_dest;
	public $telefon;
	public $fax;
	public $email;
	public $judet;
	public $localitate;
	public $strada;
	public $nr;
	public $bloc;
	public $scara;
	public $etaj;
	public $ap;
	public $zip;
	public $height;
	public $width;
	public $length;
	public $restituire;
	public $centru_cost;
	public $optiuni;
	public $packing;
	public $date_personale;	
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
		return "awb_id";
	}	
}