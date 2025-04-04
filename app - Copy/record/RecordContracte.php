<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordContracte extends ModelActiveRecord{

	const TABLE = 'contracte';
	
	protected $pk = 'contractid';
	
	public $contractid;
	public $clientid;
	public $adresaid;
	public $nrcontract;
	public $tipcontract;
	public $tipsistem;
	public $igp;
	public $data_contract;
	public $end_contract;
	public $data_garantie;
	public $valoare;
	public $avans;
	public $obiect;
	public $nr_proiect;
	public $nr_aviz;
	public $proiectant;
	public $nr_licenta;
	public $observatii;
	public $nr_pv;
	public $data_pv;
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