<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordCategory extends ModelActiveRecord{

	const TABLE = 'category';
	
	protected $pk = 'categoryID';
	
	public $categoryID;
	public $categoryName;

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
//	we have categoryID as Pk
	public function getPk(){
		return "categoryID";
	}	
}