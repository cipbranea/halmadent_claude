<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordListe_pret extends ModelActiveRecord{

	const TABLE = 'liste_pret';
	
	protected $pk = 'listaid';
	
	public $listaid;
	public $cod_ext;
	public $cod_ext_old;
	public $denumire;
	public $pretEuro;
	public $furnizorid;
	public $observatii;
	public $image;
	public $actualizat;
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
//	we have achit_id as Pk
	public function getPk(){
		return "listaid";
	}	
}