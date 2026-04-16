<?php

class RecordContract_facturare extends ModelActiveRecord{

	const TABLE = 'contract_facturare';

	protected $pk = 'contract_facturare_id';

	public $contract_facturare_id;
	public $contractid;
	public $clientid;
	public $nrcontract;
	public $valoare_contract_eur;
	public $valoare_rata_eur;
	public $nr_rate_total;
	public $nr_rata_start;
	public $nr_rate_emise;
	public $nr_rate_ramase;
	public $status_contract;
	public $data_prima_factura;
	public $data_ultima_factura;
	public $cont_contabil;
	public $observatii;
	public $isActive;

	public static function finder( $fields = '*', $className = __CLASS__ ){
		return parent::finder($fields, $className);
	}

	public static function strictFields( $strict ){
		return parent::strictFields($strict);
	}

	public function getTable(){
		return self::TABLE;
	}

	public function getPk(){
		return "contract_facturare_id";
	}
}
