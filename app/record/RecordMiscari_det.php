<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordMiscari_det extends ModelActiveRecord{

	const TABLE = 'miscari_det';
	
	protected $pk = 'miscari_det_id';
	
	public $miscari_det_id;
	public $miscari_id;
	public $det_id;
	public $articolid;
	public $ext_articolid;
	public $dez_id;
	public $art_sn_id;
	public $denumire;
	public $serie;
	public $serie_pv;
	public $comandat;
	public $comanda;
	public $iesit;
	public $intrat;
	public $intern;
	public $pret;
	public $pretEuro;
	public $garantial;
	public $claimid;
	public $depozit;
	public $angajatid;
	public $operatiune;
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
		return "miscari_det_id";
	}	
}