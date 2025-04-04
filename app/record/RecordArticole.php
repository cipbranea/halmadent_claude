<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordArticole extends ModelActiveRecord{

	const TABLE = 'articole';
	
	protected $pk = 'articolid';
	
	public $articolid;
	public $ext_articolid;
	public $parent_id;
	public $catID;
	public $producator;
	public $furnizorid;
	public $cod_cont;
	public $cod_ext;
	public $cod_int;	
	public $serie;
	public $denumire;
	public $um;
	public $cost;
	public $pret;
	public $pretEuro;
	public $garantie;
	public $image;
	public $serii;
	public $inv;
	public $inventariat;
	public $dif;
	public $stoc;	
	public $stoc1;
	public $rezervat;
	public $stoc_rec;
	public $stoc_rec_old;
	public $observatii;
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
		return "articolid";
	}	
}