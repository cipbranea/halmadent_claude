<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordOferte_det extends ModelActiveRecord{

	const TABLE = 'oferte_det';
	
	protected $pk = 'of_det_id';

	public $of_det_id;
	public $ofertaid;
	public $of_articolid;
	public $of_ext_articolid;
	public $of_parent;
	public $of_denumire;
	public $of_serie;
	public $of_cant;
	public $of_pret;
	public $of_pretEuro;
	public $of_garantie;
	public $of_comanda;
	public $of_observatii;
	public $of_observatii_client;
	public $of_reducere_procent;
	public $ordine;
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
		return "of_det_id";
	}	
}