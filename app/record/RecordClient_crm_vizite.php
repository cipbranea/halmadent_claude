<?php

class RecordClient_crm_vizite extends ModelActiveRecord{

	const TABLE = 'client_crm_vizite';

	protected $pk = 'vizita_id';

	public $vizita_id;
	public $clientid;
	public $angajat_id;
	public $data_vizita;
	public $sectiuni_modificate;
	public $score_vizita;
	public $observatii;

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
		return 'vizita_id';
	}
}
