<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordEvents_recall extends ModelActiveRecord{

	const TABLE = 'events_recall';
	
	protected $pk = 'recallId';
	
	public $recallId;
	public $recallUser;
	public $recallStart;
	public $recallRefDate;
	public $recallVal;
	public $recallInterval;
	public $recallTitle;
	public $recallType;
	public $recallObs;
	public $recallMade;
	public $recallBy;
	public $recallPrez;
	public $recallOld;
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
//	we have recallId as Pk
	public function getPk(){
		return "recallId";
	}	
}