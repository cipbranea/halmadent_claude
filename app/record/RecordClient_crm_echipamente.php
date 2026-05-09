<?php

class RecordClient_crm_echipamente extends ModelActiveRecord{

	const TABLE = 'client_crm_echipamente';

	protected $pk = 'echipament_id';

	public $echipament_id;
	public $clientid;
	public $tip;
	public $brand;
	public $model;
	public $an;
	public $stare;
	public $multumit;
	public $furnizor;
	public $multumire_furnizor;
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
		return 'echipament_id';
	}
}
