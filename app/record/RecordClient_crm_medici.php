<?php

class RecordClient_crm_medici extends ModelActiveRecord{

	const TABLE = 'client_crm_medici';

	protected $pk = 'medic_id';

	public $medic_id;
	public $clientid;
	public $nume;
	public $specialitate;
	public $telefon;
	public $email;
	public $activ;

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
		return 'medic_id';
	}
}
