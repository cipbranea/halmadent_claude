<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordArt_sn extends ModelActiveRecord{

	const TABLE = 'art_sn';
	
	protected $pk = 'art_sn_id';
	
	public $art_sn_id;
	public $inv_id;
	public $art_sn_articolid;
	public $art_sn_denumire;
	public $art_sn_parent_articolid;
	public $art_sn_serie;
	public $art_sn_cant;
	public $art_sn_depozit;
	public $art_sn_rez;
	public $art_sn_iesit;
	public $art_sn_explicatii;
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
		return "art_sn_id";
	}	
}