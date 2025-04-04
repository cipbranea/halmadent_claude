<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordDocs extends ModelActiveRecord{

	const TABLE = 'docs';
	
	protected $pk = 'docs_id';
	
	public $docs_id;
	public $furnizorid;
	public $articolid;
	public $denumire;
	public $type;
	public $observatii;
	public $url;
	public $image_id;	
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
		return "docs_id";
	}	
}