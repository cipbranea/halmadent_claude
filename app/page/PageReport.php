<?php


/**
 * page patient. the main page
 */
class PageReport extends PageBase implements PageModel{
	
	
	public $pname = 'report';
	public $report ='';


	public function getCss(){
		return array(
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/main',	
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/fancybox',			
			'js/framework/jquery.ux/multiselect/jquery.multiselect',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}

	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-i18n',			
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/browser-support/jquery.browser-support',
			//'js/framework/jquery.ux/design/old-browsers',
			'js/framework/jquery.ux/design/jquery.accessibleList',
			'js/framework/jquery.ux/design/searchField',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',
			'js/framework/jquery.ux/design/list',
			'js/framework/jquery.ux/fancybox/jquery.fancybox-1.3.4',	
			'js/framework/jquery.ux/multiselect/jquery.multiselect.min',			
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			/*'js/framework/jquery.ux/multiselect/jquery.multiselect.min',*/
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
		parent::pageData();	
		$this->securityRedirect('login');
		$this->PageAccess();
		
		$r = $this->registry->get('segments');
		$param = $this->getRep('global','PrintParams');			
		
		if(isset($r[1]) && ($r[1] == 'print-options') ) {
			//$this->report = $r[2];
			include_once APP_PATH . 'web/view/default/report/options.phtml';
			exit();
		}
		
		if(isset($r[2]) && isset($param) && ($param != ''))	{
			//$this->id = $r[4];			
			$param = unserialize($this->getRep('global','PrintParams'));
			if(isset($param['type'])) $raport = $param['type'];			
			include_once APP_PATH . 'web/view/default/report/' . $r[3] . '.phtml';
			exit();
		}
	}
	
	
	public function PrintSetup(){	
		// sterg setarile anterioare
		$gb = new RepGlobal();
		$gb->PrintParams = ''; 
		$gb->save();

		$show_options = false;
		$options = $this->getPost('options');
		
		DboDocumente::strictFields(true);		
		$sql = "SELECT * FROM documente WHERE tip = '" . $options['type'] . "' AND isActive = 1";
		$p = DboDocumente::finder()->findAllBySql($sql);

		if(count($p) > 1 ){
			$show_options = true;
			//$options['print_options'][] = 'documents';
			array_unshift($options['print_options'], 'documents');
		}
							
		$gb = new RepGlobal();
		$gb->PrintParams = serialize($options); 
		$gb->save();

		// returneaza true daca trebuie sa apara la optiuni selectarea documentului
		$this->response['show_options'] = $show_options;
		return json_encode($this->response);
	}
	
	
	public function setPrintParam1(){
		$param = unserialize($this->getRep('global','PrintParams'));
		/*
		print_r($param);
		echo "<br/>";
		print_r($_POST);
		*/
		if ($_POST) {
			//print_r(unserialize($_POST['data']));
			//echo $this->getPost('print_docid');
			if (isset($param['type']) && $param['type'] != $_POST['report']) {	
				// este alt raport		
				$gb = new RepGlobal();
				$gb->PrintParams = ''; 
				$gb->save();
			}
			
			$param['data'] = ( isset($param['data']) ) ? array_merge($param['data'], $_POST) : $_POST;
			//$param = ( isset($param) ) ? array_merge($param, $_POST) : $_POST;
		}
		
		/*
		echo "<br><br>------";
		print_r($param);
		*/
		
				
		$gb = new RepGlobal();
		$gb->PrintParams = serialize($_POST);//serialize($param);
		$gb->save();

		return json_encode($this->response);
	}
	
	
	public function setPrintParam(){

		$param = unserialize($this->getRep('global','PrintParams'));
		if ($_POST) {
			$param['data'] = ( isset($param['data']) ) ? array_merge($param['data'], $_POST) : $_POST;
		}
		//print_r($param);
				
		$gb = new RepGlobal();
		$gb->PrintParams = serialize($param);
		$gb->save();

		return json_encode($this->response);
	}
		
	
	public function savePrint(){
	    
	    //print_r($this)
	    $param = unserialize($this->getRep('global','PrintParams'));
	    //print_r($param);
	    $doc_tip = $param['type'];
	    $comandaid = $param['data']['comandaid'];
	    $compania = $param['data']['compania'];
	    $docsave_id = $this->getPost('docsave_id');
	    $docsave_id = $this->getPost('docsave_id');	    
	    
	    $content = str_replace(array("\r", "\n"), '', $this->getPost('content'));
	    
	    //$sql = "SELECT * FROM documente_save WHERE doc_tip = " . $doc_tip . " AND ref_tip = 'comanda' AND ref_id = '" . $comandaid . "'";
	    
	    DboDocumente_save::strictFields(false);
	    if ($docsave_id > 0) {
	        DboDocumente_save::strictFields(false);
	        $ds = DboDocumente_save::finder()->findBydocsave_id( $docsave_id );
	    }
	    else {
	        $ds = new DboDocumente_save();
	        //$ds->comandaid = $misc->tip_id;
	    }
	    
	    
	    $ds->ref_id = $comandaid;
	    $ds->ref_tip = 'comanda';
	    $ds->company = ($compania) ? $compania : 'Halmadent';
	    $ds->doc_tip = $doc_tip;
	    $ds->content = htmlentities($content);
	    $ds->data = date('Y-m-d');
	    $ds->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['docsave_id'] = $ds->docsave_id;
	    return json_encode($this->response);	    
	}
	
	
	public function deletePrint(){
	    
	    $docsave_id = $this->getPost('docsave_id');	   
	    
	    $sql = "DELETE FROM documente_save WHERE docsave_id = '" . $docsave_id . "'";
    
	    DboDocumente_save::strictFields(false);
	    $ds = DboDocumente_save::finder()->findBySql( $sql );
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    return json_encode($this->response);
	}
	
	
	
