<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordService_man extends ModelActiveRecord{

	const TABLE = 'service_man';
	
	protected $pk = 'service_man_id';
	
	public $service_man_id;
	public $man_serviceid;
	public $mentenanta_det_id;
	public $man_angajatid;
	public $man_data;
	public $man_timp;
	public $man_garantial;
	public $constatare;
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
		return "service_man_id";
	}	
}