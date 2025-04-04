<?php

/**
 * page home. the main page
 */
class PageAlerte extends PageBase implements PageModel{
	
	
	public $pname = 'alerte';
	
	
	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}
	
	
	public $accessMode = "";


	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname)
		);
	}
	
	
	function render ( $registry ){
		parent::render($registry);
		$this->pageData();
		parent::displayPage();
	}
	
	
	/**
	 * Data for this page !
	 **/
	public function pageData(){
	    $this->securityRedirect('login');
	    $this->PageAccess();
	    parent::pageData();	
	}
	
	
	public function SMS_sold(){
	    
	    $tools = new Tools();
	    $date_start = date("d.m.Y", strtotime("- 10 day"));
	    
	    echo $date_start;

	    $select1 = "select 'HALMADENT' as firma, r.cod, r.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD 
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($select1, false);
	    
	    $select2 = "select 'HD SERVICE' as firma, r.cod, r.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD 
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga2 = new Saga(SAGA_SERVICE);
	    $sp2 = $saga2->getSaga($select2, false);
	    
	    $select3 = "select 'HD REPAIR' as firma, r.cod, r.denumire, c.tel, sum(r.neachitat) AS sold, min(r.scadent) scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD 
                    WHERE r.neachitat > 0 AND r.scadent <= '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data GROUP BY r.cod, r.denumire, c.tel";
	    $saga3 = new Saga(SAGA_REPAIR);
	    $sp3 = $saga3->getSaga($select3, false);
	    
	    $sp = array_merge( (array)$sp1, (array)$sp2, (array)$sp3 );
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
    	        echo utf8_encode($p->denumire);
	        }
	    }
	    echo count($sp);
	    //$recordsTotal = count((array)$sp1);
	    
	    
	}
	
	
	
	public function SMS_scadent(){
	    
	    $tools = new Tools();
	    $date_start = date("d.m.Y", strtotime("+ 1 day"));
	    
	    echo $date_start;
	    
	    $select1 = "select 'HALMADENT' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data";
	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($select1, false);
	    
	    $select2 = "select 'HD SERVICE' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data";
	    $saga2 = new Saga(SAGA_SERVICE);
	    $sp2 = $saga2->getSaga($select2, false);
	    
	    $select3 = "select 'HD REPAIR' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data";
	    $saga3 = new Saga(SAGA_REPAIR);
	    $sp3 = $saga3->getSaga($select3, false);
	    
	    $select4 = "select 'Halmadent Distribution' as firma, r.cod, r.denumire, c.tel, r.nr_iesire, r.total as valoare, r.scadent FROM iesiri r LEFT JOIN clienti c ON r.COD = c.COD
                    WHERE r.neachitat > 0 AND r.scadent = '" . $date_start . "' AND r.scadent > '01.01.2016' AND r.scadent <> r.data";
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

            echo utf8_encode($p->denumire);
            $send = $tools->sendSMS($data);

	    }
	    echo count($sp);
	    //$recordsTotal = count((array)$sp1);	    
	}
	
	
	
	
}

