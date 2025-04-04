<?php


/**
 * page schedule. the main page
 */
class PageSchedule extends PageBase{
	
	
	public $pname = 'schedule';
	public $subpage;
	
	public $permName = 'PERM_PROGRAMARI';
	
	
	public function getCss(){
		return array(
		    'assets/bootstrap-select/css/bootstrap-select',
			'assets/fullcalendar/fullcalendar.min',
		    //'assets/fullcalendar1/fullcalendar.print.min',
		    'assets/fullcalendar/scheduler.min',
		    //'assets/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}
	
	
	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
		    //'assets/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min',
		    //'assets/bootstrap-datetimepicker/js/locales/bootstrap-datetimepicker.ro',
			'assets/moment.min',
			'assets/fullcalendar/fullcalendar.min',
		    'assets/fullcalendar/scheduler.min',
		    'assets/fullcalendar/gcal.min',
		    'assets/bootstrap-select/js/bootstrap-select',
			'assets/fullcalendar/locale/ro',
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
		
		parent::pageData();	
		$this->securityRedirect('login', true);
		$this->PageAccess();
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];	
		
		//$this->Google();
		
	}
	
	
	protected function Google1(){
	
		require_once APP_PATH . 'lib/google/autoload.php';
		$user = 'cipbranea@gmail.com';   
		$client_id = '245761796230-pkooep76jgudkbabpnml57oqgqvvvfs5.apps.googleusercontent.com'; //Client ID
		$service_account_name = '245761796230-pkooep76jgudkbabpnml57oqgqvvvfs5@developer.gserviceaccount.com'; //Email Address
		$key_file_location = APP_PATH . 'lib/google/API Project-79bef15654be.p12'; //key.p12
		
		//echo pageHeader("Service Account Access");
		if ($client_id == '245761796230-pkooep76jgudkbabpnml57oqgqvvvfs5.apps.googleusercontent.com'
		    || !strlen($service_account_name)
		    || !strlen($key_file_location)) {
		  //echo missingServiceAccountDetailsWarning();
		}
		
		$client = new Google_Client();
		$client->setApplicationName("Client_Library_Examples");
		$service = new Google_Service_Calendar($client);
		//$service = new Google_Service_Books($client);
		
		/************************************************
		  If we have an access token, we can carry on.
		  Otherwise, we'll get one with the help of an
		  assertion credential. In other examples the list
		  of scopes was managed by the Client, but here
		  we have to list them manually. We also supply
		  the service account
		 ************************************************/
		if (isset($_SESSION['service_token'])) {
		  $client->setAccessToken($_SESSION['service_token']);
		}
		$key = file_get_contents($key_file_location);
		$cred = new Google_Auth_AssertionCredentials(
		    $service_account_name,
		    array('https://www.googleapis.com/auth/calendar'),
		    $key
		);
		
		$cred->sub = $user;//This is saying our service account will be acting as the sub user
		
		$client->setAssertionCredentials($cred);
		if ($client->getAuth()->isAccessTokenExpired()) {
		  $client->getAuth()->refreshTokenWithAssertion($cred);
		}
		$_SESSION['service_token'] = $client->getAccessToken();
		
		
		$cal_service = new Google_Service_Calendar($client);
		
		
		$event = new Google_Service_Calendar_Event();
		$event->setSummary('Interview');
		$event->setLocation('Hell');
		$start = new Google_Service_Calendar_EventDateTime();
		$start->setDateTime('2014-09-04T10:00:00.000-07:00');
		$event->setStart($start);
                $end = new Google_Service_Calendar_EventDateTime();
                $end->setDateTime('2014-09-04T11:00:00.000-07:00');
                $event->setEnd($end);
                $attendee1 = new Google_Service_Calendar_EventAttendee();
                $attendee1->setEmail('cipbranea@gmail.com');
                // ...
                $attendees = array($attendee1,
                                   // ...
                                  );
                $event->attendees = $attendees;
                $createdEvent = $service->events->insert('primary', $event);

                echo $createdEvent->getId();
		
		/*
		//$datetime->format('Y-m-d\TH:i:s.000P');
		//$datetime = new DateTime();
		$aDateTimeObject = new DateTime(datetime->format('Y-m-d\TH:i:s.000P'));
		$event = new Google_Service_Calendar_Event();
		$event->setSummary("Event Title");
		$event->setLocation("123 Fake St. Dover, ME 41426");//Address City, State Zip
		$event->setDescription("You have a new event on your calendar!");
		$endTime = clone $aDateTimeObject;
		$endTime->add(new DateInterval('PT1H'));//1 hour calendar event
		 
		$start = new Google_Service_Calendar_EventDateTime();
		$start->setDateTime($aDateTimeObject->format('Y-m-d\TH:i:s.000P'));
		$event->setStart($start);
		         
		$end = new Google_Service_Calendar_EventDateTime();
		$end->setDateTime($endTime->format('Y-m-d\TH:i:s.000P'));
		$event->setEnd($end);
		         
		$createdEvent = $cal_service->events->insert($user, $event);
		*/
		
		/************************************************
		  We're just going to make the same call as in the
		  simple query as an example.
		 ************************************************/
		/*
		$optParams = array('filter' => 'free-ebooks');
		$results = $service->volumes->listVolumes('Henry David Thoreau', $optParams);
		echo "<h3>Results Of Call:</h3>";
		foreach ($results as $item) {
			echo $item['volumeInfo']['title'], "<br /> \n";
		}
		*/
		
		
	
	}
	
	
	
