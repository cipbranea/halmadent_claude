<?php 

//include_once 'config_local.php';
include_once 'functions.php';
include_once 'lib/Tools.php';
//require_once 'lib/Sw2aPage.php';
//require_once 'app/page/PageBase.php';
//require_once 'app/page/PageModel.php';
//require_once 'app/page/PageAlerte.php';

//echo formatPhone1("0268-88408 253-ceva", "INT", "RO" )['mobile'];
//echo formatPhone("0721 750 807", "E164", "RO")['number'];

//print_r(  formatPhone("-", "INT", "RO" )['mobile'] );

//echo $validNumber;

$c = new Cron();
//$c->SMS_sold();
$c->run();


	

	
class Cron{
	
	
	private $db;
	
	
	private $tasks = array();
	
	
	function __construct(){}
	
	
	public function run(){
	    
	    $date = date('Y-m-d');//'2018-11-21';		
	    $dayofweek = date('N', strtotime($date)); //1-monday, 7-sunday
	    
	    if ((int)$dayofweek < '5'){
	        //este zi a saptamanii
	        $date_ref = $date;
	        
	        $this->SMS_scadent($date_ref);
	        //$this->SMS_sold($date_ref);
	        
	        if (date('j', strtotime($date_ref)) == '1' || date('j', strtotime($date_ref)) == '11' || date('j', strtotime($date_ref)) == '21'){
	            $this->SMS_sold($date_ref);
	        }	        
	    }
	    
	    if ((int)$dayofweek == '5'){
	        //este vineri
	        $date_ref = date('Y-m-d', strtotime($date . ' +1 Weekday'));
	        
	        $this->SMS_scadent($date_ref);
	        
	        if (date('j', strtotime($date_ref)) == '1' || date('j', strtotime($date_ref)) == '11' || date('j', strtotime($date_ref)) == '21'){
	            $this->SMS_sold($date_ref);
	        }	        
	        
	    }
	    
	    $dayofweek = date('N');
	    //echo $dayofweek;
	}
	
	
	public function SMS_sold($date){
	    
	    $tools = new Tools();
	    //$date_start = date("d.m.Y", strtotime("- 10 day"));
	    $date_start = date($date, strtotime("- 10 day"));
	    
	    //echo $date_start;
	    //  cauta scadenta mai mare decat acum 10 zile
	    
	    $select1 = "select 'HALMADENT' as firma, r.cod, r.denumire, c.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($select1, false);
	    
	    $select2 = "select 'HD SERVICE' as firma, r.cod, r.denumire, c.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga2 = new Saga(SAGA_SERVICE);
	    $sp2 = $saga2->getSaga($select2, false);
	    
	    $select3 = "select 'HD REPAIR' as firma, r.cod, r.denumire, c.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga3 = new Saga(SAGA_REPAIR);
	    $sp3 = $saga3->getSaga($select3, false);
	    
	    $select4 = "select 'Halmadent Distribution' as firma, r.cod, r.denumire, c.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga4 = new Saga(SAGA_DISTRIB);
	    $sp4 = $saga4->getSaga($select4, false);
	    
	    $sp = array_merge( (array)$sp1, (array)$sp2, (array)$sp3, (array)$sp4 );
	    //print_r($sp);
	    
	    foreach($sp as $p){
	        $data = array (
	            'Firma' => $p->firma,
	            'cod' => $p->cod,
	            'denumire' => utf8_encode($p->denumire),
	            'Telefon' => $p->tel,
	            'Sold' => $p->sold,
	            'scadent' => date("d.m.Y", strtotime($p->scadent)),
	            'Template' => 'sms_sold'
	        );
	        if ($p->sold > 10) {
	            $send = $tools->sendSMS($data);
	            //echo utf8_encode($p->denumire);
	            echo "Pentru: " . $p->firma . ", Client: " . $p->denumire . ", Cod: " . $p->cod . ", Sold: " . $p->sold . ", Scadent: " . date("d.m.Y", strtotime($p->scadent)) . "<br";
	            print_r($send);
	            //echo '<br>';
	        }
	    }
	    //echo count($sp);
	    //$recordsTotal = count((array)$sp1);	    
	    
	}
	
	public function SMS_scadent($date){
	    /*
	     * conditii: 
	     * scadenta <> data 	      
	     * 
	     */
	    
	    $tools = new Tools();
	    //$date_start = date("d.m.Y", strtotime("+ 1 day"));
	    $date_start = date("d.m.Y", strtotime($date . '+ 1 day'));
	    
	    echo $date_start;
	    
	    $select1 = "select 'HALMADENT' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($select1, false);
	    
	    $select2 = "select 'HD SERVICE' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data";
	    $saga2 = new Saga(SAGA_SERVICE);
	    $sp2 = $saga2->getSaga($select2, false);
	    
	    $select3 = "select 'HD REPAIR' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data";
	    $saga3 = new Saga(SAGA_REPAIR);
	    $sp3 = $saga3->getSaga($select3, false);	    
	    
	    $select4 = "select 'Halmadent Distribution' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2019' AND r.scadent <> r.data";
	    $saga4 = new Saga(SAGA_DISTRIB);
	    $sp4 = $saga4->getSaga($select4, false);
	    
	    $sp = array_merge( (array)$sp1, (array)$sp2, (array)$sp3, (array)$sp4 );
	    //print_r($sp);
	    
	    foreach($sp as $p){
	        $data = array (
	            'Firma' => $p->firma,
	            'cod' => $p->cod,
	            'denumire' => utf8_encode($p->denumire),
	            'Telefon' => $p->tel,
	            'Valoare' => $p->valoare,
	            'Factura' => $p->nr_iesire,
	            'Scadent' => date("d.m.Y", strtotime($p->scadent)),
	            'Template' => 'sms_scadenta'
	        );
	        echo "Pentru: " . $p->firma . ", Client: " . $p->denumire . ", Cod: " . $p->cod . ", Valoare: " . $p->valoare . ", Factura: " . $p->nr_iesire . ", Scadent: " . date("d.m.Y", strtotime($p->scadent)) . "<br";
	        //echo utf8_encode($p->denumire);
	        $send = $tools->sendSMS($data);
	        //print_r($send);
	    }
	    //echo count($sp);
	    //$recordsTotal = count((array)$sp1);
	}
	

}