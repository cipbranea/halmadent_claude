<?php

class RecordClient_crm_profil extends ModelActiveRecord{

	const TABLE = 'client_crm_profil';

	protected $pk = 'crm_id';

	public $crm_id;
	public $clientid;
	public $forma_juridica;
	public $decident_nume;
	public $decident_rol;
	public $decident_telefon;
	public $decident_email;
	public $stil_decizie;
	public $specializari;
	public $probleme_generale;
	public $probleme_echipament;
	public $firma_service;
	public $contract_mentenanta;
	public $satisfactie_service;
	public $viziune;
	public $locatii_noi;
	public $nr_locatii;
	public $angajeaza_medici;
	public $specialitati_cautate;
	public $branduri_importante;
	public $furnizor_unic;
	public $cel_mai_bun_unit;
	public $cel_mai_slab_unit;
	public $ce_enerveaza;
	public $ce_foloseste_zilnic;
	public $foto_link;
	public $lead_status;
	public $observatii_agent;
	public $score;
	public $angajat_id;
	public $data_creat;
	public $data_modificat;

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
		return 'crm_id';
	}
}