	protected function Google() {
		// foloseste service auth
		require_once APP_PATH . 'lib/google/autoload.php';
		//pass: notasecret
		$user = 'cipbranea@gmail.com';   
		$privateKeyLocation = APP_PATH . 'lib/google/f0acedcd63f9.p12';
		
		$gclient = new Google_Client();
		$gclient->setApplicationName("My Apps Name");
		$gclient->setClientId("245761796230-dnghorhas12n87gt3fuel8svqgn4bjd6.apps.googleusercontent.com");
	 
		if (isset($_SESSION[$user.'_service_token'])) {
		  $gclient->setAccessToken($_SESSION[$user.'_service_token']);
		}
		$key = file_get_contents($privateKeyLocation);
		$auth = new Google_Auth_AssertionCredentials(			
    		'245761796230-dnghorhas12n87gt3fuel8svqgn4bjd6@developer.gserviceaccount.com', 
			//$config->google_email_address, //this is my service account email **crazy_string_here**@developer.gserviceaccount.com
			array('https://www.googleapis.com/auth/calendar'),//Google calendar permissions
			$key //contents of my .p12 file i downloaded from console.developers.google.com
		);
		
		//$auth->sub = $user;//This is saying our service account will be acting as the sub user
		$gclient->setAssertionCredentials($auth);
		if ($gclient->getAuth()->isAccessTokenExpired()) {
		  $gclient->getAuth()->refreshTokenWithAssertion($auth);
		}
		$_SESSION[$user.'_service_token'] = $gclient->getAccessToken();
		
		$cal = new Google_Service_Calendar($gclient);

		$events = $cal->calendarList->listCalendarList();
		//$events = $cal->events->listEvents('calendarID', $optionalParams);
		
		echo "<pre>";
		print_r($events);
		echo"</pre>";
		
		while(true) {
		    foreach ($events->getItems() as $event) {
		    echo $event->getSummary();
		        print_r($event);
		  }
		  $pageToken = $events->getNextPageToken();
		  if ($pageToken) {
		    $optParams = array('pageToken' => $pageToken);
		   // $events = $service->calendarList->listCalendarList($optParams);
		    $events = $cal->events->listEvents('calendarID', $optParams);
		  } else {
		    break;
		  }
		}

	}
	
	
	/*
	 *
	 *
	 * noul calendar
	 *
	 *
	 */
	
