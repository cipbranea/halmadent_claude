<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordComenzi extends ModelActiveRecord{

	const TABLE = 'comenzi';
	
	protected $pk = 'comandaid';
	
	public $comandaid;
	public $tip;
	public $angajatid;
	public $clientid;
	public $adresaid;
	public $livrare_adresaid;
	public $tehn_v_id;
	public $tehn_v_tip;
	public $tehn_s_id;
	public $tehn_s_tip;
	public $data;
	public $valabil;
	public $finalizat;
	public $finalizat_angajatid;
	public $solicitare;
	public $valoare;
	public $plata;
	public $factura;
	public $data_factura;
	public $urgent;
	public $status;
	public $awb;
	public $validat;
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
		return "comandaid";
	}	
}