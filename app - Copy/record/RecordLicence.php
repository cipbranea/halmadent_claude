<?php

/**
 * Auto Generated Record
 *		-	generated at: 2012-04-30 08:09:36
 */
class RecordLicence extends ModelActiveRecord{

	const TABLE = 'licence';
	
	protected $pk = 'LicenceID';
	
	public $LicenceID;
	public $CompanyID;
	public $Key;
	public $CreatedAt;
	public $ExpireAt;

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
//	we have LicenceID as Pk
	public function getPk(){
		return "LicenceID";
	}	
}