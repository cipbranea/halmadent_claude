<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordIesiri_det extends ModelActiveRecord{

	const TABLE = 'iesiri_det';
	
	protected $pk = 'iesire_det_id';
	
	public $iesire_det_id;
	public $iesireid;
	public $miscari_det_id;
	public $articolid;
	public $tdenumire;
	public $cant;
	public $serie;
	public $depozit;
	public $art_sn_id;
	public $claimid;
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
		return "iesire_det_id";
	}	
}