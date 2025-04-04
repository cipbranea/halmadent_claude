<?php
/**
 * Created by PhpStorm.
 * User: Ionut
 * Date: 07/04/18
 * Time: 18:13
 */

class RecordService_claim extends ModelActiveRecord
{
    const TABLE = 'service_claim';

    protected $pk = 'claimid';
         

    public $claimid;
    public $serviceid;
    public $mentenanta_det_id;
    public $data;
    public $articolid;
    public $angajatid;
    public $producator;
    public $furnizorid;
    public $clientid;
    public $data_in_service;
    public $cod_ext;
    public $denumire;
    public $serie;
    public $data_facturii;
    public $defect;
    public $garantie;
    public $timp_manopera;
    public $pret_manopera;
    public $cod_ext_replace1;
    public $cod_ext_replace2;
    public $cod_ext_replace3;
    public $status;
    public $intrare_det_id;
    public $attach;
    public $isActive;

    public static function finder($fields = '*', $className = __CLASS__){
        return parent::finder($fields, $className);
    }

    public static function strictFields($strict){
        return parent::strictFields($strict);
    }

    /**
     * get table name.
     */
    public function getTable(){
        return self::TABLE;
    }

    public function getPk(){
        return "claimid";
    }

}