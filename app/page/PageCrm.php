<?php

class PageCrm extends PageBase implements PageModel{

	public $pname = 'crm';

	public $permName = 'PERM_CRM';


	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}


	public function getJs(){
		return array(
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/frm/editClient',
			'js/page/frm/editAdresa',
		);
	}


	function render( $registry ){
		parent::render($registry);
		$this->pageData();
		parent::displayPage();
	}


	public function pageData(){
		$this->securityRedirect('login');
		$this->PageAccess();
		parent::pageData();

		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
	}


	// =============================================
	// GRID LEADS
	// =============================================
	protected function loadGridLeads(){

		$allowedOrderColumns = array(
			'data_creat', 'nume', 'companie', 'email', 'telefon',
			'status_nume', 'angajat', 'prioritate', 'data_ultimul_contact',
		);

		$draw               = $this->getPost('draw');
		$orderByColumnIndex = intval($_POST['order'][0]['column']);
		$orderByRaw         = isset($_POST['columns'][$orderByColumnIndex]['data']) ? $_POST['columns'][$orderByColumnIndex]['data'] : 'data_creat';
		$orderBy            = in_array($orderByRaw, $allowedOrderColumns) ? $orderByRaw : 'data_creat';
		$orderType          = $_POST['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
		$start              = intval($this->getPost('start'));
		$length             = intval($this->getPost('length'));

		$statusFilter     = intval($this->getPost('filter_status'));
		$prioritateFilter = $this->getPost('filter_prioritate');
		$angajatFilter    = intval($this->getPost('filter_angajat'));

		$conditions = "l.isActive = 1";
		if( $statusFilter > 0 )  $conditions .= " AND l.status_id = " . $statusFilter;
		if( $prioritateFilter )  $conditions .= " AND l.prioritate = '" . addslashes($prioritateFilter) . "'";
		if( $angajatFilter > 0 ) $conditions .= " AND l.angajat_id = " . $angajatFilter;

		$joins = "FROM leads l
		          LEFT JOIN lead_status ls ON ls.status_id = l.status_id
		          LEFT JOIN angajati a ON a.angajatid = l.angajat_id";

		$searchValue = !empty($_POST['search']['value']) ? addslashes($_POST['search']['value']) : '';
		$searchWhere = '';
		if( $searchValue ){
			$searchWhere = " AND (l.nume LIKE '%{$searchValue}%'
			                  OR l.prenume LIKE '%{$searchValue}%'
			                  OR l.companie LIKE '%{$searchValue}%'
			                  OR l.email LIKE '%{$searchValue}%'
			                  OR l.telefon LIKE '%{$searchValue}%')";
		}

		DboLeads::strictFields(true);

		$sqlCount = "SELECT COUNT(*) AS total {$joins} WHERE {$conditions}{$searchWhere}";
		$countRow = DboLeads::finder()->findBySql($sqlCount);
		$recordsTotal    = $searchValue ? $countRow->total : $countRow->total;
		$recordsFiltered = $countRow->total;

		if( !$searchValue ){
			$sqlTotal = "SELECT COUNT(*) AS total {$joins} WHERE {$conditions}";
			$totalRow = DboLeads::finder()->findBySql($sqlTotal);
			$recordsTotal = $totalRow->total;
		}

		$sql = "SELECT l.leadid, l.tip_client, l.nume, l.prenume, l.companie,
		               l.telefon, l.email, l.oras, l.judet,
		               l.prioritate, l.sursa, l.data_creat, l.data_ultimul_contact,
		               ls.nume AS status_nume, ls.culoare AS status_culoare,
		               a.nume AS angajat
		        {$joins}
		        WHERE {$conditions}{$searchWhere}
		        ORDER BY {$orderBy} {$orderType}
		        LIMIT {$start}, {$length}";

		$fp = DboLeads::finder()->findAllBySql($sql);

		$data = array();
		foreach( $fp as $p ){
			$data[] = array(
				'leadid'         => $p->leadid,
				'tip_client'     => $p->tip_client,
				'nume'           => cleanText($p->nume) . ($p->prenume ? ' ' . cleanText($p->prenume) : ''),
				'companie'       => cleanText($p->companie),
				'telefon'        => $p->telefon,
				'email'          => $p->email,
				'oras'           => $p->oras,
				'prioritate'     => $p->prioritate,
				'sursa'          => $p->sursa,
				'status_nume'    => $p->status_nume,
				'status_culoare' => $p->status_culoare,
				'angajat'        => cleanText($p->angajat),
				'data_creat'     => $p->data_creat ? date_format(date_create($p->data_creat), "d.m.Y") : '',
				'data_ultimul_contact' => $p->data_ultimul_contact ? date_format(date_create($p->data_ultimul_contact), "d.m.Y") : '',
			);
		}

		$this->response['err']             = false;
		$this->response['draw']            = intval($draw);
		$this->response['recordsTotal']    = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data']            = $data;
		return json_encode($this->response);
	}


	// =============================================
	// GET / SAVE / DELETE LEAD
	// =============================================
	protected function getLead(){
		$leadid = intval($this->getPost('leadid'));
		DboLeads::strictFields(true);
		$sql = "SELECT l.*, ls.nume AS status_nume, a.nume AS angajat_nume
		        FROM leads l
		        LEFT JOIN lead_status ls ON ls.status_id = l.status_id
		        LEFT JOIN angajati a ON a.angajatid = l.angajat_id
		        WHERE l.leadid = " . $leadid . " AND l.isActive = 1";
		$fp = DboLeads::finder()->findAllBySql($sql);
		if( count($fp) > 0 ){
			$this->response['rows'] = $fp[0];
			// Grupuri
			DboLead_grupuri_map::strictFields(true);
			$grupuri = DboLead_grupuri_map::finder()->findAllBySql(
				"SELECT m.catID, cv.catName FROM lead_grupuri_map m
				 JOIN category_value cv ON cv.catID = m.catID
				 WHERE m.leadid = " . $leadid
			);
			$this->response['grupuri'] = $grupuri;
		}
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function saveLead(){
		$angajatId = $this->getRep('user', 'UserID');
		$data = array(
			'leadid'       => intval($this->getPost('leadid')),
			'tip_client'   => $this->getPost('tip_client'),
			'nume'         => $this->getPost('nume'),
			'prenume'      => $this->getPost('prenume'),
			'functie'      => $this->getPost('functie'),
			'telefon'      => $this->getPost('telefon'),
			'telefon_prefix' => $this->getPost('telefon_prefix'),
			'email'        => $this->getPost('email'),
			'website'      => $this->getPost('website'),
			'companie'     => $this->getPost('companie'),
			'cui'          => $this->getPost('cui'),
			'regcom'       => $this->getPost('regcom'),
			'adresa'       => $this->getPost('adresa'),
			'oras'         => $this->getPost('oras'),
			'judet'        => $this->getPost('judet'),
			'tara'         => $this->getPost('tara') ?: 'Romania',
			'status_id'    => intval($this->getPost('status_id')),
			'prioritate'   => $this->getPost('prioritate'),
			'sursa'        => $this->getPost('sursa'),
			'angajat_id'   => intval($this->getPost('angajat_id')) ?: $angajatId,
			'public'       => intval($this->getPost('public')),
			'etichete'     => $this->getPost('etichete'),
			'observatii'   => $this->getPost('observatii'),
		);
		if( empty($data['leadid']) ) unset($data['leadid']);

		$lead = new DboLeads();
		$savedId = $lead->saveLead($data, $angajatId);

		// Salveaza grupuri
		$leadid = $savedId ?: $data['leadid'];
		$grupur = $this->getPost('grupuri'); // array de catID
		if( $leadid ){
			DboLead_grupuri_map::strictFields(true);
			DboLead_grupuri_map::finder()->findAllBySql(
				"DELETE FROM lead_grupuri_map WHERE leadid = " . intval($leadid)
			);
			if( is_array($grupur) ){
				foreach( $grupur as $catID ){
					DboLead_grupuri_map::finder()->findAllBySql(
						"INSERT IGNORE INTO lead_grupuri_map (leadid, catID) VALUES (" . intval($leadid) . ", " . intval($catID) . ")"
					);
				}
			}
		}

		$this->response['err']    = false;
		$this->response['leadid'] = $leadid;
		return json_encode($this->response);
	}


	protected function deleteLead(){
		$leadid = intval($this->getPost('leadid'));
		DboLeads::strictFields(true);
		DboLeads::finder()->findAllBySql(
			"UPDATE leads SET isActive = 0 WHERE leadid = " . $leadid
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// STATUS
	// =============================================
	protected function updateStatusLead(){
		$leadid    = intval($this->getPost('leadid'));
		$status_id = intval($this->getPost('status_id'));

		DboLeads::strictFields(true);
		DboLeads::finder()->findAllBySql(
			"UPDATE leads SET status_id = " . $status_id . ",
			 data_ultima_schimbare_status = NOW(),
			 data_ultimul_contact = CURDATE()
			 WHERE leadid = " . $leadid
		);

		// Daca status este final_pozitiv -> Clienti, converteste
		DboLead_status::strictFields(true);
		$st = DboLead_status::finder()->findAllBySql(
			"SELECT tip FROM lead_status WHERE status_id = " . $status_id
		);
		if( count($st) > 0 && $st[0]->tip == 'final_pozitiv' && empty($this->_getLeadClientid($leadid)) ){
			$lead = new DboLeads();
			$clientid = $lead->convertToClient($leadid);
			$this->response['clientid_creat'] = $clientid;
		}

		$this->response['err'] = false;
		return json_encode($this->response);
	}

	private function _getLeadClientid( $leadid ){
		DboLeads::strictFields(true);
		$fp = DboLeads::finder()->findAllBySql(
			"SELECT clientid FROM leads WHERE leadid = " . intval($leadid)
		);
		return count($fp) > 0 ? $fp[0]->clientid : null;
	}


	// =============================================
	// NOTE
	// =============================================
	protected function loadGridNote(){
		$leadid = intval($this->getPost('leadid'));
		DboLead_note::strictFields(true);
		$sql = "SELECT n.nota_id, n.continut, n.data_creat,
		               a.nume AS angajat
		        FROM lead_note n
		        LEFT JOIN angajati a ON a.angajatid = n.angajat_id
		        WHERE n.leadid = " . $leadid . " AND n.isActive = 1
		        ORDER BY n.data_creat DESC";
		$fp = DboLead_note::finder()->findAllBySql($sql);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	protected function saveNota(){
		$angajatId = $this->getRep('user', 'UserID');
		$nota_id   = intval($this->getPost('nota_id'));
		$leadid    = intval($this->getPost('leadid'));

		$nota = new DboLead_note();
		if( $nota_id ){
			$nota->nota_id = $nota_id;
			$nota->data_modificat = date('Y-m-d H:i:s');
		} else {
			$nota->data_creat  = date('Y-m-d H:i:s');
			$nota->angajat_id  = $angajatId;
		}
		$nota->leadid  = $leadid;
		$nota->continut = $this->getPost('continut');
		$nota->isActive = 1;
		$nota->save();

		$this->_updateUltimulContact($leadid);

		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function deleteNota(){
		$nota_id = intval($this->getPost('nota_id'));
		DboLead_note::strictFields(true);
		DboLead_note::finder()->findAllBySql(
			"UPDATE lead_note SET isActive = 0 WHERE nota_id = " . $nota_id
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// SARCINI
	// =============================================
	protected function loadGridSarcini(){
		$leadid = intval($this->getPost('leadid'));
		DboLead_sarcini::strictFields(true);
		$sql = "SELECT s.sarcina_id, s.titlu, s.descriere, s.termen, s.prioritate, s.status,
		               a.nume AS angajat
		        FROM lead_sarcini s
		        LEFT JOIN angajati a ON a.angajatid = s.angajat_id
		        WHERE s.leadid = " . $leadid . " AND s.isActive = 1
		        ORDER BY s.termen ASC, s.prioritate DESC";
		$fp = DboLead_sarcini::finder()->findAllBySql($sql);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	protected function saveSarcina(){
		$angajatId  = $this->getRep('user', 'UserID');
		$sarcina_id = intval($this->getPost('sarcina_id'));

		$sarcina = new DboLead_sarcini();
		if( $sarcina_id ) $sarcina->sarcina_id = $sarcina_id;
		$sarcina->leadid     = intval($this->getPost('leadid'));
		$sarcina->angajat_id = intval($this->getPost('angajat_id')) ?: $angajatId;
		$sarcina->titlu      = $this->getPost('titlu');
		$sarcina->descriere  = $this->getPost('descriere');
		$sarcina->termen     = $this->getPost('termen');
		$sarcina->prioritate = $this->getPost('prioritate');
		$sarcina->status     = $this->getPost('status_sarcina') ?: 'deschis';
		$sarcina->isActive   = 1;
		if( !$sarcina_id ) $sarcina->data_creat = date('Y-m-d H:i:s');
		if( $sarcina->status == 'finalizat' && !$sarcina_id ) $sarcina->data_finalizat = date('Y-m-d H:i:s');
		$sarcina->save();

		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function deleteSarcina(){
		$sarcina_id = intval($this->getPost('sarcina_id'));
		DboLead_sarcini::strictFields(true);
		DboLead_sarcini::finder()->findAllBySql(
			"UPDATE lead_sarcini SET isActive = 0 WHERE sarcina_id = " . $sarcina_id
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// INTERACTIUNI
	// =============================================
	protected function loadGridInteractiuni(){
		$leadid = intval($this->getPost('leadid'));
		DboLead_interactiuni::strictFields(true);
		$sql = "SELECT i.interactiune_id, i.tip, i.directie, i.descriere,
		               i.durata_sec, i.data_interactiune,
		               a.nume AS angajat
		        FROM lead_interactiuni i
		        LEFT JOIN angajati a ON a.angajatid = i.angajat_id
		        WHERE i.leadid = " . $leadid . " AND i.isActive = 1
		        ORDER BY i.data_interactiune DESC";
		$fp = DboLead_interactiuni::finder()->findAllBySql($sql);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	protected function saveInteractiune(){
		$angajatId      = $this->getRep('user', 'UserID');
		$interactiune_id = intval($this->getPost('interactiune_id'));
		$leadid         = intval($this->getPost('leadid'));

		$i = new DboLead_interactiuni();
		if( $interactiune_id ) $i->interactiune_id = $interactiune_id;
		$i->leadid           = $leadid;
		$i->angajat_id       = $angajatId;
		$i->tip              = $this->getPost('tip_interactiune');
		$i->directie         = $this->getPost('directie');
		$i->descriere        = $this->getPost('descriere_interactiune');
		$i->durata_sec       = intval($this->getPost('durata_sec')) ?: null;
		$i->data_interactiune = $this->getPost('data_interactiune') ?: date('Y-m-d H:i:s');
		$i->isActive         = 1;
		$i->save();

		$this->_updateUltimulContact($leadid);

		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function deleteInteractiune(){
		$id = intval($this->getPost('interactiune_id'));
		DboLead_interactiuni::strictFields(true);
		DboLead_interactiuni::finder()->findAllBySql(
			"UPDATE lead_interactiuni SET isActive = 0 WHERE interactiune_id = " . $id
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// MEMENTO
	// =============================================
	protected function saveMemento(){
		$angajatId = $this->getRep('user', 'UserID');
		$memento_id = intval($this->getPost('memento_id'));

		$m = new DboLead_memento();
		if( $memento_id ) $m->memento_id = $memento_id;
		$m->leadid       = intval($this->getPost('leadid'));
		$m->angajat_id   = $angajatId;
		$m->titlu        = $this->getPost('titlu_memento');
		$m->data_memento = $this->getPost('data_memento');
		$m->canal        = $this->getPost('canal') ?: 'sistem';
		$m->notificat    = 0;
		$m->isActive     = 1;
		if( !$memento_id ) $m->data_creat = date('Y-m-d H:i:s');
		$m->save();

		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function loadGridMemento(){
		$leadid = intval($this->getPost('leadid'));
		DboLead_memento::strictFields(true);
		$sql = "SELECT m.memento_id, m.titlu, m.data_memento, m.canal, m.notificat,
		               a.nume AS angajat
		        FROM lead_memento m
		        LEFT JOIN angajati a ON a.angajatid = m.angajat_id
		        WHERE m.leadid = " . $leadid . " AND m.isActive = 1
		        ORDER BY m.data_memento ASC";
		$fp = DboLead_memento::finder()->findAllBySql($sql);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	protected function deleteMemento(){
		$memento_id = intval($this->getPost('memento_id'));
		DboLead_memento::strictFields(true);
		DboLead_memento::finder()->findAllBySql(
			"UPDATE lead_memento SET isActive = 0 WHERE memento_id = " . $memento_id
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// LEAD STATUS LIST (pentru select)
	// =============================================
	protected function getLeadStatusList(){
		DboLead_status::strictFields(true);
		$fp = DboLead_status::finder()->findAllBySql(
			"SELECT status_id, nume, culoare, tip FROM lead_status WHERE isActive = 1 ORDER BY ordine ASC"
		);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	// =============================================
	// HELPER
	// =============================================
	private function _updateUltimulContact( $leadid ){
		DboLeads::strictFields(true);
		DboLeads::finder()->findAllBySql(
			"UPDATE leads SET data_ultimul_contact = CURDATE() WHERE leadid = " . intval($leadid)
		);
	}


	// =============================================
	// PROFORMA - GRID
	// =============================================
	protected function loadGridProforma(){

		$draw              = $this->getPost('draw');
		$orderByColumnIndex = $_POST['order'][0]['column'];
		$orderBy           = $_POST['columns'][$orderByColumnIndex]['data'];
		$orderType         = $_POST['order'][0]['dir'];
		$start             = $this->getPost('start');
		$length            = $this->getPost('length');

		$statusFilter = $this->getPost('filter_status_prof');
		$leadFilter   = intval($this->getPost('filter_leadid'));

		$where = "WHERE p.isActive = 1 ";
		if( $statusFilter )    $where .= " AND p.status = '" . addslashes($statusFilter) . "'";
		if( $leadFilter > 0 )  $where .= " AND p.leadid = " . $leadFilter;

		$select = "SELECT p.proforma_id, p.nr_proforma, p.data_emisa, p.data_expirare,
		                  p.status, p.valuta, p.total, p.referinta,
		                  COALESCE(l.companie, CONCAT(l.nume, ' ', COALESCE(l.prenume,''))) AS lead_nume,
		                  a.nume AS angajat
		           FROM lead_proforma p
		           LEFT JOIN leads l ON l.leadid = p.leadid
		           LEFT JOIN angajati a ON a.angajatid = p.angajat_emitent
		           " . $where;

		DboLead_proforma::strictFields(true);
		$fp = DboLead_proforma::finder()->findAllBySql($select);
		$recordsTotal = count($fp);

		if( !empty($_POST['search']['value']) ){
			$where2 = array();
			for( $i = 0; $i < count($_POST['columns']); $i++ ){
				if( $_POST['columns'][$i]['searchable'] == 'true' ){
					$col = $_POST['columns'][$i]['data'];
					$where2[] = "$col like '%" . addslashes($_POST['search']['value']) . "%'";
				}
			}
			$havingClause = "HAVING " . implode(" OR ", $where2);
			$sqlCount = sprintf("%s %s", $select, $havingClause);
			$fp = DboLead_proforma::finder()->findAllBySql($sqlCount);
			$recordsFiltered = count($fp);
			$sql = sprintf("%s %s ORDER BY %s %s LIMIT %d, %d", $select, $havingClause, $orderBy, $orderType, $start, $length);
		} else {
			$recordsFiltered = $recordsTotal;
			$sql = sprintf("%s ORDER BY %s %s LIMIT %d, %d", $select, $orderBy, $orderType, $start, $length);
		}

		$fp = DboLead_proforma::finder()->findAllBySql($sql);

		$data = array();
		foreach( $fp as $p ){
			$data[] = array(
				'proforma_id'  => $p->proforma_id,
				'nr_proforma'  => $p->nr_proforma,
				'data_emisa'   => $p->data_emisa ? date_format(date_create($p->data_emisa), "d.m.Y") : '',
				'data_expirare'=> $p->data_expirare ? date_format(date_create($p->data_expirare), "d.m.Y") : '',
				'status'       => $p->status,
				'valuta'       => $p->valuta,
				'total'        => number_format($p->total, 2, '.', ''),
				'referinta'    => $p->referinta,
				'lead_nume'    => cleanText($p->lead_nume),
				'angajat'      => cleanText($p->angajat),
			);
		}

		$this->response['err']             = false;
		$this->response['draw']            = intval($draw);
		$this->response['recordsTotal']    = $recordsTotal;
		$this->response['recordsFiltered'] = $recordsFiltered;
		$this->response['data']            = $data;
		return json_encode($this->response);
	}


	// =============================================
	// PROFORMA - GET / SAVE / DELETE
	// =============================================
	protected function getProforma(){
		$proforma_id = intval($this->getPost('proforma_id'));

		DboLead_proforma::strictFields(true);
		$fp = DboLead_proforma::finder()->findAllBySql(
			"SELECT * FROM lead_proforma WHERE proforma_id = " . $proforma_id . " AND isActive = 1"
		);
		if( count($fp) > 0 ){
			$this->response['header'] = $fp[0];
		}

		DboLead_proforma_det::strictFields(true);
		$lines = DboLead_proforma_det::finder()->findAllBySql(
			"SELECT * FROM lead_proforma_det WHERE proforma_id = " . $proforma_id . " ORDER BY ordine ASC, det_id ASC"
		);
		$this->response['lines'] = $lines;
		$this->response['err']   = false;
		return json_encode($this->response);
	}


	protected function saveProforma(){
		$angajatId   = $this->getRep('user', 'UserID');
		$proforma_id = intval($this->getPost('proforma_id'));

		$p = new DboLead_proforma();
		if( $proforma_id ) $p->proforma_id = $proforma_id;

		$p->leadid          = intval($this->getPost('prof_leadid')) ?: null;
		$p->angajat_emitent = intval($this->getPost('angajat_emitent')) ?: $angajatId;
		$p->nr_proforma     = $this->getPost('nr_proforma');
		$p->data_emisa      = $this->getPost('data_emisa') ?: date('Y-m-d');
		$p->data_expirare   = $this->getPost('data_expirare') ?: null;
		$p->valuta          = $this->getPost('valuta') ?: 'RON';
		$p->curs_valutar    = floatval($this->getPost('curs_valutar')) ?: null;
		$p->status          = $this->getPost('status_prof') ?: 'Schita';
		$p->tip_reducere    = $this->getPost('tip_reducere') ?: null;
		$p->reducere_procent= floatval($this->getPost('reducere_procent'));
		$p->mesaj_client    = $this->getPost('mesaj_client');
		$p->termeni_conditii= $this->getPost('termeni_conditii');
		$p->referinta       = $this->getPost('referinta');
		$p->proiect         = $this->getPost('proiect');
		$p->subtotal        = 0;
		$p->total_reducere  = 0;
		$p->total_fara_tva  = 0;
		$p->total_tva       = 0;
		$p->total           = 0;
		$p->isActive        = 1;
		if( !$proforma_id ) $p->data_creat = date('Y-m-d H:i:s');

		$p->save();
		$savedId = $proforma_id ?: $p->proforma_id;

		if( $savedId ){
			$dbo = new DboLead_proforma();
			$dbo->recalcTotals($savedId);
		}

		$this->response['err']        = false;
		$this->response['proforma_id']= $savedId;
		return json_encode($this->response);
	}


	protected function deleteProforma(){
		$proforma_id = intval($this->getPost('proforma_id'));
		DboLead_proforma::strictFields(true);
		DboLead_proforma::finder()->findAllBySql(
			"UPDATE lead_proforma SET isActive = 0 WHERE proforma_id = " . $proforma_id
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function updateStatusProforma(){
		$proforma_id = intval($this->getPost('proforma_id'));
		$status      = addslashes($this->getPost('status_prof'));
		DboLead_proforma::strictFields(true);
		DboLead_proforma::finder()->findAllBySql(
			"UPDATE lead_proforma SET status = '" . $status . "' WHERE proforma_id = " . $proforma_id
		);
		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// PROFORMA - LINII
	// =============================================
	protected function saveLinieProforma(){
		$det_id      = intval($this->getPost('det_id'));
		$proforma_id = intval($this->getPost('proforma_id'));
		$cantitate   = floatval($this->getPost('cantitate')) ?: 1;
		$pret        = floatval($this->getPost('pret_unitar'));
		$reduc       = floatval($this->getPost('reducere_procent'));
		$tva         = floatval($this->getPost('cota_tva'));

		$val_bruta      = round($cantitate * $pret, 4);
		$val_reducere   = round($val_bruta * $reduc / 100, 4);
		$val_fara_tva   = round($val_bruta - $val_reducere, 2);
		$val_tva        = round($val_fara_tva * $tva / 100, 2);
		$val_total      = round($val_fara_tva + $val_tva, 2);

		$l = new DboLead_proforma_det();
		if( $det_id ) $l->det_id = $det_id;
		$l->proforma_id      = $proforma_id;
		$l->articol_id       = intval($this->getPost('articol_id')) ?: null;
		$l->titlu            = $this->getPost('titlu_linie');
		$l->descriere        = $this->getPost('descriere_linie');
		$l->cantitate        = $cantitate;
		$l->pret_unitar      = $pret;
		$l->reducere_procent = $reduc;
		$l->cota_tva         = $tva ?: 19;
		$l->valoare_fara_tva = $val_fara_tva;
		$l->valoare_tva      = $val_tva;
		$l->valoare_total    = $val_total;
		$l->ordine           = intval($this->getPost('ordine')) ?: 0;
		$l->save();

		$dbo = new DboLead_proforma();
		$dbo->recalcTotals($proforma_id);

		$this->response['err'] = false;
		return json_encode($this->response);
	}


	protected function deleteLinieProforma(){
		$det_id      = intval($this->getPost('det_id'));
		$proforma_id = intval($this->getPost('proforma_id'));

		DboLead_proforma_det::strictFields(true);
		DboLead_proforma_det::finder()->findAllBySql(
			"DELETE FROM lead_proforma_det WHERE det_id = " . $det_id
		);

		$dbo = new DboLead_proforma();
		$dbo->recalcTotals($proforma_id);

		$this->response['err'] = false;
		return json_encode($this->response);
	}


	// =============================================
	// PROFORMA - AUTOCOMPLETE ARTICOLE
	// =============================================
	protected function searchArticolProforma(){
		$q = addslashes($this->getPost('q'));
		DboArticole::strictFields(true);
		$fp = DboArticole::finder()->findAllBySql(
			"SELECT articolid, denumire, pret_vanzare, cota_tva, um
			 FROM articole
			 WHERE isActive = 1 AND denumire LIKE '%" . $q . "%'
			 ORDER BY denumire ASC LIMIT 20"
		);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	// =============================================
	// PROFORMA - ANGAJATI (pentru select emitent)
	// =============================================
	protected function getAngajatiProforma(){
		DboAngajati::strictFields(true);
		$fp = DboAngajati::finder()->findAllBySql(
			"SELECT angajatid, nume FROM angajati WHERE isActive = 1 ORDER BY nume ASC"
		);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	// =============================================
	// ISTORIC MODIFICARI LEAD
	// =============================================
	protected function getLeadIstoric(){
		$leadid = intval($this->getPost('leadid'));
		RecordHistory::strictFields(true);
		$sql = "SELECT h.Field, h.OldValue, h.NewValue, h.DateCreated,
		               a.nume AS operator
		        FROM history h
		        LEFT JOIN angajati a ON a.angajatid = h.CreatedBy
		        WHERE h.Entity = 'leads' AND h.EntityID = " . $leadid . "
		        ORDER BY h.DateCreated DESC";
		$fp = RecordHistory::finder()->findAllBySql($sql);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}


	// =============================================
	// LEADS PENTRU SELECT (in proforma)
	// =============================================
	protected function searchLeadProforma(){
		$q = addslashes($this->getPost('q'));
		DboLeads::strictFields(true);
		$fp = DboLeads::finder()->findAllBySql(
			"SELECT leadid,
			        COALESCE(NULLIF(companie,''), CONCAT(nume, ' ', COALESCE(prenume,''))) AS label
			 FROM leads
			 WHERE isActive = 1 AND (
			       companie LIKE '%" . $q . "%' OR
			       nume LIKE '%" . $q . "%'
			 )
			 ORDER BY label ASC LIMIT 20"
		);
		$this->response['err']  = false;
		$this->response['data'] = $fp;
		return json_encode($this->response);
	}
}
