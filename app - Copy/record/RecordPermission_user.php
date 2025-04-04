<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordPermission_user extends ModelActiveRecord{

	const TABLE = 'permission_user';

	protected $pk = 'PuID';

	public $PuID;
	public $UserID;
	public $PermissionID;
	public $C;
	public $R;
	public $U;
	public $D;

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
//	we have MuID as Pk
	public function getPk(){
		return "PuID";
	}
}