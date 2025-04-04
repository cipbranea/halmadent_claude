<?php

/**
 * Auto Generated Record
 *		-	generated at: 2011-09-06 21:43:27
 */
class RecordMentenanta_det extends ModelActiveRecord{

	const TABLE = 'mentenanta_det';
	
	protected $pk = 'mentenanta_det_id';
	
	public $mentenanta_det_id;
	public $mentenanta_id;	
	public $livrare_adresaid;
	public $furnizorid;
	public $urgent;
	public $articolid;
	public $denumire;
	public $cant;
	public $serie;
	public $factura;
	public $data_factura;
	public $accesorii;
	public $garantie;
	public $alt_furnizor;
	public $defect;	
	public $constatare;
	public $rezolvare;	
	public $mod_rezolvare;	
	public $observatii;
	public $recomandari;	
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
//	we have lucrare_id as Pk
	public function getPk(){
		return "mentenanta_det_id";
	}	
}