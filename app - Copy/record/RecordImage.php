<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordImage extends ModelActiveRecord{

	const TABLE = 'image';
	
	protected $pk = 'image_id';
	
	public $image_id;
	public $type;
	public $clientid;
	public $lucrareid;
	public $image_date;
	public $image_name;
	public $image_type;
	public $image_tags;
	public $image_desc;
	public $image_path;
	public $image_thumb;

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
//	we have image_id as Pk
	public function getPk(){
		return "image_id";
	}	
}