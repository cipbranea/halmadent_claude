<?php

/**
 * Auto Generated Record
 *		-	generated at: 2012-04-30 08:09:36
 */
class RecordCompany extends ModelActiveRecord{

	const TABLE = 'company';
	
	protected $pk = 'CompanyID';
	
	public $CompanyID;
	public $Name;
	public $ClinicName;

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
//	we have CompanyID as Pk
	public function getPk(){
		return "CompanyID";
	}	
}