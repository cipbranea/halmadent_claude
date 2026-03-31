<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordComenzi_det extends ModelActiveRecord{

	const TABLE = 'comenzi_det';
	
	protected $pk = 'comanda_det_id';

	public $comanda_det_id;
	public $comandaid;
	public $articolid;
	public $ext_articolid;
	public $parent;
	public $denumire;
	public $serie;
	public $serie_pv;
	public $cant;
	public $pret;
	public $pretEuro;
	public $garantie;
	public $comanda;
	public $observatii;
	public $observatii_client;
	public $art_sn_id;
	public $miscari_det_id;
	public $iesireid;
	public $pv;
	public $comision;
	public $data_comision;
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
		return "comanda_det_id";
	}	
}