	/*
	 * 
	 * RAPORT PROGRAMARI
	 */
	
	
	/* 
	 * print_r ( arr_search ( $data, "age>=30" ) );
	 * print_r ( arr_search ( $data, "name=='john'" ) );
     * print_r ( arr_search ( $data, "age>25 and name=='john'" ) ); 
	 */
	
	public function array_search ($expression, $returned,  $array ) {
	    $result = array();
	    $expression = preg_replace ( "/([^\s]+?)(=|<|>|!)/", "\$a['$1']$2", $expression );
	    foreach ( $array as $a ) {
	    	if ( eval ( "return $expression;" ) ) {
	    		$result[] = $a;
	    		foreach ($a as $key => $value) if ($key == $returned) $rezultat = $value;
	    		//return $result;
	    		return $rezultat;
	    	}
	    }	    
	} 
	
	
	public function RaportProgramari() {
		
		$param = unserialize($this->getRep('global','PrintParams'));
		$activeday = ($param['activeday']) ? datefmt($param['activeday'],'Y-m-d') : '';
		//$date_end = ($param['date_end']) ? datefmt($param['date_end'],'Y-m-d') : '';
		$period = $param['period'];
		$users = $param['users'];
		$angajatid = $param['angajatid'];
		
		
		$ab = DboSetari::finder()->findByset_name('event_legend');
		if ($ab) {
			$json = json_decode($ab->set_option, true);
		}

		
		/*					
		 * data de inceput si de sfarsit a saptamanii in care este ziua selectata 
		 */
		$str_sql = "SELECT DATE_FORMAT(subdate('". $activeday ."', INTERVAL weekday('". $activeday ."') DAY),'%Y-%m-%d 00:00:00') AS daystart, DATE_FORMAT(adddate('". $activeday ."', INTERVAL 7-weekday('". $activeday ."') DAY),'%Y-%m-%d 00:00:00') AS dayend";
		DboEvents::strictFields(true);
		$dat = DboEvents::finder()->findBySQL($str_sql);
		
		
		$str_sql = "SELECT a.eventId as id, DATE_FORMAT(a.eventStart,'%d.%m.%Y') AS day,         			
					DATE_FORMAT(a.eventStart,'%H:%i') AS start, DATE_FORMAT(a.eventEnd,'%H:%i') AS end, 
        			IF(CONCAT(b.nume, ' ', b.prenume) IS NOT NULL, CONCAT(b.nume, ' ', b.prenume), a.eventPatient) AS pacient, 
        			a.eventUser AS angajatid, a.eventType AS type, CONCAT(a.eventObs, ' ') AS obs, a.eventBy AS madeby, d.nume AS medic, b.pacientid  
        			FROM events a 
        				LEFT JOIN pacienti b ON a.eventPatient=b.pacientid 
        				LEFT JOIN angajati d ON a.eventUser=d.angajatid 
           			WHERE ";          			

		if ($users == "user")	{
			$str_sql = $str_sql . "a.eventUser = '". $angajatid ."' AND ";		
		}

		if ($period == "day") {
        	$str_sql = $str_sql . "DATE_FORMAT(a.eventStart,'%Y-%m-%d') = '". $activeday ."' AND a.isActive = '1' AND a.eventStart IS NOT NULL ";
		}
		else {
			$str_sql = $str_sql . "a.eventStart BETWEEN '". $dat->daystart ."' AND '". $dat->dayend ."' AND a.isActive = '1' AND a.eventStart IS NOT NULL ";
		}
		
		$str_sql = $str_sql . " ORDER BY angajatid, start asc";
		
        //echo $str_sql;
        $p = DboEvents::finder()->findAllBySQL($str_sql);
		//print_r($p);
		?>
			<table>
				<tr><td style="text-align:center;"><span class='f16 normal-height'>Lista programari</span></td></tr>
				<tr><td style="text-align:center;"><span class="f12 bold">Data: <?php echo $param['activeday']; ?><br><br></span></td></tr>				
			</table>
		<?php 
		
		if (count($p) > 0) {
			
			$medic = 0;
			
			for($i=0; $i<count($p); $i++){
				
				if ($p[$i]->angajatid != $medic) {
					echo "<p class='f11 bold'>Programari " . $p[$i]->medic . "</p>";
					echo "<table class='f11 with-border' cellspacing='0'>";
					echo "<thead class='bold'><tr>";
					echo "<td width='30' align='center'>Nr.</td>";
					echo "<td width='150' align='left'>Pacient</td>";
					echo "<td width='70' align='center'>Durata</td>";
					echo "<td width='100' align='center'>Pentru</td>";
					echo "<td width='250' align='center'>Observatii</td>";
					//echo "<td width='150' align='center'>Observatii</td>";
					//echo "<td width='100' align='center'>Status</td>";		
					echo "</tr></thead>";
					$j = 1;
				}

				$motiv  = $this->array_search("id=='" . $p[$i]->type . "'", 'denumire', $json);
				echo "<tr>";
				echo "<td align='right'>" . $j . "</td>";	
				echo "<td align='left'>" . $p[$i]->pacient . "</td>";
				echo "<td align='center'>" . $p[$i]->start . " - " . $p[$i]->end . "</td>";
				echo "<td>" . $motiv . "</td>";
				echo "<td align='left'>" . $p[$i]->obs . "</td>";
				//echo "<td align='left'>" . $p[$i]->recallObs . "</td>";
				//echo "<td align='right'></td>";
				echo "</tr>";					

				$medic = $p[$i]->angajatid;
				$j++;
				
				if ($i+1 == count($p)) echo "</table>";
				elseif ($medic != $p[$i+1]->angajatid) echo "</table><br/>";

			}					
		}
		else echo "<span class='f12 bold'>Nu exista programari pentru ziua sau medicul selectat.</span><br>";	
	}	
	
