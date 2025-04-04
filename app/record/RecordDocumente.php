<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordDocumente extends ModelActiveRecord{

	const TABLE = 'documente';
	
	protected $pk = 'docid';
	
	public $docid;
	public $tip;
	public $denumire;
	public $continut;
	public $editabil;
	public $format;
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
		return "docid";
	}	
}