<?php
class RecordContacte extends ModelActiveRecord{
    
    const TABLE = 'contacte';
    
    protected $pk = 'contactid';
    
    public $contactid;
    public $angajatIn;
    public $angajatOut;
    public $data_contact;
    public $clientid;
    public $adresaid;
    public $initiat;
    public $modalitate;
    public $canal_marketing;
    public $canal_marketing_det;
    public $detalii;
    public $solutionare;
    public $data_solutionare;
    public $status;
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
        return "contactid";
    }
}