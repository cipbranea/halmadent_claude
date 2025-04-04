<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordFisapacient extends ModelActiveRecord{

	const TABLE = 'fisapacient';
	
	protected $pk = 'fisapac_id';
	
	public $fisapac_id;
	public $pacientid;
	public $angajatid;
	public $cod_int;
	public $data_exec;
	public $catID;
	public $cod_tr;
	public $trat_id;
	public $den_tr;
	public $simbol;
	public $nr_serv;
	public $dinte;
	public $fete;
	public $cost_cas;
	public $cost_lab;
	public $pret;
	public $valuta;
	public $procent;
	public $decont;
	public $deplata;
	public $achitat;
	public $raportat;
	public $facturat;
	public $observatii;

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
//	we have fisapac_id as Pk
	public function getPk(){
		return "fisapac_id";
	}	
}