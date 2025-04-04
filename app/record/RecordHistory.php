<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordHistory extends ModelActiveRecord{

	const TABLE = 'history';

	protected $pk = 'HistoryID';

	public $HistoryID;
	public $Entity;
	public $EntityID;
	public $Field;
	public $OldValue;
	public $NewValue;
	public $CreatedBy;
	public $DateCreated;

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


//	we have account_id as Pk
	public function getPk(){
		return "account_id";
	}


}