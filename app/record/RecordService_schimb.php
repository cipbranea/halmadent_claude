<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordService_schimb extends ModelActiveRecord{

	const TABLE = 'service_schimb';
	
	protected $pk = 'schimb_id';
	
	public $schimb_id;
	public $serviceid;
	public $mentenanta_det_id;
	public $articolid;
	public $serie;
	public $cant;
	public $data_out;
	public $angajatid_out;
	public $awb;
	public $data_in;
	public $angajatid_in;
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
		return "schimb_id";
	}	
}