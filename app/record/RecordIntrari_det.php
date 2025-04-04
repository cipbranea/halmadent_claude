<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordIntrari_det extends ModelActiveRecord{

	const TABLE = 'intrari_det';
	
	protected $pk = 'intrare_det_id';
	
	public $intrare_det_id;
	public $intrareid;
	public $articolid;
	public $ext_articolid;
	public $denumire;
	public $cant;
	public $cant_nir;
	public $depozit;
	public $art_sn_id;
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
		return "intrare_det_id";
	}	
}