<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordArt_det extends ModelActiveRecord{

	const TABLE = 'art_det';
	
	protected $pk = 'art_det_id';
	
	public $art_det_id;
	public $art_det_parent;
	public $art_det_child;
	public $art_det_pret;
	public $art_det_cant;
	public $art_det_pretEuro;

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
		return "art_det_id";
	}	
}