	/*
	 * 
	 * END RAPORT PROGRAMARI
	 */
	
	
	
	/************   HEADER & FOOTER     *************/
	
	public function PrintAntet($tip = null) {
		//tip poate fi "graphic" sau "text"
			
		$ab = DboSetari::finder()->findByset_name('company');
		$json = json_decode(stripslashes($ab->set_option), true);

		DboSetari::strictFields(true);
		$h = DboSetari::finder()->findByset_name('report_header');
		
		$header_type = ($tip) ? $tip : $h->set_option;
		if ($header_type == 'grafic') {
		?>		
			<?php if(file_exists(APP_PATH . UPLOAD_PATH . "/header.png")) {?>
				<table>
					<tr>
						<td align="center">					
							<img src="<?php echo WEB_PATH . UPLOAD_PATH . "/header.png";?>" width="100%">					
						</td>
					</tr>
				</table>
			<?php }?>
		<?php } else {?>
			<table class="f10">
			<!-- 
				<tr><td><?php echo $json['numefirma']; ?></td></tr>
				<tr><td><?php echo $json['adresa']; ?></td></tr>
				<tr><td><?php echo $json['localitate'] . ", " . $json['judet']; ?></td></tr>
				<tr><td><?php echo $json['telefon'] ?></td></tr>
				<tr><td>Licenta: <?php echo $json['licenta'] ?></td></tr>
			 -->
			 	<tr><td>
			 		<strong><?php echo $json['numefirma']; ?></strong><br/>
			 		<?php echo $json['adresa']; ?></br/>
			 		<?php echo $json['localitate'] . ", " . $json['judet']; ?><br/>
			 		Telefon: <?php echo $json['telefon'] ?>
			 	</td></tr>
			</table>
		<?php 	
		}	
	}
	
	
	
