<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordEvents extends ModelActiveRecord{

	const TABLE = 'events';
	
	protected $pk = 'eventId';
	
	public $eventId;
	public $eventUser;
	public $eventStart;
	public $eventEnd;
	//public $eventTitle;
	//public $eventDescription;
	//public $eventColor;
	public $efectivStart;
	public $efectivEnd;
	public $eventLucrareid;
	public $eventClientid;
	public $eventAdresaid;
	public $eventType;
	public $eventObs;
	public $eventMade;
	public $eventBy;
	public $eventPrez;
	public $eventOld;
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
//	we have eventId as Pk
	public function getPk(){
		return "eventId";
	}	
}