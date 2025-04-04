<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordAngajati extends ModelActiveRecord{

	const TABLE = 'angajati';
	
	protected $pk = 'angajatid';
	
	public $angajatid;
	public $nume;
	public $parola;
	public $grad;
	public $cnp;
	public $licenta;
	public $adresa;
	public $oras;
	public $judet;
	public $telefonacasa;
	public $telefonservici;
	public $email;
	public $datanasterii;
	public $poza;
	public $id;
	public $acces;
	public $meserie;
	public $comision;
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
//	we have angajatid as Pk
	public function getPk(){
		return "angajatid";
	}	
}