<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordCategory_value extends ModelActiveRecord{

	const TABLE = 'category_value';
	
	protected $pk = 'catID';
	
	public $catID;
	public $categoryID;
	public $parent;
	public $catName;
	public $obs;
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
//	we have catID as Pk
	public function getPk(){
		return "catID";
	}	
}