	protected function LoadGridSolicitari(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true") ? " AND s.status < 1 " : "";
	    
	    DboSolicitari::strictFields(true);
	    //$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
	    $select = "SELECT COUNT(s.contractid) AS total
				FROM contract s WHERE s.isActive = 1 " . $finalizate;
	    
	    DboSolicitari::strictFields(true);
	    $fp = DboSolicitari::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT s.contractid, s.data_contract, c.nume AS client, 
    		a.adresa1 AS adresa, a.localitate AS localitate, s.observatii, s.adresaid, s.clientid
    		FROM contract s, adrese a, clienti c
    		WHERE a.adresaid = s.livrare_adresaid AND c.clientid = s.clientid AND s.isActive = 1" . $finalizate;
	    
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboContract::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $fp = DboContract::finder()->findAllBySql($sql);
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            $data_contract = (!strtotime($p->data_contract))? '' : date("d.m.Y", strtotime($p->data_contract));
	            
	            $data[] = array (
	                'contractid' => $p->contractid,
	                'data' => $data_contract,	                
	                'client' => $p->client,
	                'localitate' => $p->localitate,
	                'adresa' => $p->adresa,
	                'observatii' => cleanText($p->observatii),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii)
	                'adresaid' => $p->adresaid,
	                'clientid' => $p->clientid
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	protected function LoadGridService(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = ($this->getPost('finalizate') == "true") ? " AND s.status < 1 " : "";
	    
	    DboSolicitari::strictFields(true);
	    //$select = "SELECT COUNT(contractid) AS total FROM contracte WHERE  isActive = 1 ";
	    $select = "SELECT COUNT(s.solicitareid) AS total, s.status AS status
				FROM solicitari s WHERE s.isActive = 1 " . $finalizate;
	    
	    DboSolicitari::strictFields(true);
	    $fp = DboSolicitari::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT s.solicitareid AS lucrareid, s.solData,
		s.deranjament, s.urgenta AS urgenta, s.status AS status, c.nume AS client, s.solicitant, s.tel_solicitant, s.remediere,
		a.adresa1 AS adresa, a.localitate AS localitate, s.observatii, s.adresaid, s.clientid
		FROM solicitari s, adrese a, clienti c
		WHERE a.adresaid = s.adresaid AND c.clientid = s.clientid AND s.isActive = 1" . $finalizate;
	    
	    //echo $select;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboContracte::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $fp = DboContracte::finder()->findAllBySql($sql);
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            $solData = (!strtotime($p->solData))? '' : date("d.m.Y", strtotime($p->solData));
	            
	            $data[] = array (
	                'lucrareid' => $p->lucrareid,
	                'solData' => $solData,
	                'urgenta' => '<div class="rateit" data-rateit-value="'.$p->urgenta.'" data-rateit-ispreset="true" data-rateit-readonly="true" data-rateit-min="0" data-rateit-max="3" data-rateit-mode="font" style="font-size:20px"></div>',
	                'client' => $p->client,
	                'localitate' => $p->localitate,
	                'adresa' => $p->adresa,
	                'deranjament' => cleanText($p->deranjament),
	                'solicitant' => $p->solicitant,
	                'tel_solicitant' => $p->tel_solicitant,
	                'remediere' => cleanText($p->remediere),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->remediere),
	                'observatii' => cleanText($p->observatii),//str_replace(array('\r\n','\r','\n'), '<br/>', $p->observatii)
	                'adresaid' => $p->adresaid,
	                'clientid' => $p->clientid
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function loadCalendar(){
	    $activeday = $this->getPost("activeday");
	    $start = $this->getPost("start");
	    $end = $this->getPost("end");
	    $angajatid = $this->getPost("angajatid");
	    $days = $this->getPost("days");
	    
	    
	    $a = DboSetari::finder()->findByset_name("agenda_angajati");
	    if (count($a) > 0) {
	        $sched_angajatid = $a->set_option;
	    }
	    
	    
	    /*
	     * data de inceput si de sfarsit a saptamanii in care este ziua selectata
	     */
	    
	    /*
	    $str_sql = "SELECT DATE_FORMAT(subdate('". $activeday ."', INTERVAL weekday('". $activeday ."') DAY),'%Y-%m-%d 00:00:00') AS daystart, DATE_FORMAT(adddate('". $activeday ."', INTERVAL 7-weekday('". $activeday ."') DAY),'%Y-%m-%d 00:00:00') AS dayend";
	    DboAngajati::strictFields(true);
	    $dat = DboAngajati::finder()->findBySQL($str_sql);
	    
	    
	    // selectez userii pt randare in calendar si numarul de programari pentru luna selectata
	    DboAngajati::strictFields(true);
	    
	    if ($angajatid == 0)	{
	        $an = DboAngajati::finder(array('nume', 'angajatid'))->findAll("isActive=1 AND acces <> 3 ORDER BY nume ASC");
	        $sql = "SELECT DATE_FORMAT(eventStart,'%Y-%m-%d') AS event_day, count(eventID) AS event_no FROM events
					WHERE isActive= '1' AND DATE_FORMAT(eventStart,'%m') = DATE_FORMAT('" . $activeday . "','%m')
					GROUP BY DATE_FORMAT(eventStart,'%Y-%m-%d 00:00:00')";
	        $ev = DboEvents::finder()->findAllBySql($sql);
	    }
	    else {
	        $an = DboAngajati::finder(array('nume', 'angajatid'))->findAll("angajatid = ? AND isActive=1 AND acces <> 3 AND angajatid IN ('".$sched_angajatid."') ORDER BY nume ASC", $angajatid);
	        $sql = "SELECT DATE_FORMAT(eventStart,'%Y-%m-%d') AS event_day, count(eventID) AS event_no FROM events
					WHERE isActive= '1' AND eventUser = '" . $angajatid . "' AND DATE_FORMAT(eventStart,'%m') = DATE_FORMAT('" . $activeday . "','%m')
					GROUP BY DATE_FORMAT(eventStart,'%Y-%m-%d 00:00:00')";
	        $ev = DboEvents::finder()->findAllBySql($sql);
	    }
	    
	    
	    $data = array();
	    foreach ($an as $usr){
	        $data[] = $usr->nume;
	    }
	    
	    $response = array();
	    $response['users'] = $data;
	    $response['medici'] = $an;
	    
	    
	    $an = json_decode(json_encode($an), true);  //convertesc obiectul $an to array
	    */
	    
	    $an = $this->getRep('user', 'Users');
	    
	    /*
	     *  selectez programarile
	     */
	    $str_sql = "SELECT e.eventId AS id, DATE_FORMAT(e.eventStart,'%Y-%m-%dT%T') AS start, e.eventUser AS tehnicieni,
        			DATE_FORMAT(e.eventEnd,'%Y-%m-%dT%T') AS end, DATE_FORMAT(e.eventMade,'%d.%m.%Y %H:%i:%s') AS madeTime, ";
	    //$str_sql .= "IF(CONCAT(l.clientid, ' ', l.adresaid) IS NOT NULL, CONCAT(l.clientid, ' ', l.adresaid), e.eventLucrareid) AS title, ";
	    $str_sql .= "IF(c.nume IS NOT NULL, c.nume, e.eventLucrareid) AS title, ";
	    $str_sql .= "e.eventUser AS angajatid, e.eventUser AS resourceId, e.eventUser AS old_angajatid, e.eventType AS type, CONCAT(e.eventObs, ' ') AS obs, IFNULL(e.efectivStart, 0) AS prezentat,
        			IF(c.nume IS NOT NULL, c.nume,'') AS client, IF(ad.adresa1 IS NOT NULL, CONCAT_WS('', ad.adresa1, ', ' ,ad.adresa2, ', ', ad.localitate), '') AS description,
                    e.eventBy AS madeby, a.nume AS madebyName, l.lucrareid, ad.adresaid, c.clientid, ";
	    //verific daca e allday event
	    $str_sql .= "IF (timestampdiff(DAY, e.eventStart, e.eventEnd) > 1, true, false) AS allDay, ";
	    $str_sql .=	"(SELECT IFNULL(LENGTH(eventOld) - LENGTH(REPLACE(eventOld, ',', '')),0)) AS reprogramari
        			FROM events e
        				LEFT JOIN lucrari l ON e.eventLucrareid = l.lucrareid
        				LEFT JOIN angajati a ON e.eventBy = a.angajatid
        				LEFT JOIN adrese ad ON e.eventAdresaid = ad.adresaid
        				LEFT JOIN clienti c ON e.eventClientid = c.clientid
           			WHERE ";
	    //FROM events a, pacienti b, alerts c WHERE a.eventPatient = b.pacientid AND a.eventId = c.eventid
	    if ($angajatid > 0)	{
	        //$str_sql = $str_sql . "e.eventUser = '". $angajatid ."' AND ";
	        $str_sql = $str_sql . "e.eventUser LIKE '%". $angajatid ."%' AND ";
	    }
	    
	    if ($days == 1) {
	        $str_sql = $str_sql . "DATE_FORMAT(e.eventStart,'%Y-%m-%d 00:00:00') = '". $activeday ."' ";
	    }
	    else {
	        //$str_sql = $str_sql . "e.eventStart BETWEEN '". $dat->daystart ."' AND '". $dat->dayend ."' AND e.isActive = '1' AND e.eventStart IS NOT NULL ORDER BY start asc";
	        $str_sql = $str_sql . "e.eventStart BETWEEN '". $start ."' AND '". $end ."' ";
	    }
	    
	    //nu permit tehnicienilor sa vada programari mai vechi inceputul saptamanii (de astazi)
	    //if ($this->getRep('user','Acces') > 1) $str_sql = $str_sql . "AND e.eventStart > subdate(CURDATE(), INTERVAL weekday(CURDATE()) DAY) ";
	    
	    // nu permit tehnicienilor sa vada programrile lucrarilor finalizate
	    if ($this->getRep('user','Acces') > 1) $str_sql = $str_sql . "AND l.status = '0' ";
	    
	    $str_sql = $str_sql . "AND e.isActive = '1' AND e.eventStart IS NOT NULL ";
	    $str_sql = $str_sql . "ORDER BY eventStart asc";
	    
	    //echo $str_sql;
	    DboEvents::strictFields(true);
	    $prg = DboEvents::finder()->findAllBySQL($str_sql);
	    
	    $events = array();
	    
	    if ($prg) {
	        for($i=0; $i<count($prg); $i++){
	            $arr_angajati = explode(',', $prg[$i]->angajatid);
	            if($angajatid == 0) {
	                // arata toti angajatii
	                for ($j=0; $j<count($arr_angajati); $j++){
	                    $key = $this->array_search_inner($an, 'angajatid', $arr_angajati[$j]);
	                    $events[] = array_replace( (array)$prg[$i], array('angajatid' => $arr_angajati[$j]), array('old_angajatid' => $arr_angajati[$j]), array('resourceId' => $arr_angajati[$j]), array('userId' => $key) );
	                }
	            }
	            else {
	                // afiseaza doar un angajat
	                $key = $this->array_search_inner($an, 'angajatid', $arr_angajati[0]);
	                $events[] = array_replace( (array)$prg[$i], array('angajatid' => $arr_angajati[0]), array('old_angajatid' => $arr_angajati[0]), array('resourceId' => $arr_angajati[0]), array('userId' => $key) );
	            }
	        }
	    }
	    
	    //$this->response['options']= $response;//$this->response;
	    $this->response['events'] = $events;
	    //$this->response['calendar_events'] = $ev;
	    
	    
	    $json = json_encode($this->response);
	    //$json = preg_replace('/\r\n|\r|\n/', '\n', $json);
	    //$json = preg_replace( "/\"(\d+)\"/", '$1', $json );
	    return $json;
	    
	}
	
	
	protected function saveProgramare(){
	    
	    $eventid = $this->getPost('eventid');
	    $tehnicieni = ($this->getPost("tehnicieni")) ? implode(",",$this->getPost("tehnicieni")) : 0;
	    $lucrareid = ($this->getPost("lucrareid")) ? $this->getPost("lucrareid") : $this->getPost("title");
	    
	    
	    DboEvents::strictFields(false);
	    if($eventid) {
	        $this->operationPerm('Programari', 'U');
	        $a = DboEvents::finder()->findByeventid($eventid);
	    }
	    else {
	        $this->operationPerm('Programari', 'C');
	        $a = new DboEvents();
	    }
	    
	    /*
	     $this->valid->filled_out(array('solData', 'clientid', 'angajatIn', 'adresaid', 'numeclient', 'deranjament', 'solicitant'));
	     if(!$this->valid->isValid()){
	     $this->response['err'] = TRUE;
	     $this->response['msg'] = "Va rugam completati informatiile obligatorii.";
	     $this->response['errFields'] = array_unique($this->valid->getErrFields());
	     return json_encode($this->response);
	     }
	     */
	    $a->eventStart = datefmt($this->getPost('date_start') . " " . $this->getPost('start'), "Y-m-d H:i");//$this->getPost("start");
	    $a->eventEnd = datefmt($this->getPost('date_end') . " " . $this->getPost('end'), "Y-m-d H:i");//$this->getPost("end");
	    $a->eventLucrareid = $lucrareid;
	    $a->eventClientid = $this->getPost("clientid");
	    $a->eventAdresaid = $this->getPost("adresaid");
	    $a->eventUser = ($this->getPost("tehnicieni")) ? implode(",",$this->getPost("tehnicieni")) : 0;//$this->getPost("angajatid");
	    $a->eventType = intval($this->getPost("tip"));
	    $a->eventObs = trim($this->getPost("obs"));//mb_substr($this->getPost("obs"), 0, 50);
	    $a->eventBy = $this->getRep('user','UserID');
	    $a->eventMade = date("Y-m-d H:i:s");
	    $a->save();
	    
	    $sql = "UPDATE solicitari SET status = 1 WHERE solicitareid = '" . $lucrareid . "'";
	    $sv = DboSolicitari::finder()->findBySql($sql);
	    
	    $this->response['reprogramari'] = 0;
	    $this->response['id'] = $a->eventId;
	    $this->response['madebyName'] = $this->getRep('user','Name');
	    $this->response['madeTime'] = date("Y-m-d H:i:s");
	    return json_encode($this->response);
	}
	
	
	protected function updateProgramari(){
	    
	    $this->operationPerm('Programari', 'U');
	    
	    $old_id = $this->getPost("id");
	    $isActive = 1;
	    $eventOld = "";
	    $reprogramari_count = 0;
	    
	    if (!is_array($this->getPost("tehnicieni"))) {
	        $eventUser = $this->getPost("tehnicieni");
	    }
	    else {
	        $eventUser = implode(",",$this->getPost("tehnicieni"));
	    }
	    
	    //in events
	    DboEvents::strictFields(false);
	    $a = DboEvents::finder()->findByeventId($old_id);
	    $old_angajatid = $a->eventUser;
	    //$efectivStart = $a->efectivStart;
	    //$efectivEnd = $a->efectivEnd;
	    $clientid = $a->eventClientid;
	    $adresaid = $a->eventAdresaid;
	    $eventLucrareid = $a->eventLucrareid;
	    
	    if ($a->eventStart == datefmt($this->getPost('date') . " " . $this->getPost('start'), "Y-m-d H:i") && $a->eventUser == $this->getPost("angajatid")) {
	        //echo "aceeasi";
	        $reschedule = false;
	    }
	    else {
	        //echo "reprogramare";
	        $reschedule = true;
	        $eventOld = $a->eventOld . $old_id . ",";
	        $isActive = 1;
	        $a = new DboEvents();
	        $a->eventOld = $eventOld;
	    }
	    
	    // este pacient cu pacientid sau alt tip de programare
	    //$eventLucrareid = (is_numeric($this->getPost("lucrareid"))) ? $this->getPost("lucrareid") : $this->getPost("title");
	    
	    $a->eventLucrareid = $eventLucrareid;
	    $a->eventStart = datefmt($this->getPost('date') . " " . $this->getPost('start'), "Y-m-d H:i");//$this->getPost("start");
	    $a->eventEnd = datefmt($this->getPost('date') . " " . $this->getPost('end'), "Y-m-d H:i");//$this->getPost("end");
	    //$a->efectivStart = $efectivStart;
	    //$a->efectivEnd = $efectivEnd;
	    $a->eventUser = $eventUser;//$angajatid;
	    $a->eventObs = trim($this->getPost("obs"));//mb_substr($this->getPost("obs"), 0, 50);
	    $a->eventBy = $this->getRep('user','UserID');
	    $a->eventType = intval($this->getPost("type"));
	    $a->eventMade = date("Y-m-d H:i:s");
	    $a->eventClientid = $clientid;
	    $a->eventAdresaid = $adresaid;
	    $a->isActive = $isActive;
	    $a->save();
	    $new_id = $a->eventId;
	    
	    
	    // numar reprogramarile
	    $str_sql = "SELECT (LENGTH(eventOld) - LENGTH(REPLACE(eventOld, ',', ''))) AS reprogramari FROM events WHERE eventId = '". $new_id ."'";
	    DboAngajati::strictFields(true);
	    $dat = DboAngajati::finder()->findBySQL($str_sql);
	    $reprogramari_count = $dat->reprogramari;
	    
	    if ($reschedule) {
	        // o fac inactiva pe cea veche
	        $up = DboEvents::finder()->findBySql("UPDATE events SET isActive = '0' WHERE eventId = '". $old_id ."'");
	    }
	    //end in events
	    
	    $this->response['err'] = FALSE;
	    $this->response['id'] = $new_id;  // pentru atribuirea noului eventid al programarii
	    //$this->response['angajatid'] = $this->getPost("angajatid");//$a->eventUser;
	    $this->response['reprogramari'] = $reprogramari_count;
	    $this->response['madebyName'] = $this->getRep('user','Name');
	    $this->response['madeTime'] = $a->eventMade;
	    return json_encode($this->response);
	}
	
	
	
	
	protected function deleteProgramare(){
	    
	    //$this->operationPerm('Programari', 'D');
	    
	    $id = $this->getPost("eventid");
	    $angajatid = $this->getPost("tehnicieni");
	    
	    //DboEvents::strictFields(true);
	    $a = DboEvents::finder()->findByeventId($id);
	    $angajati = $a->eventUser;
	    $angajati_arr = explode(',',$angajati);
	    //$angajati_arr = array_diff($angajati_arr, array($del_angajatid));
	    
	    if ($angajatid == '0' || count($angajati_arr) == 1){
	        $a->isActive = "0";
	    }
	    else {
	        $a->eventUser = implode(",", $angajatid);//$angajati;
	    }
	    $a->save();
	    
	    return json_encode($this->response);
	}
	
		
	protected function getProgramariMonth(){
		$activeday = $this->getPost("activeday"); 
		$angajatid = $this->getPost("angajat");	
		
		if ($angajatid == 0) {
			$where = "";
		}
		else {
			$where = " eventUser = '" . $angajatid . "'";
		}

		$sql = "SELECT DATE_FORMAT(eventStart,'%Y-%m-%d') AS event_day, count(eventID) AS event_no FROM events 
					WHERE " . $where . " AND isActive= '1' AND DATE_FORMAT(eventStart,'%Y-%m') = DATE_FORMAT('" . $activeday . "','%Y-%m')
					GROUP BY DATE_FORMAT(eventStart,'%Y-%m-%d 00:00:00')";
		//echo $sql;
		DboEvents::strictFields(true);
		$ev = DboEvents::finder()->findAllBySql($sql);	
		$this->response['calendar_events'] = $ev;
		return json_encode($this->response);
	}
	
	
	
	
	
	
		
	
	
	/* TO DO reprogramari
	 * - reprogramarea pe alta saptamana : ceva gen cut-paste (eventual afisare la cea curenta in stanga pana la paste)
	 * - daca alerta nu a fost emisa, trebuie anulata (alt cod, ex:99)
	 * - atentie la datepacient-programari, campul isActive
	 */
	protected function updateProgramari1(){
		
		$this->operationPerm('Programari', 'U');
		
		$old_id = $this->getPost("id");
		$isActive = 1;
		$eventOld = "";  
		$reprogramari_count = 0; 
		
		if (!is_array($this->getPost("tehnicieni"))) {
			$eventUser = $this->getPost("tehnicieni");	
		}
		else {
			$eventUser = implode(",",$this->getPost("tehnicieni"));	
		}			
		
		//in events
			DboEvents::strictFields(false);
			$a = DboEvents::finder()->findByeventId($old_id);
			$old_angajatid = $a->eventUser;
			$efectivStart = $a->efectivStart;
			$efectivEnd = $a->efectivEnd;	
			$clientid = $a->eventClientid;
			$adresaid = $a->eventAdresaid;
			
			if ($a->eventStart == $this->JsDateToPhp( $this->getPost("start")) && $a->eventUser == $this->getPost("angajatid")) {
				//echo "aceeasi";	
				$reschedule = false;		
			}
			else {
				//echo "reprogramare"; 
				$reschedule = true;
				$eventOld = $a->eventOld . $old_id . ",";
				$isActive = 1;
				$a = new DboEvents();
				$a->eventOld = $eventOld;
			}
			
			// este pacient cu pacientid sau alt tip de programare
			$eventLucrareid = (is_numeric($this->getPost("lucrareid"))) ? $this->getPost("lucrareid") : $this->getPost("title");	

			// caut daca nu s-a schimbat unul din angajati
			$angajatid = $old_angajatid;
			if ( strpos( $this->getPost("old_angajatid"), ($this->getPost("angajatid")) ) === false) {
			   	// inlocuiesc angajatid vechi cu cel nou
			    $angajatid = str_replace($this->getPost("old_angajatid"), $this->getPost("angajatid"), $old_angajatid);
			}
			
			$a->eventLucrareid = $eventLucrareid;
			$a->eventStart = $this->JsDateToPhp( $this->getPost("start"));
			$a->eventEnd = $this->JsDateToPhp( $this->getPost("end"));
			$a->efectivStart = $efectivStart;
			$a->efectivEnd = $efectivEnd;
			$a->eventUser = $eventUser;//$angajatid;
			$a->eventObs = trim($this->getPost("obs"));//mb_substr($this->getPost("obs"), 0, 50);
			$a->eventBy = $this->getRep('user','UserID');
			$a->eventType = intval($this->getPost("type"));
			$a->eventMade = date("Y-m-d H:i:s");	
			$a->eventClientid = $clientid;
			$a->eventAdresaid = $adresaid;	
			$a->isActive = $isActive;
			$a->save();	
			$new_id = $a->eventId;
			
					
			// numar reprogramarile
			$str_sql = "SELECT (LENGTH(eventOld) - LENGTH(REPLACE(eventOld, ',', ''))) AS reprogramari FROM events WHERE eventId = '". $new_id ."'";
				DboAngajati::strictFields(true);
				$dat = DboAngajati::finder()->findBySQL($str_sql);
				$reprogramari_count = $dat->reprogramari;
				
			if ($reschedule) {
				// o fac inactiva pe cea veche
				$up = DboEvents::finder()->findBySql("UPDATE events SET isActive = '0' WHERE eventId = '". $old_id ."'");		
			}
		//end in events
		
		$this->response['err'] = FALSE;
		$this->response['eventId'] = $new_id;  // pentru atribuirea noului eventid al programarii
		$this->response['angajatid'] = $this->getPost("angajatid");//$a->eventUser;
		$this->response['reprogramari'] = $reprogramari_count;
		$this->response['madebyName'] = $this->getRep('user','Name');
		$this->response['madeTime'] = $a->eventMade;
        return json_encode($this->response); 
	}
	
	
	
	
	
	
	/**
	 * 
	 * RECALLURI
	 * 
	 */
	
	protected function loadGridRecall(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw

	    
	    $select = "SELECT * FROM ( ";
	    if ($this->getRep('user','Acces') < 2) {
	        $select .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS client, ct.end_contract AS recallStart, '' AS recallType, CONCAT('incetare contract ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid WHERE end_contract >= CURDATE() AND ct.isActive = 1";
	        $select .= " UNION ALL ";
	        $select .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS client, ct.data_garantie AS recallStart, '' AS recallType, CONCAT('incetare garantie ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid WHERE data_garantie >= CURDATE() AND ct.isActive = 1";
	        $select .= " UNION ALL ";
	    }
	    $select .= "SELECT recallId, recallUser, 0 AS clientid, recallTitle AS client, recallStart, recallType, recallObs FROM events_recall WHERE recallStart >= CURDATE() AND (FIND_IN_SET(" . $this->getRep('user','UserID') . ", recallUser) OR recallBy = '" . $this->getRep('user','UserID') . "') AND isActive = 1";
	    $select .= ") a ";


	    DboService::strictFields(true);
	    $fp = DboService::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        
	        $fp = DboService::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $fp = DboService::finder()->findAllBySql($sql);
	    $data = array();
	    
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){	            
	            $data[] = array (
	                'recallId' => $p->recallId,
	                'recallUser' => $p->recallUser,
	                'client' => $p->client,
	                'clientid' => $p->clientid,
	                'recallStart' => date('d.m.Y', strtotime($p->recallStart)),
	                'recallType' => $p->recallType,
	                'recallObs' => $p->recallObs,
	            );
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	    
	}
	protected function loadRecall(){
		
		$rows = null;	
		$count = 0;	
		//$date_start = ($this->getPost('date_start')) ? datefmt($this->getPost('date_start'),'Y-m-d') : '';
		//$date_end = ($this->getPost('date_end')) ? datefmt($this->getPost('date_end'),'Y-m-d') : '';
		
		$page = $this->getPost('page') ;
		$rp = $this->getPost('rp');
		$sortname = $this->getPost('sortname');
		$sortorder = $this->getPost('sortorder');
		
		$sort = ($sortname) ? "ORDER BY $sortname $sortorder" : "";
		if (!$page) $page = 1;
		if (!$rp) $rp = 10;
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$query = $this->getPost('query');
		$qtype = $this->getPost('qtype');
		$where = "";
		if ($query) $where = " WHERE $qtype LIKE '%$query%' ";
		//if ($query) $where = " AND $qtype LIKE '%$query%' ";
		
		$rows = array();
		

		DboEvents_recall::strictFields(true);
		//$sql  = "SELECT COUNT(*) AS cnt_f FROM events_recall WHERE isActive = 1 ";
		//if ($date_start != "" && $date_end != "")	$sql .=" AND recallStart BETWEEN '" . $date_start . "' AND '" . $date_end . "'";
		//$sql = "SELECT COUNT(*) AS cnt_f FROM contracte WHERE end_contract >= CURDATE() + 14";
		//$sql .= "";
		$sql = "SELECT * FROM ( ";
		if ($this->getRep('user','Acces') < 2) {
			$sql .= "SELECT end_contract AS recallStart FROM contracte WHERE end_contract >= CURDATE() AND isActive = 1";
			$sql .= " UNION ALL ";
			$sql .= "SELECT data_garantie AS recallStart FROM contracte WHERE data_garantie >= CURDATE() AND isActive = 1";
			$sql .= " UNION ALL ";
		}
		//$sql .= "SELECT recallStart FROM events_recall WHERE recallStart >= CURDATE() AND recallUser = '" . $this->getRep('user','UserID') . "' OR recallBy = '" . $this->getRep('user','UserID') . "' AND isActive = 1";
		$sql .= "SELECT recallStart FROM events_recall WHERE recallStart >= CURDATE() AND (FIND_IN_SET(" . $this->getRep('user','UserID') . ", recallUser) OR recallBy = '" . $this->getRep('user','UserID') . "') AND isActive = 1";
		//$sql .= " $limit";
		$sql .= ") a ";
		$sql .= " $sort $limit";

		$pTotal = DboEvents_recall::finder()->findAllBySql($sql);
		//echo $sql;
		$count = count($pTotal);
		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}
				
		DboEvents_recall::strictFields(true);
		//$sql  = "SELECT *, DATE_FORMAT(a.recallStart,'%d.%m.%Y') AS start, c.nume AS numeclient FROM events_recall a, clienti c WHERE a.recallTitle = c.clientid  AND a.isActive = 1 ";
		//if ($date_start != "" && $date_end != "") $sql .=" AND a.recallStart BETWEEN '" . $date_start . "' AND '" . $date_end . "'";
		//$sql .= " ORDER BY a.recallStart ASC";
		$sql = "SELECT * FROM ( ";
		if ($this->getRep('user','Acces') < 2) {
			$sql .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS client, ct.end_contract AS recallStart, '' AS recallType, CONCAT('incetare contract ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid WHERE end_contract >= CURDATE() AND ct.isActive = 1";
			$sql .= " UNION ALL ";
			$sql .= "SELECT 0 AS recallId, 0 AS recallUser, 0 AS clientid, c.nume AS client, ct.data_garantie AS recallStart, '' AS recallType, CONCAT('incetare garantie ', ct.nrcontract, ' / ', CAST(DATE_FORMAT(ct.data_contract, '%d.%m.%Y') AS CHAR(10)) ) AS recallObs FROM contracte ct LEFT JOIN clienti c ON ct.clientid = c.clientid WHERE data_garantie >= CURDATE() AND ct.isActive = 1";
			$sql .= " UNION ALL ";
		}
		//$sql .= "SELECT recallId, recallUser, 0 AS clientid, recallTitle AS client, recallStart, recallType, recallObs FROM events_recall WHERE recallStart >= CURDATE() AND recallUser = '" . $this->getRep('user','UserID') . "' OR recallBy = '" . $this->getRep('user','UserID') . "' AND isActive = 1";
		$sql .= "SELECT recallId, recallUser, 0 AS clientid, recallTitle AS client, recallStart, recallType, recallObs FROM events_recall WHERE recallStart >= CURDATE() AND (FIND_IN_SET(" . $this->getRep('user','UserID') . ", recallUser) OR recallBy = '" . $this->getRep('user','UserID') . "') AND isActive = 1";
		$sql .= ") a ";
		$sql .= " $sort $limit";
		//echo $sql;
		$p = DboEvents_recall::finder()->findAllBySql($sql);
		
		if (count($p) > 0) {
		
			for($i=0; $i<count($p); $i++){		
				
				$rows[] = array (
						'id' => $p[$i]->recallId,
						'cell' => array(
								'recallId' => $p[$i]->recallId,
								'recallUser' => $p[$i]->recallUser,
								'client' => $p[$i]->client,
								'clientid' => $p[$i]->clientid,
								'recallStart' => date('d.m.Y', strtotime($p[$i]->recallStart)),
								'recallType' => $p[$i]->recallType,
								'recallObs' => $p[$i]->recallObs,
								),
				);			
			}		
		}
		
		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}
		
	
	protected function editRecall(){
		
		if (!is_array($this->getPost("angajatid"))) {
			$eventUser = $this->getPost("angajatid");	
		}
		else {
			$eventUser = implode(",",$this->getPost("angajatid"));	
		}			
		
		$this->valid->filled_out(array('recallStart', 'eveniment', 'angajatid'));
		if(!$this->valid->isValid()){
			$this->response['err'] = TRUE;
			$this->response['msg'] = "Va rugam completati informatiile obligatorii.";
			$this->response['errFields'] = array_unique($this->valid->getErrFields());
			return json_encode($this->response);
		}
		
		DboEvents_recall::strictFields(false);
		if ($this->getPost("recallId")) {
			//$this->operationPerm('Programari', 'U');
			$a = DboEvents_recall::finder()->findByrecallId($this->getPost("recallId"));
		} else {
			//$this->operationPerm('Programari', 'C');
			$a = new DboEvents_recall();
		}		
		
		$a->recallStart = datefmt($this->getPost("recallStart"), "Y-m-d");
		$a->recallUser = $eventUser;//$this->getPost("angajatid");
		$a->recallTitle = $this->getPost("eveniment");
		$a->recallVal = 0;//$this->getPost("recall_value");
		$a->recallRefDate = date("Y-m-d H:i:s");//datefmt($this->getPost("recall_date"), "Y-m-d");
		$a->recallInterval = 0;//$this->getPost("recall_interval");
		$a->recallType = 0;//$this->getPost("recall_type");
		$a->recallObs = $this->getPost("recallObs");
		$a->recallBy = $this->getRep('user','UserID');
		$a->recallMade = date("Y-m-d H:i:s");
		$a->recallOld = '';
		$a->save();	
		$recallId = $a->recallId;
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "";
		$this->response['recallid'] = $recallId;
        return json_encode($this->response); 
	}
	
	
	
	
	protected function deleteRecall(){		
		//$this->operationPerm('Programari', 'D');
		DboEvents_recall::strictFields(false);
		if ($this->getPost("recallId")) {
			$a = DboEvents_recall::finder()->findByrecallId($this->getPost("recallId"));
			$a->isActive = 0;
			$a->save();
		}
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita.";
        return json_encode($this->response); 
	}
	
	
	public function PrintRecall(){		
		$param = serialize($_POST); 				
		$gb = new RepGlobal();
		$gb->PrintParams = $param;
		$gb->save();
		return json_encode($this->response);
	}
	
	
	
	
	protected function getRecall(){
		$recallId = $this->getPost("recallId");
				
		DboEvents_recall::strictFields(true);
		$sql = "SELECT a.*, DATE_FORMAT(a.recallStart,'%d.%m.%Y') AS start, DATE_FORMAT(a.recallRefDate,'%d.%m.%Y') AS refdate, CONCAT(p.nume, ' ', p.prenume) AS pacient FROM events_recall a, pacienti p  WHERE a.recallId = " . $recallId . " AND a.recallTitle = p.pacientid";
		$p = DboEvents_recall::finder()->findBySql($sql);		
		
		$this->response['err'] = FALSE;
		$this->response['rows'] = $p;
        return json_encode($this->response); 
	}
	
	
	public function array_search_inner ($array, $attr, $val, $strict = FALSE) {
	  // Error is input array is not an array
	  if (!is_array($array)) return FALSE;
	  // Loop the array
	  foreach ($array as $key => $inner) {
	    // Error if inner item is not an array (you may want to remove this line)
	    if (!is_array($inner)) return FALSE;
	    // Skip entries where search key is not present
	    if (!isset($inner[$attr])) continue;
	    if ($strict) {
	      // Strict typing
	      if ($inner[$attr] === $val) return $key;
	    } else {
	      // Loose typing
	      if ($inner[$attr] == $val) return $key;
	    }
	  }
	  // We didn't find it
	  return NULL;
	}
	
	
	
	
	
	
}

