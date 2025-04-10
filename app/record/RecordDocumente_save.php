<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordDocumente_save extends ModelActiveRecord{

	const TABLE = 'documente_save';
	
	protected $pk = 'docsave_id';
	
	public $docsave_id;
	public $ref_id;
	public $company;
	public $ref_tip;
	public $doc_tip;
	public $content;
	public $data;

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
		return "docsave_id";
	}	
}