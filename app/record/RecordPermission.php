<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordPermission extends ModelActiveRecord{

	const TABLE = 'permission';

	protected $pk = 'PermissionID';

	public $PermissionID;
	public $PName;
	public $Description;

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
//	we have ModuleID as Pk
	public function getPk(){
		return "PermissionID";
	}
}