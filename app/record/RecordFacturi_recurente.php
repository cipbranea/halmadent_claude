<?php

class RecordFacturi_recurente extends ModelActiveRecord{

	const TABLE = 'facturi_recurente';

	protected $pk = 'factura_rec_id';

	public $factura_rec_id;
	public $contract_facturare_id;
	public $contractid;
	public $clientid;
	public $nr_rata;
	public $data_factura;
	public $valoare_eur;
	public $curs_eur_ron;
	public $valoare_ron;
	public $valoare_ron_ftva;
	public $valoare_tva;
	public $nrcontract;
	public $denumire_factura;
	public $cont_contabil;
	public $status_export;
	public $data_export;
	public $xml_filename;
	public $observatii;
	public $angajatid;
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
		return "factura_rec_id";
	}
}