	public function PrintAntetFiscal() {
		
		DboFirme::strictFields(true);
		$p = DboFirme::finder()->findByself(true);		
		?>		
			<span class='bold'>Furnizor: </span><?php echo $p->numefirma ;?><br/>
			<span class='bold'>CIF: </span><?php echo $p->cf;?><br/>
			<span class='bold'>Reg. Com.: </span><?php echo $p->reg;?><br/>
			<span class='bold'>Adresa: </span><?php echo $p->adresa ;?><br/>
			<span class='bold'>Localitate: </span><?php echo $p->localitate; ?><br/>
			<span class='bold'>Banca: </span><?php echo $p->banca; ?><br/>
			<span class='bold'>Cont: </span><?php echo $p->cont; ?><br/>
		
		<?php 
	}
	
	
	
	public function PrintFooter() {		
		?>
			<table>
				<tr>
					<td width="33%" class="f10" align="left">Tiparit de: <?php echo $this->getRep('user','Name'); ?></td>
					<td width="33%" class="f10 bold" align="center">Generat de <?php echo APP_NAME; ?></td>
					<td width="33%" class="f10" align="right">Data tiparirii: <?php echo date("d.m.Y H:m"); ?></td>
				</tr>
			</table>
		<?php 		
	}

	public function PrintCasuta()	{
		return '<span style="font-size:3em;line-height:0;">&#9633;</span>';
	}
	
	public function PrintPatientData() {
		$str_sql = "SELECT pacienti.*, DATE_FORMAT(datan,'%d.%m.%Y') AS nascut, angajati.nume as numeangajat, (YEAR(CURDATE())-YEAR(datan)) - (RIGHT(CURDATE(),5)<RIGHT(datan,5)) AS age
			 FROM pacienti, angajati WHERE pacientid = '" . $this->id . "' AND angajati.angajatid = pacienti.angajatid";
		DboPacienti::strictFields(true);
		$p = DboPacienti::finder()->findBySQl($str_sql);
		
		?>
			<table>
				<tr>
					<td width="33%"><span class="f12 bold">Pacient: </span><span class="f12 bold"><?php echo $p->nume . " " . $p->prenume; ?></span></td>
					<td width="33%">
						<span class="f12 bold">Varsta: </span><span class="f12"><?php echo $p->age; ?>, </span>
						<span class="f12 bold">Sex: </span><span class="f12"><?php echo $p->sex; ?>, </span>
						<span class="f12 bold">Nr.fisa: </span><span class="f12"><?php echo $p->fisa; ?> </span>					
					</td>
					<td width="33%"><span class="f12 bold">CNP: </span><span class="f12"><?php echo $p->cnp;?></span></td>
				</tr>
				<tr>
					<td><span class="f12 bold">Medic: </span><span class="f12"><?php echo $p->numeangajat; ?> </span></td>
					<td>
						<span class="f12 bold">Adresa: </span><span class="f12"><?php echo $p->adresa . ", " . $p->localitate; ?></span>											
					</td>
					<td><span class="f12 bold">Telefon: </span><span class="f12"><?php echo $p->telacasa . ", " . $p->telservici; ?></span></td>
				</tr>
			</table>
		<?php 		
	}	
	
	

}