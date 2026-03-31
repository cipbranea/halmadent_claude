<?php
class PageVanzari extends PageBase implements PageModel{


	public $pname = 'vanzari';
	
	
	public $permName = 'PERM_CLIENT';


	public function getCss(){
		return array(
		    'assets/bootstrap-editable/bootstrap-editable/css/bootstrap-editable',
		    'assets/uniform/css/uniform.default',
			'assets/bootstrap-select/css/bootstrap-select',
		    'assets/jquery-datatables-checkboxes/css/dataTables.checkboxes',
		    'assets/upload-form/css/style',
		    'assets/fancybox3/jquery.fancybox',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}


	public function getJs(){
		return array(
		    //'assets/uniform/jquery.uniform',
            //'assets//bootstrap-datetimepicker/js/bootstrap-datetimepicker',
            //'assets/moment.min',
		    //'assets/jquery.mockjax',
		    //'assets/bootstrap-editable/bootstrap-editable/js/bootstrap-editable',
			'js/app',
			'js/forms',
			'js/sw2a',
			'assets/bootstrap-select/js/bootstrap-select',
			'assets/bootstrap-select/js/i18n/defaults-ro_RO',
		    'assets/upload-form/js/jquery.knob',
		    'assets/upload-form/js/jquery.ui.widget-custom',
		    'assets/upload-form/js/jquery.iframe-transport',
		    'assets/upload-form/js/jquery.fileupload',
		    'assets/fancybox3/jquery.fancybox',
		    'assets/jquery-datatables-checkboxes/js/dataTables.checkboxes.min',
			'js/page/frm/editClient',
			'js/page/frm/editAdresa',
		    'js/page/frm/awb',
            //'assets/form-editable',
		    'js/page/vanzari/imagini',
		    'js/page/'.ucfirst($this->pname),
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
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
		
		//$this->importExcel0();
		
		//$this->setCodFurFromDenumire();		
	}
	
	/*
	protected function userPerm($comandaid){
	    
	    $angajatid = $this->getRep('user','UserID');
	    $acces = $this->getRep('user','Acces');

	    $sql = "SELECT comandaid FROM comenzi WHERE comandaid = '" . $comandaid . "' AND angajatid = '" . $angajatid . "'";
	    $p = DboComenzi::finder()->findAllBySql($sql);
	    //echo count($p);
	    if (count($p) < 1 && $acces > 0) {
	        //echo 'nu e';
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune.";
	        exit(json_encode($this->response));
	    }
	}
	*/
	
	protected function setCodFurFromDenumire(){
	    
	    DboArticole::strictFields(true);
	    $sql = "SELECT articolid, cod_ext, denumire FROM articole WHERE isActive = 1";
	    $fp = DboArticole::finder()->findAllBySql($sql);
	    
	    if( count($fp) > 0 ){
	        $i = 0;
	        foreach($fp as $p){
	            
	            $strArray = explode(' ', $p->denumire);
	            $cod = end($strArray);
	            
	            DboListe_pret::strictFields(true);
	            $sql = 'SELECT listaid FROM liste_pret WHERE cod_ext = "' . $cod . '"';
	            $lst = DboComenzi::finder()->findAllBySql($sql);
	            
	            if(count($lst) > 0){
	                DboCom_fur::strictFields(false);
	                $up_sql = "UPDATE articole SET cod_ext = '" . $cod . "' WHERE articolid = '" . $p->articolid . "'";
	                $up = DboCom_fur::finder()->findBySql($up_sql);
	                
	                echo $p->articolid . "<br>";
	                $i++;
	            } 
	        }
	        echo "total procesat " . $i;
	    }	    
	}
	
	
	protected function importExcel(){
	    
	    ini_set('memory_limit', '2048M');
	    
	    $uploaded_file = $this->getPost("uploaded_file");
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    //$file_xls = APP_PATH . 'uploads\faro.xlsx'; //pentru imagini extensia xls
	    $file_xls = APP_PATH . 'uploads/' . $uploaded_file; //pentru imagini extensia xls
	    //echo $file_xls;
	    DboListe_pret::strictFields(true);
	    
	    if ($file_xls) {
	        
	        // Get our import file extension
	        //$extension = strtolower(array_pop(explode('.', $file_xls)));
	        $tmp = explode('.', $file_xls);
	        $extension = strtolower(end($tmp));
	        
	        // Store our content array
	        $data = array();
	        
	        if ($extension == 'xls' || $extension == 'xlsx') {
	            
	            // Create a new Excel instance
	            
	            if ($extension == 'xlsx') {
	                //$objReader = PHPExcel_IOFactory::createReader('Excel2007');
	            } else {
	                //$objReader = PHPExcel_IOFactory::createReader('Excel5');
	            }

	            $objReader = PHPExcel_IOFactory::createReader('Excel2007');
	            
	            $objReader->setReadDataOnly(false);
	            $objPHPExcel = $objReader->load($file_xls);
	            $objWorksheet = $objPHPExcel->getActiveSheet();
	            
	            //echo $objWorksheet;
	            
	            // Check for the columns and column titles
	            /*
	            if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, 1)->getValue() != 'Post Title' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(1, 1)->getValue() != 'Content' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, 1)->getValue() != 'Link' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(3, 1)->getValue() != 'Link Title' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(4, 1)->getValue() != 'Link Description' || $objPHPExcel->getActiveSheet()->getCellByColumnAndRow(5, 1)->getValue() != 'Image'){
	                echo json_encode(array('response'=>'fail', 'reason'=>'column_error'));
	                exit;
	            }
	            */
	            
	            // Get the total number of rows in the spreadsheet
	            $rows = $objWorksheet->getHighestRow();
	            //echo $rows;
	            
	            // Check that each row contains all the required data
	            $row_errors = 0;
	            $row = 1;
	            // skip the first row if it has our column names
	           
	            /*
	            //validare continut campuri obligatorii
	            for ($row = 1; $row <= $rows; ++$row) {	   
	            //for ($row = 1; $row <= 10; ++$row) {	    
	                // Sanitize all our & add them to the accounts array
	                if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, $row)->getValue() == '') { $row_errors++; }
	                if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, $row)->getValue() == '') { $row_errors++; }	
	                if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(4, $row)->getValue() == '') { $row_errors++; }	   
	                if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(5, $row)->getValue() == '') { $row_errors++; }	
	                if($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(9, $row)->getValue() == '') { $row_errors++; }
	            }	            
	            if($row_errors>0){
	                //echo json_encode(array('response'=>'fail', 'reason'=>'required_data'));
	                $this->response['err'] = FALSE;
	                $this->response['msg'] = Unul din campurile obligatorii (cod_ext, denumire, pret);
	                return json_encode($this->response);		
	            }
	            */
	            
	            // Loop through all the rows (line items)
	            $row = 1;
	            $i = 0;
	            // skip the first row if it has our column names
	            for (((($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, $row)->getValue()) == 'cod furnizor') ? $row = 2 :  $row = 1); $row <= $rows; ++$row) {
	            //for ($row = 2; $row <= $rows; ++$row) {
	            //for ($row = 1; $row <= 10; ++$row) {
	            
	                if(trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, $row)->getValue()) == ''){
	                    $i++;
	                }

	                
	                // Sanitize all our & add them to the accounts array	                
	                $cod_ext = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(0, $row)->getValue());
	                $cod_ext_new = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(1, $row)->getValue());
	                $denumire = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(2, $row)->getValue());
	                $denumire_new = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(3, $row)->getValue());	                
	                $pretEuro = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(4, $row)->getValue());
	                $furnizorid = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(5, $row)->getValue());	                
	                $observatii = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(6, $row)->getValue());	                
	                $image = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(7, $row)->getValue());
	                $furnizor = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(8, $row)->getValue());
	                $pretEuro_new = trim($objPHPExcel->getActiveSheet()->getCellByColumnAndRow(9, $row)->getValue());
	                
	                //$and = (trim($obs) != '' && trim($observatii) != '') ? "<br>" . $obs : '';
	                //$observatii = $observatii . $and . $obs;
	                
	                $data[$i] = array(	                    
	                    'cod' => $cod_ext,
	                    'denumire' => $denumire,
	                    'observatii' => $observatii,
	                    'pretEuro' => $pretEuro,
	                );
	                

	                foreach ($objPHPExcel->getActiveSheet()->getDrawingCollection() as $drawing) {
	                //foreach($objPHPExcel->getActiveSheet()->getDrawingCollection() as $img) {
	                    //list($startColumn, $startRow) = Coordinate::coordinateFromString($drawing->getCoordinates());
	                    list($startColumn, $startRow)= PHPExcel_Cell::coordinateFromString($drawing->getCoordinates());
	                    $imageFileName = $drawing->getCoordinates() . mt_rand(1000, 9999);
	                    
	                    $imageFilePath = APP_PATH . "uploads/products/";
	                    $cellID = $drawing->getCoordinates();
	                    
	                    //echo $cellID;
	                    
	                    if($cellID == PHPExcel_Cell::stringFromColumnIndex(7).$row){	   
	                        //echo PHPExcel_Cell::stringFromColumnIndex(7).$row;
    	                    switch ($drawing->getExtension()) {
    	                        case 'jpg':
    	                        case 'jpeg':
    	                            $imageFileName .= '.jpg';
    	                            $source = imagecreatefromjpeg($drawing->getPath());
    	                            imagejpeg($source, $imageFilePath . $imageFileName);
    	                            $new_file = $imageFileName;
    	                            break;
    	                        case 'gif':
    	                            $imageFileName .= '.gif';
    	                            $source = imagecreatefromgif($drawing->getPath());
    	                            imagegif($source, $imageFilePath . $imageFileName);
    	                            $new_file = $imageFileName;
    	                            break;
    	                        case 'png':
    	                            $imageFileName .= '.png';
    	                            $source = imagecreatefrompng($drawing->getPath());
    	                            imagepng($source, $imageFilePath . $imageFileName);
    	                            $new_file = $imageFileName;
    	                            break;
    	                        case 'emf':
    	                            $imageFileName .= '.emf';
    	                            //$source = imagecreatefrompng($drawing->getPath());
    	                            //imagejpeg($source, $imageFilePath, $imageFileName);
    	                            echo $drawing->getPath() . " * ";
    	                            echo $imageFilePath . $imageFileName;
    	                            move_uploaded_file($drawing->getPath(), $imageFilePath . $imageFileName);
    	                            $new_file = $imageFileName;
    	                            break;
    	                    }
    	                    //echo $imageFileName;
    	                    
    	                    // Add our image location to the array
    	                    $data[$i]['image'] = $new_file;
    	                    $image = $new_file;	         
	                    }
	
	                }	                
	                
	                
	                // end procedura imagine
	                $i++;
	                
	                //insert in db          
	                
	                $cod_furnizor = ($cod_ext_new != '') ? $cod_ext_new : $cod_ext;
	                $denumire_produs = ($denumire_new != '') ? $denumire_new : $denumire;
	                $cod_furnizor_vechi = ($cod_ext_new != '') ? $cod_ext : '';
	                
	                // caut daca mai exista codul ca sa il actualizez
	                DboListe_pret::strictFields(false);
	                //$img = DboListe_pret::finder()->findBycod_ext($cod_ext);
	                $img = DboListe_pret::finder()->findBySql("SELECT * FROM liste_pret WHERE cod_ext = '" . $cod_ext . "' AND furnizorid = '" . $furnizorid . "' AND cod_ext != ''");
	               
	                // nu il gasesc, il introduc
	                if (count($img) == 0){
	                    $img = new DboListe_pret;
	                }	                
	                
	                //$img = new DboListe_pret;
	                //$select = "SELECT * FROM liste_pret WHERE cod_ext = '" . $cod_ext . "'";
	                //$img = DboListe_pret::finder()->findBySql($select);
	                $img->cod_ext = $cod_furnizor;//($cod_ext_new != '') ? $cod_ext_new : $cod_ext;
	                $img->cod_ext_old = $cod_furnizor_vechi;//($cod_ext_new != '') ? $cod_ext : '';
	                $img->denumire = $denumire_produs;//($denumire_new != '') ? $denumire_new : $denumire;
	                $img->pretEuro = $pretEuro_new;
	                $img->furnizorid = $furnizorid;
	                $img->observatii = $observatii;
	                $img->actualizat =  date('Y-m-d');
	                if($image != '') {
	                   $img->image = $image;
	                }
	                //$img->isActive = (is_numeric($pretEuro_new)) ? 1 : 0;  de facut discontinued
	                $img->save();
	                
	                //actualizez si in articole
	                DboArticole::strictFields(false);
	                $sql = "UPDATE articole a SET a.pretEuro = '" . $pretEuro_new . "' WHERE cod_ext = '" . $cod_furnizor . "' AND cod_ext != ''";
	                $art = DboArticole::finder()->findAllBySql($sql);
	                
	            }

	            
	            // if not proper file type throw an error
	        } else {
	            echo json_encode(array('response'=>'fail', 'reason'=>'invalid_type'));
	            exit;
	        }
	        
	        //end update
	        //$this->bulkUpdatePreturiinArticole(); //face update pe toata tabela de articole, time consuming
	        
	        //sterg fisierul de update
	        unlink(APP_PATH . 'uploads/' . $uploaded_file);
	        
	        $this->response['err'] = FALSE;
	        $this->response['msg'] = "Au fost procesate " . $i . " inregistrari.";
	        return json_encode($this->response);
	    }
	    
	}
	
	public function bulkUpdatePreturiinArticole(){
	    
	    DboArticole::strictFields(false);
	    $sql = "UPDATE articole a JOIN liste_pret l ON a.cod_ext = l.cod_ext SET a.pretEuro = l.pretEuro WHERE a.cod_ext != '' AND l.pretEuro > 0";
	    $art = DboArticole::finder()->findAllBySql($sql);
	    
	}
	
	public function BulkUpdate(){
	    
	    $this->bulkUpdatePreturiinArticole();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	    
	}
	
	public function downloadModelListe(){
	    
	    $data[] = array (
	        //'listaid' => '',
	        'cod furnizor' => '',
	        'cod_furnizor_nou' => '',
	        'denumire' => '',
	        'denumire noua' => '',
	        'pretEuro_actual' => '',
	        'furnizorid' => '',
	        'observatii' => '',
	        'imagine' => '',
	        'furnizor' => '',
	        'pretEuro_nou' => '',
	        'observatii_pret' => ''
	    );
	    
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	}
	
	protected function uploadXls(){
	    
	    $file = $this->getPost('xls_file');
	    echo $file;
	    
	    $upload_dir = UPLOAD_PATH . '/';//uploads/';
	    $upload_url = UPLOAD_PATH . '/';//uploads/';
	    
	    $options = array(
	        'param_name' => 'xls_file',
	        'max_file_size' => 200 * 1024 * 1024,// ,
	        'upload_dir' => $upload_dir,
	        'upload_url' => $upload_url,
	        'image_file_types' => '/\.(xls)$/i',
	        'accept_file_types' => '/\.(xls)$/i',
	        'image_versions' => array(
	            '' => array(
	                // Automatically rotate images based on EXIF meta data:
	                'auto_orient' => true
	            ),
	            'thumbnail' => array(
	                'crop' => true,
	                'max_width' => 240,
	                'max_height' => 240
	            )
	        )
	        
	    );
	    $upload_handler = new CustomUploadHandlerXls($options);
	    
	    //$this->response['err'] = FALSE;
	    //return json_encode($this->response);		
	}
	
	
	
	
	
	/*
	 *
	 * OFERTE
	 *
	 */
	protected function loadGridComenzi(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = ($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    $tipul_search = ($this->getPost('tipul_search') != "") ? " AND o.tip = '" . $this->getPost('tipul_search') . "'" : "";
	    $angajat_search = ($this->getPost('angajat_search') != "") ? " AND o.angajatid = '" . $this->getPost('angajat_search') . "'" : "";
	    //echo $search_serie;
	    //DboComenzi::strictFields(true);
	    
        
	    $select = "SELECT DISTINCT(o.comandaid), o.status, COALESCE(m.miscari_id,0) AS miscari, o.urgent, o.solicitare, o.valoare, o.tip AS tipul, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, c.*, c.nume AS client, 
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, o.data, '' AS stat 
		           FROM comenzi o
                   LEFT JOIN adrese a ON a.adresaid = o.adresaid
                   LEFT JOIN clienti c ON c.clientid = o.clientid
                   LEFT JOIN miscari m ON o.comandaid = m.tip_id AND m.tip = 'CO' AND m.isActive = 1
		           WHERE o.isActive = 1 " . $finalizate . $tipul_search . $angajat_search . " AND a.isClient=1";
	    
	    $select = "SELECT DISTINCT(o.comandaid), o.status, o.urgent, o.solicitare, o.valoare, o.tip AS tipul, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, c.*, c.nume AS client,
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, o.data, '' AS stat
		           FROM comenzi o
                   LEFT JOIN adrese a ON a.adresaid = o.adresaid
                   LEFT JOIN clienti c ON c.clientid = o.clientid                  
		           WHERE o.isActive = 1 " . $finalizate . $tipul_search . $angajat_search . " AND a.isClient=1";
	    
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);

	    /*
	    $select = "SELECT DISTINCT(o.comandaid), o.status, o.urgent, o.solicitare, o.valoare, o.tip AS tipul, a.adresaid AS adresaid, a.adresa1 AS adresa,
                   a.localitate AS localitate, c.*, c.nume AS client,
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data, '' AS stat, cd.serie as serie
		           FROM comenzi o LEFT JOIN comenzi_det cd ON o.comandaid = cd.comandaid, adrese a, clienti c 
		           WHERE o.adresaid = a.adresaid AND o.clientid = c.clientid " . $finalizate . $tipul_search . "AND o.isActive = 1 ";
	    */
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //adaug si cautare dupa serie
	        //$where[] = "serie LIKE '%".$_POST['search']['value']."%'";
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboComenzi::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );

	    }
	    /* END SEARCH */
	    /*
	    else {
	        $sql = sprintf("%s GROUP BY comandaid ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboContracte::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }*/
	    
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $fp = DboComenzi::finder()->findAllBySql($sql);
	    //echo $select;

	    $data = array();
	    $id = 0;
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            if($id != $p->comandaid){
    	            //if ($p->status == 0) $stat = '<span class="icon-speech font-blue large-icons with-tip status to-miscari" title="Trimite in lucru"></span>';
    	            
	                $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
	                if ($p->status == 0) $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
    	            if ($p->status == 1) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Pregatire"></span>';
    	            if ($p->status == 2) $stat = '<span class="icon-speech font-blue large-icons with-tip status" title="Facturare"></span>';
    	            if ($p->status == 3) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizata"></span>';
    	            if ($p->status == 4) $stat = '<span class="icon-close font-red large-icons with-tip status" title="Anulata"></span>';
    	            //echo $p->tipul;
    	            $comanda = 'color:black;';
    	            $tip = "";
    	            switch ($p->tipul) {
    	                case 'CO':
    	                    $tip = "comanda";
    	                    $comanda = 'color:red;';
    	                    break;
    	                case 'CI':
    	                    $tip = "instalare";
    	                    break;
    	                case 'IN':
    	                    $tip = "interventie";
    	                    break;
    	                case 'RZ':
    	                    $tip = "revizie";
    	                    break;
    	                case 'RC':
    	                    $tip = "reclamatie";
    	                    break;
    	            }
    	            
    	            
    	            $data[] = array (
    	                'comandaid' => $p->comandaid,
    	                'status' => $stat,
    	                'data' => date_format(date_create($p->data),"d.m.Y"),//$p->data,
    	                'tipul' => $tip,
    	                'urgent' => '<div class="rateit" data-rateit-value="'.$p->urgent.'" data-rateit-ispreset="true" data-rateit-readonly="true" data-rateit-min="0" data-rateit-max="3" data-rateit-mode="font" style="font-size:20px"></div>',
    	                'client' => '<span style="'.$comanda.'">' . cleanText($p->client) . '</span>',
    	                'localitate' => $p->localitate,
    	                'adresa' => $p->adresa,
    	                'solicitare' => cleanText($p->solicitare),//$p->solicitare,
    	                'valoare' => $p->valoare,
    	                'clientid' => $p->clientid,
    	                'adresaid' => $p->adresaid,
    	                //'urgent' => $p->urgent
    	            );
    	            $id = $p->comandaid;
	            }
	        }
	    };
	   
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function loadGridResultSerie(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $src_serie = trim($this->getPost('src_serie'));
        DboComenzi::strictFields(true);

        $select = "SELECT COUNT(o.comandaid) AS total
				FROM comenzi o, adrese a, clienti c
				WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid AND o.isActive = 1 AND a.isClient=1 ";
        
        //DboComenzi::strictFields(true);
        //$fp = DboComenzi::finder()->findBySql($select);
        //$recordsTotal = $fp->total;
        
        
	    $select = "SELECT DISTINCT(o.comandaid), o.status, o.tip AS tipul, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, a.judet AS judet, c.*, c.nume AS client,
                   o.data AS data, '' AS stat, cd.denumire AS denumire, cd.serie_pv AS serie_pv, cd.serie AS serie, cd.cant, cd.articolid AS articolid, cd.ext_articolid AS ext_articolid, cd.observatii AS obs
		           FROM comenzi_det cd
                   LEFT JOIN comenzi o ON cd.comandaid = o.comandaid
                   LEFT JOIN adrese a ON a.adresaid = o.adresaid
                   LEFT JOIN clienti c ON c.clientid = o.clientid
		           WHERE o.isActive = 1 AND cd.isActive = 1 AND a.isClient=1 ";
        //echo $select;
        
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($this->getPost('src_serie'))){
	        
	        /* WHERE Clause for searching */
	        //custom search by src_serie field
	        $src_serie = trim($this->getPost('src_serie'));
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%" . $src_serie . "%'";
	            }
	        }
	        
            //$where = "HAVING ";
	        $where = "HAVING (".implode(" OR " , $where) . ")";
	        If(!empty($this->getPost('src_tip'))) {$where .= " AND tipul = '" . $this->getPost('src_tip') . "'";}
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        //$sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        //$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        $sql = sprintf("%s %s ORDER BY %s %s ", $select, $where, $orderBy, $orderType );
	        
	        $fp = DboComenzi::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        //$recordsTotal = count($fp);
	        //echo $sql;

	    }
	    /* END SEARCH */	    
	    else {
	        /*
	        $sql = sprintf("%s GROUP BY comandaid ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboComenzi::finder()->findAllBySql($sql);
	        $recordsTotal = count($fp);
	        $recordsFiltered = count($fp);;//$recordsTotal;
            */
	        
	        $this->response['err'] = FALSE;
	        $this->response['draw'] = 0;
	        $this->response['recordsTotal'] = 0;
	        $this->response['recordsFiltered'] = 0;
	        $this->response['data'] = array();
	        return json_encode($this->response);
	        
	    }
	    //echo $_POST['search']['value'];
	    //echo $sql;
	    
	    $data = array();
	    $id = 0;
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            if($id != $p->comandaid){
                    
	                if ($p->status == 0) $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
	                if ($p->status == 1) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Pregatire"></span>';
	                if ($p->status == 2) $stat = '<span class="icon-speech font-blue large-icons with-tip status" title="Facturare"></span>';
	                if ($p->status == 3) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizata"></span>';
	                if ($p->status == 4) $stat = '<span class="icon-info font-red large-icons with-tip status" title="Finalizata"></span>';
	                //echo $p->tipul;
	                $comanda = 'color:black;';
	                $tip = "";
	                switch ($p->tipul) {
	                    case 'CO':
	                        $tip = "comanda";
	                        $comanda = 'color:red;';
	                        break;
	                    case 'CI':
	                        $tip = "instalare";
	                        break;
	                    case 'IN':
	                        $tip = "interventie";
	                        break;
	                    case 'RZ':
	                        $tip = "revizie";
	                        break;
	                    case 'RC':
	                        $tip = "reclamatie";
	                        break;
	                }
	                
	                
	                $data[] = array (
	                    'comandaid' => $p->comandaid,
	                    'status' => $stat,
	                    'data' => date('d.m.Y', strtotime($p->data)),
	                    'tipul' => $tip,	                    
	                    'client' => '<span style="'.$comanda.'">' . cleanText($p->client) . '</span>',
	                    'localitate' => $p->localitate,
	                    'judet' => $p->judet,
	                    'clientid' => $p->clientid,
	                    'adresaid' => $p->adresaid,
	                    'denumire' => $p->denumire,
	                    'cant' => $p->cant,
	                    'serie' => $p->serie,
	                    'serie_pv' => $p->serie_pv,
	                    'articolid' => $p->articolid,
	                    'ext_articolid' => $p->ext_articolid,
	                    'obs' => cleanText($p->obs)
	                );
	                $id = $p->comandaid;
	            }
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function searchTehnician(){
	    
	    $query = $this->getPost('search_key');//strtoupper($this->getPost('search_key')) ;
	    DboClienti::strictFields(true);
	    
	    if(strlen(trim($query)) > 2){	        
	        $select = "SELECT furnizorid AS tehn_id, nume, 0 AS tehn_tip FROM furnizori WHERE nume LIKE '%".$query."%' AND tip = 1 AND isActive = 1
                       UNION
                       SELECT angajatid AS tehn_id, nume, 1 AS tehn_tip FROM angajati WHERE nume LIKE '%".$query."%' AND isActive = 1";
	        $p = DboClienti::finder()->findAllBySql($select);
	        
	        if (!empty($p)) {
	            //if (count($p) > 0) {
	            $date = $p;
	            $this->response['date'] = $p;
	        }
	    }
	    
	    $this->response['date'] = (!empty($p) && $p) ? $p : null;
	    return json_encode($this->response);
	}
	
		
	protected function getComanda(){
	    $comandaid = ($this->getPost('comandaid'));
	    $date = array();
	    
	    if ($comandaid != null) {
	        DboComenzi::strictFields(true);
	        $str_sql = "SELECT o.*, an.nume AS angajat, DATE_FORMAT(o.data, '%d.%m.%Y') AS data, DATE_FORMAT(o.valabil, '%d.%m.%Y') AS valabil, 
                        DATE_FORMAT(o.data_factura, '%d.%m.%Y') AS data_factura, c.nume AS numeclient,
                        o.tehn_v_id, o.tehn_v_tip, tv.nume AS tehnician_v, o.tehn_s_id, o.tehn_s_tip, ts.nume AS tehnician_s, ds.company AS compania, ac.nume AS finalizat_angajat
						FROM comenzi o
						LEFT JOIN clienti c ON o.clientid = c.clientid
						LEFT JOIN adrese a ON o.adresaid = a.adresaid
                        LEFT JOIN angajati an ON o.angajatid = an.angajatid
                        LEFT JOIN angajati ac ON o.finalizat_angajatid = ac.angajatid
                        LEFT JOIN documente_save ds ON o.comandaid = ds.ref_id AND ds.ref_tip = 'comanda'
                        LEFT JOIN
                          (SELECT furnizorid AS tehn_id, nume, 0 AS tehn_tip FROM furnizori
                            UNION
                          SELECT angajatid AS tehn_id, nume, 1 AS tehn_tip FROM angajati) tv
                        ON tv.tehn_id = o.tehn_v_id AND tv.tehn_tip = o.tehn_v_tip
                        LEFT JOIN
                          (SELECT furnizorid AS tehn_id, nume, 0 AS tehn_tip FROM furnizori
                            UNION
                          SELECT angajatid AS tehn_id, nume, 1 AS tehn_tip FROM angajati) ts
                        ON ts.tehn_id = o.tehn_s_id AND ts.tehn_tip = o.tehn_s_tip 
						WHERE o.comandaid = '" . $comandaid . "' AND a.isClient=1";
	        
	        $pac = DboComenzi::finder()->findBySQL($str_sql);
	        
	        DboAdrese::strictFields(true);
	        $p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
	        
	        if (!empty($p)) {
	           $date = cleanText($p);
	           //$date = $p;
	        }
	        $this->response['date'] = cleanText($date);
	        $this->response['rows'] = cleanText($pac);
	    }
	    else {
	        $this->response['success'] = FALSE;
	    }
	    return json_encode($this->response);
	    
	}

	
	protected function saveComanda(){
	    // validez prima data drepturile pe CRUD
	    DboComenzi::strictFields(false);
	    //$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    $alert = '';
	    
	    $this->valid->filled_out(array('clientid','adresaid','data','valabil','tip'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($this->getRep('user','Acces') == 3){
	        $this->response['err'] = TRUE;
	        $this->response['close'] = false;
	        $this->response['msg'] = 'Nu aveti drepturi pentru a initia comenzi.';
	        $this->response['errFields'] = array();
	        return json_encode($this->response);
	    }
	    
	    if ($this->getPost("tip") == "CI") {
	        //daca este instalare este obligatorie completarea adresei de livrare
	        $this->valid->filled_out(array('livrare_adresaid'));//
	        if(!$this->valid->isValid())	
	        $ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['close'] = false;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    	    
	    if ($this->getPost("comandaid")) {
	        //$this->operationPerm(PERM_VANZARI, 'U');
	        //$this->userPerm("comenzi", $this->getPost("comandaid") );	        
	        $pac = DboComenzi::finder()->findBycomandaid($this->getPost("comandaid"));
	        if($pac->tip != "RC"){
	            $this->valid->filled_out(array('tip'));//
	            if(!$this->valid->isValid())	array_push($ErrFields, 'tip');
	        }
	    }
	    else {		        
	        $this->operationPerm(PERM_VANZARI, 'C');
	        $pac = new DboComenzi();
	        $pac->angajatid = $this->getRep('user','UserID');
			$this->valid->filled_out(array('tip'));//
	        if(!$this->valid->isValid())	array_push($ErrFields, 'tip');
	        
	        //caut daca clientul are adrresa de email completata
	        DboClienti::strictFields(true);
	        $email = DboClienti::finder(array('email'))->findByclientid($this->getPost("clientid"));
	        if($email->email == ''){
	            $alert = "Clientul nu are adresa de email completata!";
	        }
	    }
	    
	    
	    
	    //echo $this->getPost("close");
	    if($this->getPost('status') == 3) {
	        //incerc sa inchid comanda, verific daca are miscare inchisa
	        //echo $this->ClosedMiscare( $this->getPost("comandaid") );
	        if (!$this->ClosedMiscare( $this->getPost("comandaid") ) && $this->getPost("close") != 1) {
	            $this->response['err'] = TRUE;
	            $this->response['close'] = TRUE;
	            //echo $this->getPost("close");
	            //$this->response['msg'] = "Nu puteti inchide o comanda fara o miscare inchisa.";
	            return json_encode($this->response);
	        }
	    }

	    if($this->getPost('status') == 4) {
	        //anulez comanda, sterg miscarea	        
	        $sql_com = "UPDATE miscari SET isActive = 0 WHERE tip_id = '" . $this->getPost("comandaid") . "' AND tip = 'CO'";
	        $com = DboMiscari::finder()->findAllbySql($sql_com);	        
	    }
	    
	    $pac->tip = ($pac->tip != "RC") ? $this->getPost('tip') : "RC";	  
	    $pac->clientid = $this->getPost('clientid');
	    $pac->adresaid = $this->getPost('adresaid');
	    $pac->livrare_adresaid = $this->getPost('livrare_adresaid');
	    $pac->tehn_v_id = $this->getPost('tehn_v_id');
	    $pac->tehn_v_tip = $this->getPost('tehn_v_tip');
	    $pac->tehn_s_id = $this->getPost('tehn_s_id');
	    $pac->tehn_s_tip = $this->getPost('tehn_s_tip');
	    $pac->data = datefmt($this->getPost('data'), "Y-m-d");
	    $pac->urgent = $this->getPost('urgent');
	    if($this->getPost('valabil')) $pac->valabil = datefmt($this->getPost('valabil'), "Y-m-d");
	    $pac->solicitare = $this->getPost('solicitare');
	    $pac->valoare = $this->getPost('valoare');
	    $pac->plata = $this->getPost('plata');
	    if($this->getPost('status')) $pac->status = $this->getPost('status');
	    $pac->isActive = 1;
	    
	    $pac->save();

	    $ang = DboAngajati::finder('nume')->findByangajatid($pac->angajatid);
	    
	    $this->response['err'] = FALSE;
	    $this->response['close'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['comandaid'] = $pac->comandaid;
	    $this->response['angajat'] = $ang->nume;
	    $this->response['alert'] = $alert;
	    return json_encode($this->response);
	}
	
	
	protected function deleteComanda()	{
	    $this->operationPerm(PERM_VANZARI, 'D');
	    $this->userPerm("comenzi", $this->getPost("comandaid") );
	    
	    /*
	    if ($this->getRep('user','Acces') > 0){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu aveti drepturi pentru aceasta operatiune!";
	        return json_encode($this->response);
	    }
	    */
	    
	    /*
	    DboComenzi::strictFields(false);
	    $pac = DboComenzi::finder()->findBycomandaid($this->getPost("comandaid"));	    
	    print_r($pac);
	    $pac->isActive = 0;
	    $pac->save();
	    */
	    $sql_com = sprintf("UPDATE comenzi SET isActive = 0 WHERE comandaid = '%s'", $this->getPost("comandaid"));
	    $com = DboComenzi::finder()->findAllbySql($sql_com);
	    
	    $sql_man_det = sprintf("UPDATE comenzi_det SET isActive = 0 WHERE comandaid = '%s'", $this->getPost("comandaid"));
	    $det_man_det = DboComenzi_det::finder()->findAllbySql($sql_man_det);
	    
	    // caut si in miscari	 
	    DboMiscari::strictFields(false);
	    $sql = "SELECT * FROM miscari WHERE tip_id = '" . $this->getPost("comandaid") . "' AND tip != 'FS'";
	    $misc = DboMiscari::finder()->findBySql($sql);
	    //echo $sql;
	    if($misc){
    	    $misc->isActive = 0;
    	    $misc->save();
    	    
    	    $sql_misc_det = sprintf("UPDATE miscari_det SET isActive = 0 WHERE miscari_id = '%s'", $misc->miscari_id);
    	    $det_misc_det = DboMiscari_det::finder()->findAllbySql($sql_misc_det);
	    }	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	protected function ClosedMiscare($comandaid){
	    
	    DboMiscari::strictFields(false);
	    $sql = "SELECT status FROM miscari WHERE tip = 'CO' AND tip_id = '" . $comandaid . "' AND isActive = 1 AND status = 1";
	    $misc = DboMiscari::finder()->findAllBySql( $sql );

	    if(count($misc) > 0){
	        return true;
	    }
	    else{
	        return false;
	    }
	}
	
	
	
	protected function exportArticoleComenzi(){

	    $finalizate = ($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    $tipul_search = ($this->getPost('tipul_search') != "") ? " AND o.tip = '" . $this->getPost('tipul_search') . "'" : "";
	    $search = ($this->getPost('search') != "") ? $this->getPost('search') : "";
	    
	    $select =  "SELECT o.comandaid, o.status, o.solicitare, o.tip AS tipul, c.nume AS client,
                    DATE_FORMAT(o.data,'%d.%m.%Y') AS data, cd.articolid, cd.ext_articolid AS saga, a.cod_ext AS cod_furnizor, cd.denumire, cd.cant, 
                    cd.serie, cd.pret, cd.pretEuro
                    FROM comenzi o
                    LEFT JOIN clienti c ON c.clientid = o.clientid
                    LEFT JOIN comenzi_det cd ON o.comandaid = cd.comandaid AND cd.isActive = 1
                    LEFT JOIN articole a ON cd.articolid = a.articolid WHERE o.isActive = 1 $finalizate ";
	    if ($this->getPost('search') != ""){
	        $select .=  "HAVING comandaid like '%$search%' OR data like '%$search%' OR client like '%$search%' ";
	    }
        $select .=  " ORDER BY o.comandaid DESC";       

        DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findAllBySql($select);
        //$data = $fp;
	    
	    //echo $select;
	    //exit();
	    
	    //$data = array();
	    $id = 0;
	    if( count((array)$fp) > 0 ){
	        foreach($fp as $p){

                //if ($p->status == 0) $stat = '<span class="icon-speech font-blue large-icons with-tip status to-miscari" title="Trimite in lucru"></span>';
                
                $stat = 'depozit';
                if ($p->status == 0) $stat = "";
                if ($p->status == 1) $stat = "Pregatire";
                if ($p->status == 2) $stat = "Facturare";
                if ($p->status == 3) $stat = "Finalizata";
                if ($p->status == 4) $stat = "Anulata";
                //echo $p->tipul;
                $comanda = 'color:black;';
                $tip = "";
                switch ($p->tipul) {
                    case 'CO':
                        $tip = "comanda";
                        $comanda = 'color:red;';
                        break;
                    case 'CI':
                        $tip = "instalare";
                        break;
                    case 'IN':
                        $tip = "interventie";
                        break;
                    case 'RZ':
                        $tip = "revizie";
                        break;
                    case 'RC':
                        $tip = "reclamatie";
                        break;
                }

                $data[] = array (
                    'comandaid' => $p->comandaid,
                    'data' => $p->data,//date_format(date_create($p->data),"d.m.Y"),
                    'status' => $p->status,//$stat,
                    'tipul' => $p->tipul,//$tip,	                    
                    'client' => cleanText($p->client),
                    'articolid' => $p->articolid,
                    'cod furnizor' => $p->cod_furnizor,
                    'denumire' => cleanText($p->denumire),
                    'cant' => $p->cant,
                    'pret' => $p->pret,
                    'pret Euro' => $p->pretEuro,
                    'serie' => $p->serie,
                    //'localitate' => $p->localitate,
                    //'adresa' => $p->adresa,
                    //'solicitare' => cleanText($p->solicitare),
                    //'valoare' => $p->valoare,
                    //'clientid' => $p->clientid,
                    //'adresaid' => $p->adresaid,
                    //'urgent' => $p->urgent
                );
                
	        };
	    };
	    
	    
	    //print_r($data);
	    //exit();
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	    
	    /*
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	    */
	    
	}
	
	
	/*** detalii comanda ****/
	
	protected function loadGridDetComenzi(){
	    
	    $comandaid = $this->getPost('comandaid');
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    /*
	    $select = "SELECT count(DISTINCT(od.comanda_det_id)) as total
				FROM comenzi_det od
				LEFT JOIN articole a ON od.articolid = a.articolid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";
	    */
	    //echo $select;
	    /*
	    DboComenzi_det::strictFields(true);
	    $fp = DboComenzi_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    */
	    
	    /*
	    $select = "SELECT od.*, a.*, a.denumire AS denumire
				FROM comenzi_det od
				LEFT JOIN articole a ON od.articolid = a.articolid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";	 
	    
	    $select = "SELECT od.comanda_det_id, od.comandaid, od.articolid, od.ext_articolid, od.parent, od.serie, od.serie_pv, od.cant, od.pret,
                od.pretEuro, od.garantie, IF(od.comanda > 0, 1, 0) AS comanda, od.observatii, od.observatii_client, od.art_sn_id, od.iesireid, od.pv,
                a.cod_ext, a.denumire, IF(od.iesireid > 0, 'checked', '') AS checked, IF(od.pv > 0, 'checked', '') AS pv, COALESCE(a.inv + v.intrat - v.iesit + a.dif - v.rezervat + od.cant, 0) AS stoc 
                FROM comenzi_det od LEFT JOIN articole a ON od.articolid = a.articolid
                LEFT JOIN v_stocuri v ON a.articolid = v.articolid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";
	    
	    $select = "SELECT od.comanda_det_id, od.comandaid, od.articolid, od.ext_articolid, od.parent, od.serie, od.serie_pv, od.cant, od.pret,
                od.pretEuro, od.garantie, IF(od.comanda > 0, 1, 0) AS comanda, od.observatii, od.observatii_client, od.art_sn_id, od.iesireid, od.pv,
                a.cod_ext, a.denumire, IF(od.iesireid > 0, 'checked', '') AS checked, IF(od.pv > 0, 'checked', '') AS pv, COALESCE(SUM(v.cant) + od.cant, 0) AS stoc
                FROM comenzi_det od LEFT JOIN articole a ON od.articolid = a.articolid
                LEFT JOIN v_stocuri v ON a.articolid = v.articolid               
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."' GROUP BY a.articolid";
		*/
	    
	    $select = "SELECT DISTINCT(od.comanda_det_id), od.comandaid, od.articolid, od.ext_articolid, od.parent, od.serie, od.serie_pv, od.cant, od.pret,
                od.pretEuro, od.garantie, IF(od.comanda > 0, 1, 0) AS comanda, od.observatii, od.observatii_client, od.art_sn_id, od.iesireid, od.pv,
                a.cod_ext, a.denumire, IF(od.iesireid > 0, 'checked', '') AS checked, IF(od.pv > 0, 'checked', '') AS pv,
                (SELECT SUM(vs.cant) FROM v_stocuri vs WHERE vs.articolid = a.articolid GROUP BY a.articolid) + od.cant AS stoc,
                CONCAT(an.nume, ' - ', md.operatiune) AS angajat
                FROM comenzi_det od 
                LEFT JOIN articole a ON od.articolid = a.articolid
                LEFT JOIN miscari_det md ON od.comanda_det_id = md.det_id AND md.isActive = 1 AND md.miscari_id > 0
                LEFT JOIN angajati an ON md.angajatid = an.angajatid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";
	    
	    //echo $select;

	    DboComenzi_det::strictFields(true);
	    $fp = DboComenzi_det::finder()->findAllBySql($select);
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
	        
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	        
	        //$fp = DboComenzi_det::finder()->findAllBySql($sql);
	        //$recordsFiltered = $recordsTotal;
	    }
	    
	    $fp = DboComenzi_det::finder()->findAllBySql($sql);
	    $data = array();
	    
	    $totalRon = 0;
	    $totalEuro = 0;
	    $total = 0;
	    
	    if( count($fp) > 0 ){       
	        
	        foreach($fp as $p){
	            
	            //$denumire = ($p->comanda == 1) ? '<span style="color:red;">'.cleanText($p->denumire).'</span>' : $p->denumire;
	            $denumire = $p->denumire;
	            $data[] = array (
	                'validat' => '<input type="checkbox" class="dt-checkboxes validat" '.$p->checked.'>',//$p->validat,
	                'pv' => '<input type="checkbox" class="dt-checkboxes pv" '.$p->pv.'>',//$p->validat,
	                'comanda_det_id' => $p->comanda_det_id,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($denumire),
	                'cant' => $p->cant,
	                'comandat' => '',
	                'pret' => number_format($p->pret, 2, ',', ''),
	                'pretEuro' => number_format($p->pretEuro, 2, ',', ''),
	                'garantie' => $p->garantie,
	                //'comanda' => $p->comanda,
	                'observatii' => cleanText($p->observatii),
	                'observatii_client' => cleanText($p->observatii_client),
	                //'denumire' => $p->denumire,
	                'serie' => $p->serie,
	                'serie_pv' => $p->serie_pv,
	                'ext_articolid' => $p->ext_articolid,
	                'cod_ext' => $p->cod_ext,
	                'stoc' => number_format($p->stoc,2),
	                'angajat' => $p->angajat
	            );
	            $totalRon += $p->cant * $p->pret;
	            $totalEuro += $p->cant * $p->pretEuro;// * $this->getRep('global','CursEuro');
	            //$total += $totalRon + ($totalEuro * $this->getRep('global','CursEuro'));
	            //echo $totalEuro * $this->getRep('global','CursEuro') . ", " . $total;
	        }
	        $total = $totalRon + ($totalEuro * $this->getRep('global','CursEuro'));
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    $this->response['totalRON'] = number_format($totalRon, 2, ',', '');
	    $this->response['totalEuro'] = number_format($totalEuro, 2, ',', '');
	    $this->response['total'] = number_format($total, 2, ',', '');
	    
	    return json_encode($this->response);
	}
	
	protected function getStoc(){
	    $articolid = $this->getPost('articolid');
	    $comp = $this->getPost('comp');
	    
	    $gestiune = new PageGestiune();
	    $stoc = $gestiune->calculStoc($articolid,1);
	    
	    $this->response['err'] = FALSE;
	    $this->response['stoc'] = $stoc;
	    return json_encode($this->response);
	}
	
	
	protected function saveDetComenzi(){
	    
	     
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    if($this->getPost("addArticol") != "true"){
	        $this->valid->filled_out(array('articolid'));
	        if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    }
	    
	    $this->valid->filled_out(array('cant'));
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    // validez prima data drepturile pe CRUD
	    DboComenzi_det::strictFields(false);
	    if ($this->getPost("comanda_det_id")) {
	        $this->operationPerm(PERM_VANZARI, 'U');
	        $this->userPerm("comenzi", $this->getPost("comandaid") );
	        $pac = DboComenzi_det::finder()->findBycomanda_det_id($this->getPost("comanda_det_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboComenzi_det();
	        
	        if($this->getPost("addArticol") != "true"){
	            //este din articole,
	            DboArticole::strictFields(true);
	            $sql = "SELECT a.denumire, a.ext_articolid, a.articolid, a.pret, a.pretEuro, ad.art_det_cant AS cant FROM art_det ad
                        LEFT JOIN articole a ON ad.art_det_child = a.articolid
                        WHERE art_det_parent = '" . $this->getPost('articolid') . "'";
	            $art_det = DboArticole::finder()->findAllBySql($sql);
	        }
	    }
	    
	    $art_sn_id = 0;
	    $gest = new PageGestiune();
	    $check = $gest->checkSerial($this->getPost('articolid'), $pac->serie, trim($this->getPost('serie')), $pac->cant, $this->getPost('cant'), 'serie');
	   	    
	    if(!$check['error']){
	        //echo $check['art_sn_id'];
	        $art_sn_id = $check['art_sn_id'];
	    }
	    else{
	        return json_encode($check);
	    }
	    
	    //echo $art_sn_id;
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $articolid = $this->getPost('articolid');
	    if($this->getPost("addArticol") == "true"){
	        $gest = new PageGestiune();
			$articolid = $gest->addArticol($this->getPost('denumire'), $this->getPost('um'), $this->getPost('pret'), $this->getPost('pretEuro'), 0, $this->getPost('cod_ext'), $this->getPost('listaid'));
	    }
	    
	    /*
	     if($this->getPost("comanda") == '1'){
	     //echo $pac->comanda. "update comanda";f
	     $comid = $this->updateComenzi("CO", $this->getPost('comandaid'), $articolid, $this->getPost('cant'), 1, $this->getPost('observatii'));
	     }
	     */
	    
	    if( isset($art_det) && count($art_det) > 0 ){
	        //print_r($art_det);
	        foreach($art_det as $art){
	            //echo $art->art_det_id;	  
	            $pac = new DboComenzi_det();
	            $pac->comandaid = $this->getPost('comandaid');
	            $pac->articolid = $art->articolid;
	            $pac->ext_articolid = $art->ext_articolid;
	            $pac->denumire = $art->denumire;
	            $pac->cant = $art->cant * $this->getPost('cant');
	            $pac->pret = $art->pret;
	            $pac->pretEuro = $art->pretEuro;
	            $pac->garantie = $this->getPost('garantie');
	            $pac->save();	            
	        }
	    }
	    else{	      
	        /*
	        $comanda = 0;
	        if ($this->getPost('stoc') > $this->getPost('cant')){
	            //stoc suficient
	            $comanda = 0;
	        }
	        else{
	            if($pac->comanda > 0){
	                //mai este pe comanda, trebuie modificata
	                $comanda = $pac->comanda - $pac->cant + $this->getPost('cant');
	            }
	            else{
	                $comanda = $this->getPost('cant') - $this->getPost('stoc');
	            }
	        }
	        */

	        $old_articolid = $pac->articolid;
	        $pac->comandaid = $this->getPost('comandaid');
	        $pac->articolid = $articolid;
	        $pac->ext_articolid = $this->getPost('ext_articolid');
	        $pac->denumire = $this->getPost('denumire');
	        $pac->cant = $this->getPost('cant');
	        $pac->pret = $this->getPost('pret');
	        $pac->pretEuro = $this->getPost('pretEuro');
	        $pac->garantie = $this->getPost('garantie');
	        $pac->serie = strtoupper(trim($this->getPost('serie')));
	        //$pac->serie_pv = strtoupper(trim($this->getPost('serie_pv')));
			$pac->serie_pv = ($this->getPost('serie')) ? strtoupper(trim($this->getPost('serie'))) : strtoupper(trim($this->getPost('serie_pv')));
	        //$pac->comanda = ($this->getPost('comanda') == '1') ? 1 : 0;
	        $pac->comanda = ($this->getPost('stoc') >= $this->getPost('cant')) ? 0 : 1;//$this->getPost('cant') - $this->getPost('stoc');
	        $pac->observatii = $this->getPost('observatii');
	        $pac->observatii_client = $this->getPost('observatii_client');
	        $pac->art_sn_id = $art_sn_id;
	        $pac->save();
	        //echo $art_sn_id;
	        $comanda_det_id = $pac->comanda_det_id;
	    }
	    
	    
	    DboComenzi::strictFields(false);
	    $st = DboComenzi::finder('status')->findBycomandaid($this->getPost("comandaid"));
	    //echo $status;
	    
	    if($st->status == 1 || $st->status == 2){
	        //comanda este trimisa in miscari, trebuie sa fac update sau insert
            $miscari_det_id = $this->updateMiscari($this->getPost('comandaid'), $pac->miscari_det_id, $comanda_det_id, $articolid, $pac->cant, $pac->serie, $pac->serie_pv, $pac->art_sn_id, $pac->observatii, $pac->isActive);
            //echo $miscari_det_id;
	    }
	    
	    /*
	    $pac->comandaid = $this->getPost('comandaid');
	    $pac->articolid = $articolid;
	    $pac->ext_articolid = $this->getPost('ext_articolid');
	    $pac->denumire = $this->getPost('denumire');
	    $pac->cant = $this->getPost('cant');
	    $pac->pret = $this->getPost('pret');
	    $pac->pretEuro = $this->getPost('pretEuro');
	    $pac->garantie = $this->getPost('garantie');
	    $pac->serie = trim($this->getPost('serie'));
	    $pac->comanda = ($this->getPost('comanda') == '1') ? 1 : 0;
	    $pac->observatii = $this->getPost('observatii');
	    $pac->observatii_client = $this->getPost('observatii_client');
	    $pac->save();
	    */
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    if($old_articolid && $old_articolid != $articolid){
	        $gest = new PageGestiune();
	        $clean_articolid = $gest->CleanUnusedArticol($old_articolid);
	    }

	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['comanda_det_id'] = $pac->comanda_det_id;
	    return json_encode($this->response);
	}
	
	
	protected function updateMiscari($comandaid = 0, $miscari_det_id = 0, $comanda_det_id = 0, $articolid = 0, $cant = 0, $serie = '', $serie_pv = '', $art_sn_id = 0, $observatii = '', $isActive = 1){
	    //echo $cant;
	    DboMiscari_det::strictFields(false);
	    //echo $miscari_det_id;
	    /*
	    if($miscari_det_id == 0){
	       //este nou creat in comenzi, trebuie adaugat in miscari, cu miscare_id    
	    
    	    $sql = "SELECT m.miscari_id FROM miscari m
                        WHERE m.tip_id = '" . $comandaid . "' AND m.tip != 'FS'
                        AND m.isActive = 1";
    	    $misc = DboMiscari::finder()->findBySql($sql);
    	    //echo $sql;
    	    //$miscari_det_id = $misc->miscari_det_id;
    	    $miscari_id = $misc->miscari_id;
	    }
	    */
	    //echo $miscari_det_id;
	    if ($miscari_det_id > 0) {
	        $m = DboMiscari_det::finder()->findBymiscari_det_id($miscari_det_id);
	        $miscari_id = $m->miscari_id;
	    }
	    else {
	        $m = new DboMiscari_det();
	        
	        //este nou creat in comenzi, trebuie adaugat in miscari, cu miscare_id
	        
	        $sql = "SELECT m.miscari_id FROM miscari m
                        WHERE m.tip_id = '" . $comandaid . "' AND m.tip != 'FS'
                        AND m.isActive = 1";
	        $misc = DboMiscari::finder()->findBySql($sql);
	        //echo $sql;
	        //$miscari_det_id = $misc->miscari_det_id;
	        $miscari_id = $misc->miscari_id;
	    }
	    //print_r($m);
	    
	    $art = DboArticole::finder()->findByarticolid($articolid);
	    
	    //$m->miscari_det_id = $miscari_det_id;
	    $old_articol = $m->articolid; 
	    $m->miscari_id = $miscari_id;
	    $m->det_id = $comanda_det_id;
	    $m->articolid = $articolid;
	    $m->ext_articolid = $art->ext_articolid;
	    $m->denumire = stripslashes($art->denumire);
	    $m->serie = strtoupper($serie);
	    $m->serie_pv = strtoupper($serie_pv);
	    $m->art_sn_id = $art_sn_id;
	    $m->comandat = $cant;
	    //$m->pret = $art->pret;
	    //$m->pretEuro = $art->pretEuro;
	    //$m->intrat = 0;
	    $m->observatii = cleanText($observatii);
	    $m->isActive = $isActive;
	    $m->save();
	    $miscari_det_id = $m->miscari_det_id;
	    
	    
	    $sql = "UPDATE comenzi_det SET miscari_det_id = '" . $miscari_det_id . "' WHERE comanda_det_id = '" . $comanda_det_id . "'";
	    $upd = DboMiscari_det::finder()->findBySql($sql);
	    	    	    
	    return $miscari_det_id;
	    
	}
	
	
	protected function deleteDetComenzi()	{
	    
	    
	    $sql = "SELECT c.status, c.comandaid FROM comenzi c 
                LEFT JOIN comenzi_det cd ON c.comandaid = cd.comandaid 
                WHERE cd.comanda_det_id = '" . $this->getPost("comanda_det_id") . "'";
	    $st = DboComenzi::finder()->findBySql($sql);
	    
	    $this->operationPerm(PERM_VANZARI, 'D');
	    $this->userPerm("comenzi", $st->comandaid );
	    
	    DboComenzi_det::strictFields(false);
	    $com = DboComenzi_det::finder()->findBycomanda_det_id($this->getPost("comanda_det_id"));
	    $com->isActive = 0;
	    $com->save();

	    
	    if($st->status > 0){
	        //comanda este trimisa in miscari, trebuie sa fac update sau insert
	        DboMiscari_det::strictFields(false);
	        $sql = "UPDATE miscari_det SET isActive = 0 WHERE det_id = '" . $this->getPost("comanda_det_id") . "'";
	        $misc = DboMiscari_det::finder()->findBySql($sql);
	        //$misc = DboMiscari_det::finder()->findBymiscari_det_id($com->miscari_det_id);
	        //$misc->isActive = 0;
	        //$misc->save();
	    }
	    
	    /*
	    if($com->comanda == 1){
	        //echo $pac->comanda. "update comanda";
	        $comid = $this->updateComenzi("CO", $com->comandaid, $com->articolid, $pac->cant, 0);
	    }
	    */
	    
	    // sterg articolul daca a fost creat si nu mai este utilizat
	    $gest = new PageGestiune();
	    $articolid = $gest->CleanUnusedArticol($com->articolid);
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function saveDataComanda(){
	    
	    DboComenzi::strictFields(false);
	    //$com = DboComenzi::finder()->findBycomandaid($this->getPost('comandaid'));		    
	    //$com->valabil = datefmt($this->getPost('data_livrare'), "Y-m-d");
	    //$com->save();
	    $com = "UPDATE comenzi SET valabil = '" . datefmt($this->getPost('data_livrare'), "Y-m-d") . "' WHERE comandaid = '" . $this->getPost('comandaid') . "'";
	    DboComenzi::finder()->findBySql($com);

	    if ($this->getPost('print_ids')){	        
	        
	        // este selectat din comenzi
	        $ids = explode(',', $this->getPost('print_ids'));
	        $count_ids = count($ids);
	        $validat = false;
	        
	        //exit;
	        // se updateaza toate pv-urile cu 1 apoi se dezactiveaza
	        $com = "UPDATE comenzi_det SET pv = 0 WHERE comandaid = '" . $this->getPost('comandaid') . "'";
	        DboComenzi_det::finder()->findBySql($com);
	        
	        $sql = "UPDATE comenzi_det SET pv = 0 WHERE comandaid = '" . $this->getPost('comandaid') . "'";
	        DboComenzi_det::finder()->findBySql($sql);
	      
	        foreach($ids as $id){
	            DboComenzi_det::strictFields(false);
	            $com_det = DboComenzi_det::finder()->findBycomanda_det_id($id);
	            $com_det->pv = 1;
	            $com_det->save();
	        }	        	    
	    }
	    
	    //salvez si in contracte daca este cazul
	    if($this->getPost('doc_type') == 'contract_service'){
	        //echo "contract_service";
	        DboContracte::strictFields(false);
	        $com = "SELECT contr WHERE comandaid = '" . $this->getPost('comandaid') . "'";
	        DboComenzi::finder()->findBySql($com);
	    }
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	protected function loadGridResultContract(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    //$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 0) ? "AND o.status = '0' " : "";
	    
	    DboContract::strictFields(true);
	    
	    $select = "SELECT COUNT(o.contractid) AS total
				FROM contract o
				WHERE o.clientid = '".$this->getPost('clientid')."' AND o.isActive = 1 ";
	    
	    DboContract::strictFields(true);
	    $fp = DboContract::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "SELECT o.contractid, o.nrcontract, o.tipcontract, a.localitate, a.adresa1, a.adresa2, c.clientid, c.nume AS client, DATE_FORMAT(o.data_contract,'%d.%m.%Y') AS data
		FROM contract o
        LEFT JOIN adrese a ON o.livrare_adresaid = a.adresaid AND a.isClient=1
        LEFT JOIN clienti c ON o.clientid = c.clientid
		WHERE o.clientid = '".$this->getPost('clientid')."' AND o.isActive = 1";
	    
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
	            
	            $data[] = array (
	                'contractid' => $p->contractid,
	                'nrcontract' => $p->nrcontract,
	                'tipcontract' => $p->tipcontract,
	                'data' => $p->data,
	                'client' => $p->client,
	                'localitate' => $p->localitate,
	                'adresa' => $p->adresa1 . " " . $p->adresa2,
	                'clientid' => $p->clientid,
	                //'adresaid' => $p->adresaid,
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
	
	
	
	/*
	 *
	 * END COMENZI
	 *
	 */
	
	/*
	 * 
	 * OFERTE
	 * 
	 */
	protected function loadGridOferte(){
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 0) ? "AND o.status = '0' " : "";
		
		DboSolicitari::strictFields(true);

		$select = "SELECT COUNT(o.ofertaid)AS total
				FROM oferte o, adrese a, clienti c
				WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid AND a.isClient=1 " . $finalizate . "AND o.isActive = 1 ";
			
		DboOferte::strictFields(true);
		$fp = DboOferte::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT o.*, a.*, c.*, c.nume AS client, DATE_FORMAT(o.data,'%d.%m.%Y') AS data
		FROM oferte o, adrese a, clienti c
		WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid AND a.isClient=1 " . $finalizate . "AND o.isActive = 1";
	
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
	
				$data[] = array (
						'ofertaid' => $p->ofertaid,						
						'data' => $p->data,						
						'client' => $p->client,
						'localitate' => $p->localitate,
						'adresa' => $p->adresa1,
				        'solicitare' => cleanText($p->solicitare),//$p->solicitare,
						'valoare' => $p->valoare,
						'clientid' => $p->clientid,
						'adresaid' => $p->adresaid,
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
	
	
	protected function getOferta(){
		$ofertaid = ($this->getPost('ofertaid'));
	
		if ($ofertaid != null) {
			DboOferte::strictFields(true);
			$str_sql = "SELECT o.*, DATE_FORMAT(o.data, '%d.%m.%Y') AS data, DATE_FORMAT(o.valabil, '%d.%m.%Y') AS valabil, c.nume AS numeclient
						FROM oferte o
						LEFT JOIN clienti c ON o.clientid = c.clientid
						LEFT JOIN adrese a ON o.adresaid = a.adresaid
						WHERE o.ofertaid = '" . $ofertaid . "'";

			$pac = DboOferte::finder()->findBySQL($str_sql);
	
			DboAdrese::strictFields(true);
			$p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
	
			if (!empty($p)) {
				$this->response['date'] = $p;
			}
	
			$this->response['rows'] = $pac;
		}
		else {
			$this->response['success'] = FALSE;
		}
		return json_encode($this->response);
	
	}
	
	
	protected function saveOferta(){
		// validez prima data drepturile pe CRUD
		DboOferte::strictFields(false);
		//$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		if ($this->getPost("ofertaid")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboOferte::finder()->findByofertaid($this->getPost("ofertaid"));
		}
		else {
			//$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboOferte();
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('clientid','adresaid','angajatid','data'));//
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
	
		$pac->angajatid = $this->getPost('angajatid');
		$pac->clientid = $this->getPost('clientid');
		$pac->adresaid = $this->getPost('adresaid');
		$pac->livrare_adresaid = $this->getPost('livrare_adresaid');
		$pac->data = datefmt($this->getPost('data'), "Y-m-d");		
		$pac->valabil = datefmt($this->getPost('valabil'), "Y-m-d");
		$pac->solicitare = $this->getPost('solicitare');
		$pac->valoare = $this->getPost('valoare');
		$pac->status = $this->getPost('status');
		$pac->isActive = 1;
	
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['ofertaid'] = $pac->ofertaid;
		return json_encode($this->response);
	}
	
	
	protected function deleteOferta()	{
		//$this->operationPerm(PERM_FISASERVICE, 'D');
		//$this->userPerm( $this->getPost("serviceid") );
	
		DboOferte::strictFields(false);
		$pac = DboOferte::finder()->findByofertaid($this->getPost("ofertaid"));
		$pac->isActive = 0;
		$pac->save();
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}
	
	
	/*** detalii oferta ****/
	
	protected function loadGridDetOferte(){
	
		$ofertaid = $this->getPost('ofertaid');
	
		$draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
		$orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
		$orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
		$orderType = $_POST['order'][0]['dir']; // ASC or DESC
		$start = $this->getPost('start'); //Paging first record indicator.
		$length = $this->getPost('length'); //Number of records that the table can display in the current draw
	
		$select = "SELECT count(DISTINCT(od.of_det_id)) as total
				FROM oferte_det od
				LEFT JOIN articole a ON od.of_articolid = a.articolid
				WHERE od.isActive = 1 AND od.ofertaid = '" . $ofertaid ."'";
		//echo $select;
	
		DboOferte_det::strictFields(true);
		$fp = DboOferte_det::finder()->findBySql($select);
		$recordsTotal = $fp->total;
	
		$select = "SELECT od.*, a.*
				FROM oferte_det od
				LEFT JOIN articole a ON od.of_articolid = a.articolid
				WHERE od.isActive = 1 AND od.ofertaid = '" . $ofertaid ."'";
	
	
	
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
	
	
			$fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
			$recordsFiltered = count($fp);
	
			/* SQL Query for search with limit and orderBy clauses*/
			$sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
		}
		/* END SEARCH */
		else {
			$sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
			$recordsFiltered = $recordsTotal;
		}
	
		$fp = DboOferte_det::finder()->findAllBySql($sql);
		$data = array();
	
	
		if( count($fp) > 0 ){
				
			
			foreach($fp as $p){
	
			    $of_denumire = ($p->of_comanda == 1) ? '<span style="color:red;">'.cleanText($p->of_denumire).'</span>' : $p->of_denumire;
	
				$data[] = array (
						'of_det_id' => $p->of_det_id,
						'of_articolid' => $p->of_articolid,
						'of_denumire' => $of_denumire,
						'of_cant' => $p->of_cant,
						'of_pret' => number_format($p->of_pret, 2),
						'of_pretEuro' => number_format($p->of_pretEuro, 2),						
						'of_garantie' => $p->of_garantie,
						'of_comanda' => $p->of_comanda,
				        'of_observatii' => cleanText($p->of_observatii),
				        'denumire' => cleanText($p->of_denumire),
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
	
	
	protected function saveDetOferte(){
		
		$tot_comp = 0;
		
		// validez prima data drepturile pe CRUD
		DboOferte_det::strictFields(false);
		if ($this->getPost("of_det_id")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboOferte_det::finder()->findByof_det_id($this->getPost("of_det_id"));
		}
		else {
			//$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboOferte_det();
			DboArt_det::strictFields(true);
			$comp = DboArt_det::finder()->findBySQL("SELECT count(art_det_id) AS total FROM art_det WHERE art_det_parent = '".$this->getPost('of_articolid')."'");
			$tot_comp = $comp->total;
			//echo $tot_comp;
		}
	
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
	
		$this->valid->filled_out(array('of_articolid','of_cant'));
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
			
		$pac->ofertaid = $this->getPost('ofertaid');
		$pac->of_articolid = $this->getPost('of_articolid');
		$pac->of_ext_articolid = $this->getPost('of_ext_articolid');;
		$pac->of_parent = $this->getPost('of_parent');
		$pac->of_denumire = $this->getPost('of_denumire');
		$pac->of_cant = $this->getPost('of_cant');
		$pac->of_pret = $this->getPost('of_pret');
		$pac->of_pretEuro = $this->getPost('of_pretEuro');
		$pac->of_garantie = $this->getPost('of_garantie');
		$pac->of_comanda = $this->getPost('of_comanda');
		$pac->of_observatii = $this->getPost('of_observatii');
		$pac->save();
		
		if ($tot_comp > 0) $this->saveCompDetOferte($this->getPost('of_articolid'), $this->getPost('ofertaid'));
	
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['of_det_id'] = $pac->of_det_id;
		return json_encode($this->response);
	}
	
	
	protected function deleteDetOferte()	{
	    //$this->operationPerm(PERM_FISASERVICE, 'D');
	    //$this->userPerm( $this->getPost("det_serviceid") );
	    
	    DboOferte_det::strictFields(false);
	    $pac = DboOferte_det::finder()->findByof_det_id($this->getPost("of_det_id"));
	    $pac->isActive = 0;
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	/*
	 * 
	 * END OFERTE
	 * 
	 */
	
	
	protected function saveCompDetOferte($articolid, $ofertaid){		
		
		$data = array();
		// caut compunerea lui
		DboArticole::strictFields(true);
		$str_sql = "select ad.art_det_id, a.articolid, a.ext_articolid, a.denumire, ad.art_det_pret, ad.art_det_cant, ad.art_det_pretEuro
					FROM articole a
					LEFT JOIN art_det ad ON ad.art_det_child = a.articolid
					WHERE ad.art_det_parent = '".$articolid."'";
		$comp = DboArticole::finder()->findAllBySQL($str_sql);

		
		if (count($comp) > 0){
			foreach($comp as $p){
				$pac = new DboOferte_det();
				$pac->ofertaid = $ofertaid;
				$pac->of_articolid = $p->articolid;
				$pac->of_ext_articolid = $p->ext_articolid;
				$pac->of_parent = $articolid;
				$pac->of_denumire = $p->denumire;
				$pac->of_cant = $p->art_det_cant;
				$pac->of_pret = $p->art_det_pret;
				$pac->of_pretEuro = $p->art_det_pretEuro;				
				$pac->save();
				/*
				$data[] = array (
						'art_det_id' => $p->art_det_id,
						'art_det_child' => $p->articolid,
						'art_det_ext_articolid' => $p->ext_articolid,
						'art_det_denumire' => $p->denumire,
						'art_det_pret' => number_format($p->art_det_pret, 2),
						'art_det_cant' => $p->art_det_cant,
						'art_det_pretEuro' => number_format($p->art_det_pretEuro, 2),
				);
				*/
			}
		};
	}
	
	
	public function exportFactura(){
	    
	    $comandaid = $this->getPost('comandaid');
	    
	    //ClosedMiscare($comandaid)
	    if (!$this->ClosedMiscare( $this->getPost("comandaid") )) {
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = "Nu puteti factura o comanda fara o miscare miscare inchisa.";
	        return json_encode($this->response);
	    }
	    
	    DboComenzi::strictFields(true);
	    $s = DboComenzi::finder()->findBycomandaid($comandaid);
	    
	    DboSetari::strictFields(true);
	    $a = DboSetari::finder()->findByset_name('company');
	    $fur = json_decode(stripslashes($a->set_option), true);
	    
	    DboClienti::strictFields(true);
	    $str_sql = "SELECT c.*, a.*
			 FROM clienti c, adrese a WHERE c.clientid = '" . $s->clientid . "'
			 AND a.clientid = c.clientid AND a.sediu = 1 AND c.isActive = 1 AND a.isClient=1";
	    $cli = DboClienti::finder()->findBySQL($str_sql);
	    $cif = str_replace("RO", "", $fur["cf"]);
	    
	    // factura pe Halmadent
	    $select = "SELECT cd.*, a.*, cd.pret AS pRon, cd.pretEuro AS pEuro, cd.serie_pv AS sn, cd.cant AS cantitate
				FROM comenzi_det cd
				LEFT JOIN articole a ON cd.articolid = a.articolid
				WHERE cd.isActive = 1 AND cd.comandaid = '" . $comandaid ."' AND a.ext_articolid NOT LIKE '5%'";
	    $det = DboComenzi::finder()->findAllBySql($select);
	    $i = 1;
	    $cont = array();

	    $tot_fact = 0;
	    $tot_factTVA = 0;
	    $tot_factFTVA = 0;
	    
	    if( count($det) > 0 ){
	        foreach($det as $p){
	            //echo floatval($p->det_pretEuro) .";";
	            $pret = ($p->pEuro != 0) ? $this->getRep('global','CursEuro') * $p->pEuro : $p->pRon;
	            //echo $pret . ";";
	            $pret_fTVA = $pret / 1.21;
	            $val_fTVA = $pret_fTVA * $p->cantitate;
	            
	            $continut[] = array(
	                "Linie" => array(
	                    "LinieNrCrt" => $i,
						"Gestiune" => "MEDISERVIS",
	                    //"Activitate" => "Nedefinit",
	                    "Descriere" => cleanText($p->denumire),
	                    "CodArticolFurnizor" => $p->ext_articolid,
	                    "CodArticolClient" => $p->ext_articolid,
	                    "CodBare" => "",
	                    "InformatiiSuplimentare" => $p->sn,
	                    "UM" => "buc",
	                    "Cantitate" => number_format($p->cantitate, 3, '.', ''),
	                    "Pret" => number_format($pret_fTVA, 2, '.', ''),
	                    "Valoare" => number_format($val_fTVA, 2, '.', ''),
	                    "ProcTVA" => "21",
	                    "TVA" => number_format($val_fTVA * 21 /100, 2, '.', '')
	                )
	            );
	            $tot_factFTVA += $val_fTVA;
	            $tot_factTVA += $val_fTVA * 21 /100;
	            $tot_fact += $pret * $p->cantitate;//$tot_factFTVA + $tot_factTVA;
	            $i++;
	        }
	    };
	    
	    $factura_array = array();
	    
	    $factura_array = array(
	        "Factura" => array(
	            "Antet" => array(
	                "FurnizorNume" => $fur["numefirma"],
	                "FurnizorCIF" => $cif,
	                "FurnizorNrRegCom" => $fur["reg"],
	                "FurnizorCapital" => "200",
	                "FurnizorAdresa" => $fur["adresa"]. " " .$fur["localitate"] . " " . $fur["judet"],
	                "FurnizorBanca" => $fur["banca"],
	                "FurnizorIBAN" => $fur["cont"],
	                "FurnizorInformatiiSuplimentare" => "",
	                "ClientNume" => $cli->nume,
	                "ClientInformatiiSuplimentare" => "",
	                "ClientCIF" => $cli->cif,
	                "ClientNrRegCom" => $cli->regcom,
	                "ClientAdresa" => $cli->adresa1 . " " . $cli->localitate . " " . $cli->judet,
	                "ClientBanca" => "",
	                "ClientIBAN" => "",
	                "FacturaNumar" => "",
	                "FacturaData" => date('d.m.Y'),
	                "FacturaScadenta" => date('d.m.Y'),
	                "FacturaTaxareInversa" => "Nu",
	                "FacturaTVAIncasare" => "Nu",
	                "FacturaInformatiiSuplimentare" => "CO" . $s->comandaid,
	                "FacturaMoneda" => "RON",
	                "FacturaCotaTVA" => "21",
	                "FacturaGreutate" => "0.000",
	            ),
	            "Detalii" => array(
	                "Continut" => $continut
	            ),
	            "Sumar" => array(
	                "TotalValoare" => number_format($tot_factFTVA, 2, '.', ''),
	                "TotalTVA" => number_format($tot_factTVA, 2, '.', ''),
	                "Total" => number_format($tot_fact, 2, '.', ''),
	            ),
	            "Observatii" => array(
	                "txtObservatii" => "",
	                "SoldClient" => "",
	                "ModalitatePlata" => "",
	            )
	        )
	    );
	    
	    $xml_factura = new SimpleXMLElement("<?xml version=\"1.0\" encoding=\"UTF-8\"?><Facturi></Facturi>");	    
	    //function call to convert array to xml
	    array_to_xml($factura_array, $xml_factura);	    
	    //saving generated xml file
	    $xml_file = $xml_factura->asXML(SAGA_IMPORT . "F_".$cif."_CO".$s->comandaid."_".date('d-m-Y').".xml");
	    
	    
	    
	    
	    //factura pt Distribution
	    $select = "SELECT cd.*, a.*, cd.pret AS pRon, cd.pretEuro AS pEuro, cd.serie_pv AS sn, cd.cant AS cantitate
				FROM comenzi_det cd
				LEFT JOIN articole a ON cd.articolid = a.articolid
				WHERE cd.isActive = 1 AND cd.comandaid = '" . $comandaid ."' AND a.ext_articolid LIKE '5%'";
	    $det = DboComenzi::finder()->findAllBySql($select);
	    $i = 1;
	    $cont = array();
	    
	    $tot_fact = 0;
	    $tot_factTVA = 0;
	    $tot_factFTVA = 0;
	    
	    if( count($det) > 0 ){
	        foreach($det as $p){
	            //echo floatval($p->det_pretEuro) .";";
	            $pret = ($p->pEuro != 0) ? $this->getRep('global','CursEuro') * $p->pEuro : $p->pRon;
	            //echo $pret . ";";
	            $pret_fTVA = $pret / 1.21;
	            $val_fTVA = $pret_fTVA * $p->cantitate;
	            
	            $continut_dist[] = array(
	                "Linie" => array(
	                    "LinieNrCrt" => $i,
	                    //"Gestiune" => "MEDISERVIS",
	                    //"Activitate" => "Nedefinit",
	                    "Descriere" => cleanText($p->denumire),
	                    "CodArticolFurnizor" => $p->ext_articolid,
	                    "CodArticolClient" => $p->ext_articolid,
	                    "CodBare" => "",
	                    "InformatiiSuplimentare" => $p->sn,
	                    "UM" => "buc",
	                    "Cantitate" => number_format($p->cantitate, 3, '.', ''),
	                    "Pret" => number_format($pret_fTVA, 2, '.', ''),
	                    "Valoare" => number_format($val_fTVA, 2, '.', ''),
	                    "ProcTVA" => "21",
	                    "TVA" => number_format($val_fTVA * 21 /100, 2, '.', '')
	                )
	            );
	            $tot_factFTVA += $val_fTVA;
	            $tot_factTVA += $val_fTVA * 21 /100;
	            $tot_fact += $pret * $p->cantitate;//$tot_factFTVA + $tot_factTVA;
	            $i++;
	        }
	    };
	    
	    $factura_dist_array = array();
	    
	    $factura_dist_array = array(
	        "Factura" => array(
	            "Antet" => array(
	                "FurnizorNume" => 'SC HALMADENT DISTRIBUTION SRL',
	                "FurnizorCIF" => '28068472',
	                "FurnizorNrRegCom" => 'J08/215/2011',
	                "FurnizorCapital" => "200",
	                "FurnizorAdresa" => $fur["adresa"]. " " .$fur["localitate"] . " " . $fur["judet"],
	                "FurnizorBanca" => 'ING BANK ROMANIA',
	                "FurnizorIBAN" => 'RO03INGB0000999908821455',
	                "FurnizorInformatiiSuplimentare" => "",
	                "ClientNume" => $cli->nume,
	                "ClientInformatiiSuplimentare" => "",
	                "ClientCIF" => $cli->cif,
	                "ClientNrRegCom" => $cli->regcom,
	                "ClientAdresa" => $cli->adresa1 . " " . $cli->localitate . " " . $cli->judet,
	                "ClientBanca" => "",
	                "ClientIBAN" => "",
	                "FacturaNumar" => "",
	                "FacturaData" => date('d.m.Y'),
	                "FacturaScadenta" => date('d.m.Y'),
	                "FacturaTaxareInversa" => "Nu",
	                "FacturaTVAIncasare" => "Nu",
	                "FacturaInformatiiSuplimentare" => "CO" . $s->comandaid,
	                "FacturaMoneda" => "RON",
	                "FacturaCotaTVA" => "21",
	                "FacturaGreutate" => "0.000",
	            ),
	            "Detalii" => array(
	                "Continut" => $continut_dist
	            ),
	            "Sumar" => array(
	                "TotalValoare" => number_format($tot_factFTVA, 2, '.', ''),
	                "TotalTVA" => number_format($tot_factTVA, 2, '.', ''),
	                "Total" => number_format($tot_fact, 2, '.', ''),
	            ),
	            "Observatii" => array(
	                "txtObservatii" => "",
	                "SoldClient" => "",
	                "ModalitatePlata" => "",
	            )
	        )
	    );
	    
	    $xml_factura_dist = new SimpleXMLElement("<?xml version=\"1.0\" encoding=\"UTF-8\"?><Facturi></Facturi>");
	    //function call to convert array to xml
	    array_to_xml($factura_dist_array, $xml_factura_dist);
	    //saving generated xml file
	    $xml_file_dist = $xml_factura_dist->asXML(SAGA_IMPORT . "F_28068472_CO".$s->comandaid."_".date('d-m-Y').".xml");
	    
	    
	    if($xml_file){
	        $err = false;	        
	        DboComenzi::strictFields(false);
	        $com = DboComenzi::finder()->findBySql("UPDATE comenzi SET status = '3', finalizat = '".date('Y-m-d')."', finalizat_angajatid = '" . $this->getRep('user','UserID') . "', valoare = '" . $tot_fact . "', data_factura = '".date('Y-m-d H:i')."' WHERE comandaid = '" . $this->getPost("comandaid") . "'");
	        //DboMiscari::strictFields(false);
	        //$com = DboMiscari::finder()->findBySql("UPDATE miscari SET status = '1' WHERE tip_id = '" . $this->getPost("comandaid") . "' AND tip = 'CO'");

	    }else{
	        $err = true;
	    }
	    
	    
	    
	    
	    
	    
	    $this->response['err'] = $err;
	    $this->response['msg'] = "Eroare la generarea facturii";
	    return json_encode($this->response);
	}
	
	
	/*
	 * 
	 * 
	 * CONTACTE.
	 * 
	 * 
	 */
	
	protected function loadGridContacte(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    //DboComenzi::strictFields(true);
	    
	    $select = "SELECT COUNT(o.contactid) AS total
				FROM contacte o, adrese a, clienti c
				WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid AND a.isClient=1 AND o.isActive = 1 ";
	    
	    DboContacte::strictFields(true);
	    $fp = DboContacte::finder()->findBySql($select);
	    $recordsTotal = $fp->total;	    
	    
	    $select = "SELECT o.*, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, c.*, c.nume AS client, 
                   DATE_FORMAT(o.data_contact,'%d.%m.%Y') AS data_contact, DATE_FORMAT(o.data_solutionare,'%d.%m.%Y') AS data_solutionare
            	   FROM contacte o, adrese a, clienti c
            	   WHERE a.adresaid = o.adresaid AND c.clientid = o.clientid AND a.isClient=1 AND o.isActive = 1";
	    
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
	        
	        
	        $fp = DboContacte::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboContacte::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            $init = '';
	            if ($p->initiat == 1) $init = '<span class="icon-action-undo font-green large-icons with-tip status" title="Initiat de client"></span>';
	            if ($p->initiat == 2) $init = '<span class="icon-action-redo font-red large-icons with-tip status" title="Initiat de agent"></span>';
	            
	            $mod = '';
	            if ($p->modalitate == 1) $mod = '<span class="icon-call-end font-blue large-icons with-tip status" title="telefonic"></span>';
	            if ($p->modalitate == 2) $mod = '<span class="icon-user font-blue large-icons with-tip status" title="vizita agent"></span>';
	            if ($p->modalitate == 3) $mod = '<span class="icon-envelope font-blue large-icons with-tip status" title="email"></span>';
	            if ($p->modalitate == 4) $mod = '<span class="icon-share font-blue large-icons with-tip status" title="altele"></span>';	            
	            
	            $sol = '';
	            if($p->solutionare==1) $sol="generare oferta";
	            if($p->solutionare==2) $sol="vizita agent";
	            if($p->solutionare==3) $sol="comanda";
	            if($p->solutionare==4) $sol="revenire";
	            
	            $stat = '';
	            if($p->status == 1) $stat = '<span class="icon-clock font-blue large-icons with-tip status" title="in lucru"></span>';
	            if($p->status == 2) $stat = '<span class="icon-check font-green large-icons with-tip status" title="finalizat"></span>';
	            if($p->status == 3) $stat = '<span class="icon-refresh font-red large-icons with-tip status" title="revenire"></span>';

	            $data[] = array (
	                'contactid' => $p->contactid,
	                'data_contact' => $p->data_contact,
	                'init' => $mod . $init,
	                'stat' => $stat,	                
	                'client' => $p->nume,
	                'localitate' => $p->localitate,
	                'adresa' => $p->adresa,
	                'detalii' => cleanText($p->detalii),
	                'solutionare' => $sol,//$p->solicitare,
	                'data_solutionare' => $p->data_solutionare 	                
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
	
	
	protected function getContact(){
	    $contactid = ($this->getPost('contactid'));
	    $date = array();
	    
	    if ($contactid != null) {
	        DboComenzi::strictFields(true);
	        $str_sql = "SELECT o.*, DATE_FORMAT(o.data_contact, '%d.%m.%Y') AS data_contact, DATE_FORMAT(o.data_solutionare, '%d.%m.%Y') AS data_solutionare,
                        c.nume AS numeclient
						FROM contacte o
						LEFT JOIN clienti c ON o.clientid = c.clientid
						LEFT JOIN adrese a ON o.adresaid = a.adresaid
						WHERE o.contactid = '" . $contactid . "'";
	        
	        $pac = DboComenzi::finder()->findBySQL($str_sql);
	        
	        DboAdrese::strictFields(true);
	        $p = DboAdrese::finder(array('adresaid' => 'adresaid', 'adresa1' => 'adresa', 'sediu' => 'sediu' ))->findAll("clientid = '?' AND isActive=1 AND isClient=1 ORDER BY sediu DESC, adresa1 ASC", $pac->clientid);
	        
	        if (!empty($p)) {
	            $date = cleanText($p);
	            //$date = $p;
	        }
	        $this->response['date'] = cleanText($date);
	        $this->response['rows'] = cleanText($pac);
	    }
	    else {
	        $this->response['success'] = FALSE;
	    }
	    return json_encode($this->response);
	    
	}
	
	
	protected function saveContacte(){
	    // validez prima data drepturile pe CRUD
	    DboContacte::strictFields(false);
	    //$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
	    if ($this->getPost("contactid")) {
	        //$this->userPerm( $this->getPost("serviceid") );
	        //$this->operationPerm(PERM_FISASERVICE, 'U');
	        $pac = DboContacte::finder()->findBycontactid($this->getPost("contactid"));
	    }
	    else {
	        //$this->operationPerm(PERM_VANZARI, 'C');
	        $pac = new DboContacte();
	    }
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('clientid','adresaid','initiat','modalitate','detalii'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    $pac->angajatIn = $this->getRep('user','UserID');
	    $pac->angajatOut = $this->getPost('angajatOut');
	    $pac->data_contact = datefmt($this->getPost('data_contact'), "Y-m-d");		;	    
	    $pac->clientid = $this->getPost('clientid');
	    $pac->adresaid = $this->getPost('adresaid');	    
	    $pac->initiat = $this->getPost('initiat');	    
	    $pac->modalitate = $this->getPost('modalitate');
	    $pac->canal_marketing = $this->getPost('canal_marketing');	    
	    $pac->canal_marketing_det = $this->getPost('canal_marketing_det');	    
	    $pac->detalii = $this->getPost('detalii');	    
	    $pac->solutionare = $this->getPost('solutionare');
	    $pac->data_solutionare = datefmt($this->getPost('data_solutionare'), "Y-m-d");		;
	    $pac->status = $this->getPost('status');	    
	    $pac->isActive = 1;
	    
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['contactid'] = $pac->contactid;
	    return json_encode($this->response);
	}
	
	
	protected function deleteContacte()	{
	    //$this->operationPerm(PERM_VANZARI, 'D');
	    //$this->userPerm( $this->getPost("contactid") );
	    
	    DboContacte::strictFields(false);
	    $pac = DboContacte::finder()->findBycontactid($this->getPost("contactid"));
	    $pac->isActive = 0;
	    $pac->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Operatiune reusita !";
	    return json_encode($this->response);
	}
	
	
	
	public function loadgridSMS(){	    
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    
	    $select = "SELECT count(UpdatedInDB) AS total FROM " . SMS_DB_NAME . ".inbox";

	    DboComenzi_det::strictFields(true);
	    $fp = DboComenzi_det::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    //$select = "SELECT DATE_FORMAT(i.ReceivingDateTime,'%d.%m.%Y %H:%i') AS data, i.TextDecoded AS mesaj, i.SenderNumber AS telefon, c.nume AS client
	    //$select = "SELECT i.ReceivingDateTime AS data, i.TextDecoded AS mesaj, i.SenderNumber AS telefon, c.nume AS client
	    $select = "SELECT i.ReceivingDateTime AS data, GROUP_CONCAT(i.TextDecoded SEPARATOR ', ') AS mesaj, i.SenderNumber AS telefon, c.nume AS client
				FROM " . SMS_DB_NAME . ".inbox i 
				LEFT JOIN " . DB_NAME . ".clienti c ON c.telefonM = TRIM(LEADING '+4' FROM i.SenderNumber ) GROUP BY i.SenderNumber, c.clientid";
	    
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
	        //$where = "WHERE ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    
	    $fp = DboComenzi_det::finder()->findAllBySql($sql);
	    $data = array();
	    
	    
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            $data[] = array (
	                'data' => $p->data,
	                'client' => $p->client,
	                'telefon' => $p->telefon,
	                'mesaj' => $p->mesaj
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
	
	
	
	/*
	 * 
	 * 
	 * 
	 * 
	 * 
	 * 
	 */
	
	protected function importIesiriSaga(){
	    
	    $msg = "";
	    
	    /*
	    $update_furnizori = json_decode($this->importFurnizoriSaga());
	    if ($update_furnizori){
	        //$this->response['err'] = FALSE;
	        //$this->response['import_count'] = "Au fost importati " . $tot . " furnizori.";
	        //return json_encode($this->response);
	        $msg = "Au fost importati " . $update_furnizori->import_count . " furnizori.<br>";
	    }
	    //$msg = $update_furnizori->import_count;
	    
	    $update = json_decode($this->importArticoleSaga());
	    if ($update){
	        //$this->response['err'] = FALSE;
	        //$this->response['import_count'] = "Au fost importate " . $tot . " articole.";//$tot;
	        //return json_encode($this->response);
	        $msg .= "Au fost importate " . $update->import_count . " articole.";
	    }
	    */
	    
	    DboComenzi::strictFields(true);
	    $str_sql1 = "SELECT MAX(CAST(factura AS UNSIGNED)) AS max_fact_saga FROM comenzi WHERE isActive = 1";	
	    $art1 = DboComenzi::finder()->findBySQL($str_sql1);
	    //echo $art->max_fact_saga;
	    $max_factura_lei1 =  $art1->max_fact_saga;//
	    
	    //saga1 iesiri 	    
	    $sel_SAGA1 = "SELECT i.NR_IESIRE, i.INF_SUPLM, i.DATA FROM IESIRI i
                    WHERE i.NR_IESIRE > '".$max_factura_lei1."' AND i.INF_SUPLM LIKE 'CO%' AND i.VALIDAT = 'V' ORDER BY i.NR_IESIRE asc";

	    $saga1 = new Saga(SAGA_HOST1);
	    $sp1 = $saga1->getSaga($sel_SAGA1, false);
	    //echo $max_factura_lei1;
	    $tot = count( (array)$sp1 );
	    //print_r($sp1);
	    //exit;
	    if( count( (array)$sp1 ) > 0 ){	        
	        foreach ($sp1 as $p){
	            $comandaid = substr($p->inf_suplm, 2);
	            $tip = substr($p->inf_suplm, 0, 2);
	            //echo $tip . "-" . $comandaid . "<br>";	            
	            $sql = "UPDATE comenzi SET factura = '" . $p->nr_iesire . "', data_factura = '" . $p->data ."' WHERE tip = '" . $tip . "' AND comandaid = '" . $comandaid. "'";	            
	            $art = DboComenzi::finder()->findBySql($sql);
	        }
	    };
	    //echo $tot;
	    
	    //saga2 service
	    DboService::strictFields(true);
	    $str_sql2 = "SELECT MAX(CAST(factura_serv AS UNSIGNED)) AS max_fact_saga FROM service WHERE isActive = 1";
	    $art2 = DboService::finder()->findBySQL($str_sql2);
	    //echo $art->max_fact_saga;
	    $max_factura_lei2 =  $art2->max_fact_saga;//
	    
	    $sel_SAGA2 = "SELECT i.NR_IESIRE, i.INF_SUPLM, i.DATA FROM IESIRI i
                    WHERE i.NR_IESIRE > '".$max_factura_lei2."' AND i.INF_SUPLM LIKE 'FS%' AND i.VALIDAT = 'V' ORDER BY i.NR_IESIRE asc";
	    
	    $saga2 = new Saga(SAGA_HOST1);
	    $sp2 = $saga2->getSaga($sel_SAGA1, false);
	    //print_r($sp1);	    
	    
	    $tot += count( (array)$sp2 );	    
	    
	    if( count( (array)$sp2 ) > 0 ){	        
	        foreach ($sp2 as $p){
	            $comandaid = substr($p->inf_suplm, 2);
	            $tip = substr($p->inf_suplm, 0, 2);
	            //echo $tip . "-" . $comandaid . "<br>";
	            
	            //$sql = "UPDATE service SET factura_serv = '" . $p->nr_iesire . "' WHERE serviceid = '" . $comandaid. "'";
	            $art = DboService::finder()->findBySql($sql);
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['import_count'] = "Au fost sincronizate " . $tot . " facturi.";
	    return json_encode($this->response);	    
	}
	
	
	/*
	 *
	 *
	 * IMAGINI
	 *
	 */
	
	public function FileUpload() {
	    
	    $this->operationPerm(PERM_FISASERVICE, 'U');
	    //$this->userPerm( $this->getPost('lucrareid') );
	    
	    $comandaid = $this->getPost('comandaid');
	    //$path_lucrare = ($serviceid) ? '/lucrari/' . $lucrareid . '/' : '';
	    $upload_dir = UPLOAD_PATH . '/comenzi/' . $comandaid . '/';
	    $upload_url = UPLOAD_PATH . '/comenzi/' . $comandaid . '/';
	    
	    $options = array(
	        'param_name' => 'files',
	        'max_file_size' => 200 * 1024 * 1024,// ,
	        'upload_dir' => $upload_dir,
	        'upload_url' => $upload_url,
	        'image_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx)$/i',
	        'accept_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx|rar|zip|avi|mp4|json)$/i',
	        'image_versions' => array(
	            '' => array(
	                // Automatically rotate images based on EXIF meta data:
	                'auto_orient' => true
	            ),
	            'thumbnail' => array(
	                'crop' => true,
	                'max_width' => 240,
	                'max_height' => 240
	            )
	        )
	        
	    );
	    
	    if ($comandaid) {
	        $upload_handler = new CustomUploadHandlerComanda($options);
	    }
	    else {
	        $this->response['err'] = FALSE;
	        $this->response['msg'] = "Nici o comanda selectata";
	        return json_encode($this->response);
	    }
	    
	    //print_r($upload_handler);
	    //echo $upload_url = WEB_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid; 		;//APP_PATH . UPLOAD_PATH . $clientid . '/' . $lucrareid;
	}
	
	
	protected function uploadCamFile(){
	    
	    $serviceid = $this->getPost('serviceid');
	    $upload_dir = UPLOAD_PATH . '/fise_service/' . $serviceid . '/';
	    $upload_url = UPLOAD_PATH . '/fise_service/' . $serviceid . '/';
	    
	    $rawData = $_POST['imgBase64'];
	    //echo "<img src='".$rawData."' />"; // Show photo
	    
	    list($type, $rawData) = explode(';', $rawData);
	    list(, $rawData)      = explode(',', $rawData);
	    $unencoded = base64_decode($rawData);
	    
	    $filename = date('Ymd_His') . '.jpg'; // Set a filename
	    
	    if (!file_exists($upload_dir)) {
	        mkdir($upload_dir, 0777, true);
	    }
	    
	    file_put_contents($upload_dir . "/" . $filename, base64_decode($rawData)); // Save photo to folder
	    
	    DboImage::strictFields(false);
	    $img = new DboImage;
	    $img->clientid = $this->getPost("clientid");
	    $img->lucrareid = $this->getPost("serviceid");
	    $img->type = "fise_service";
	    $img->image_date = date('Y-m-d');
	    $img->image_name = $filename;
	    $img->image_type = pathinfo($filename, PATHINFO_EXTENSION);//$type;
	    $img->image_tags = 'initial';
	    $img->image_path =  $upload_dir . $filename;//$this->get_download_url($file->name);
	    $img->image_thumb = $upload_url . $filename;
	    $img->save();
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "";
	    return json_encode($this->response);
	}	
	
	public function outputAlbumFeed()	{

	    $comandaid = $this->getPost('comandaid');
	    
	    if (!$comandaid) return;
	    
	    DboImage::strictFields(true);
	    $sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $comandaid . "' AND type = 'comenzi' ORDER BY image_date ASC";
	    $p = DboImage::finder()->findAllBySql($sql);
	    
	    if (!$p)	{
	        echo "Nici o imagine adaugata.";
	        return;
	    }
	    else {
	        echo "<ul class='albums'>\n";
	        for($i=0; $i<count($p); $i++){
	            
	            //$imageType = explode('/', $p[$i]->image_type);
	            $imageName = explode('.', $p[$i]->image_name);
	            $ext = pathinfo($p[$i]->image_name, PATHINFO_EXTENSION);
	            //echo $ext;
	            $imageUrl = WEB_PATH . '/' . $p[$i]->image_path;
	            $imageID = $p[$i]->image_id;
	            $imageThumb = WEB_PATH . '/' . $p[$i]->image_thumb;
	            
	            if ( in_array( $ext, array('pdf','doc','docx','xls','xlsx','zip','rar') ) ) {
	                ?>
		    		<li class="albums" id="<?php echo $imageID;?>">
	            		<a class="" href="<?php echo $imageUrl;?>" target="_blank" rel="2">
	            			<div class="image_wrapper">
			            		<div class="file_icon <?php echo $ext; ?>"></div>
			            		<div class="img_title"><?php echo $p[$i]->image_name;?></div>
			            	</div>
	            		</a>		            		            
			            <div class="pic_menu">			            	
			            	<!-- <div id="pic_edit" class="pic_button"><span class="icon-call-end font-white" onClicks="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></span></div> -->
    						<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" target="blank" title="Descarca imagine"><span class="icon-arrow-down font-white" title="Descarca imagine"></a></div>
    			            <?php if ($this->hasPerm(PERM_FISASERVICE, 'U')){?>
    		            		<div id="pic_delete" class="pic_button"><a href="#" onClick="DeletePic('<?php echo $imageID;?>')" title="Sterge imagine"><span class="icon-close font-white"></span></a></div>
    		            	<?php } ?>
			            </div>
			        </li>			  
		    	<?php 	
		    	}
		    	else {
				?>	
	            <li class="albums" id="<?php echo $imageID;?>">
            		<a class="fancy" href="<?php echo $imageUrl;?>">
            			<div class="image_wrapper">
		            		<img class="thumb" src="<?php echo $imageThumb;?>" width="130px"/>
		            		<div class="img_title"><?php echo $p[$i]->data;?></div>
		            	</div>
            		</a>		            		            
		            <div class="pic_menu">
						<!-- <div id="pic_edit" class="pic_button"><span class="icon-call-end font-white" onClicks="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></span></div> -->
						<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" target="blank" title="Descarca imagine"><span class="icon-arrow-down font-white" title="Descarca imagine"></a></div>
			            <?php if ($this->hasPerm(PERM_FISASERVICE, 'U')){?>
		            		<div id="pic_delete" class="pic_button"><a href="#" onClick="DeletePic('<?php echo $imageID;?>')" title="Sterge imagine"><span class="icon-close font-white"></span></a></div>
		            	<?php } ?>
		            </div>
		        </li>			            
	            <?php 
		    	}            

		    }
		    echo "</ul><br />\n";
		}	    
	}


	public function DeleteImage() {
		
		$this->operationPerm(PERM_FISASERVICE, 'U');		
		//$this->operationPerm(PERM_IMAGE, 'D');
		
		$image_id = $this->getPost('image_id');
		
		DboImage::strictFields(true);
		$del = DboImage::finder()->find('image_id = ?', $image_id);
		
		$lucrareid = $del->lucrareid;
		//$this->userPerm($lucrareid);
		
		if($del) {
			$path_lucrare = ($del->lucrareid) ? '/lucrari/' . $del->lucrareid . '/' : '';
		
			$upload_dir = APP_PATH . UPLOAD_PATH . $del->clientid . $path_lucrare; 
			
			if (file_exists($upload_dir . $del->image_name)) unlink($upload_dir . $del->image_name);
			if (file_exists($upload_dir . 'thumbnail/' . $del->image_name)) unlink($upload_dir . 'thumbnail/' . $del->image_name);
			
			$sql = "DELETE FROM image WHERE image_id = '" . $image_id . "'";
			$del = DboImage::finder()->findBySql($sql);
		}

	    $this->response['err'] = false;
		$this->response['msg'] = "";
		return json_encode($this->response);
	}
	
	
	/*
	 * 
	 * 
	 * LISTE PRET
	 * 
	 * 
	 */
	
	protected function loadGridListePret(){ //_cuOnservice
	    
	    $curs = ($this->getRep('global','CursEuro')) ? $this->getRep('global','CursEuro') : 0;
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
	    $categorie = "";//($this->getPost('catid_search') > 0) ? " AND catID = '" . $this->getPost('catid_search') . "' " : "";
	    $furnizor = ($this->getPost('furnizor') > 0) ? " AND a.furnizorid = '" . $this->getPost('furnizor') . "' " : "";
	    
	    $select = "SELECT count(listaid) AS total FROM liste_pret a WHERE a.isActive = 1 " . $finalizate . $categorie . $furnizor;
	    
	    DboListe_pret::strictFields(true);
	    $fp = DboListe_pret::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "
			SELECT a.*, f.nume AS furnizor, a.pretEuro * '".$curs."' AS pretLei, a.image AS image_pic
			FROM liste_pret a LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
			WHERE a.isActive = 1 " . $finalizate . $categorie . $furnizor;
	    
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value']) && strlen($_POST['search']['value']) > 2){
	        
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
	        
	        $fp = DboListe_pret::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboListe_pret::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            //$image =  WEB_PATH . 'uploads/products/' . $p->image : ""; 
	            $image_pic = ($p->image == "") ? "" : '
    	            <a class="fancy" href="'. WEB_PATH . 'uploads/products/' . $p->image .'" target="#">
    	            <div class="image_wrapper"><img class="img_thumb" src="'. WEB_PATH . 'uploads/products/' . $p->image .'"/></div>       		
    	            </a>';	            
	            $data[] = array (
	                'listaid' => $p->listaid,
	                'cod_ext' => $p->cod_ext,
	                'cod_ext_old' => $p->cod_ext_old,
	                'denumire' => stripslashes($p->denumire),//rtrim($p->denumire),
	                'image_pic' => $image_pic,//($p->image == "") ? "" : '<img src="'. WEB_PATH . 'uploads/products/' . $p->image .'">',//$image_pic,
	                'observatii' => cleanText($p->observatii),
	                'pretEuro' => number_format($p->pretEuro,2,'.',''),
	                'pretLei' => number_format($p->pretLei,2,'.',''),//number_format($p->pretEuro * $this->getRep('global','CursEuro'), 2),
	                'furnizor' => stripslashes($p->furnizor),
	                'furnizorid' => $p->furnizorid,
	                'actualizat' => ($p->actualizat) ? date('d.m.Y', strtotime($p->actualizat)) : '',
	                'img_src' => ($p->image != '') ? WEB_PATH . 'uploads/products/' . $p->image : '',
	                'image' => $p->image
	            );
	        }
	    };
	    
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function DocUploadListe() {
	    
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('denumire','furnizorid','pretEuro'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	        exit();
	    }
	    
	    DboImage::strictFields(false);
	    
	    $image_id = $this->getPost('image_id');
	    //$path_lucrare = ($serviceid) ? '/lucrari/' . $lucrareid . '/' : '';
	    $upload_dir = UPLOAD_PATH . '/products/';
	    $upload_url = UPLOAD_PATH . '/products/';
	    
	    $options = array(
	        'param_name' => 'files',
	        'max_file_size' => 200 * 1024 * 1024,// ,
	        'upload_dir' => $upload_dir,
	        'upload_url' => $upload_url,
	        'image_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx)$/i',
	        'accept_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx|rar|zip|avi|mp4)$/i',
	        'image_versions' => array(
	            '' => array(
	                // Automatically rotate images based on EXIF meta data:
	                'auto_orient' => true
	            ),
	            'thumbnail' => array(
	                'crop' => true,
	                'max_width' => 240,
	                'max_height' => 240
	            )
	        )
	        
	    );
	    $upload_handler = new CustomUploadHandlerListe($options);
	    
	}
	
	
	public function SaveListe(){
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";
	    
	    $this->valid->filled_out(array('denumire','furnizorid','pretEuro'));//
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }
	    
	    DboListe_pret::strictFields(false);
	    if ($this->getPost("listaid")){
	        $lst = DboListe_pret::finder()->findBylistaid($this->getPost("listaid"));
	    }
	    else {
	        //$lst = new DboListe_pret;
	        $lst = DboListe_pret::finder()->findBycod_extAndfurnizorid($this->getPost("cod_ext"), $this->getPost("furnizorid"));
	        if(count($lst)>0){
	            $this->response['err'] = TRUE;
	            $this->response['msg'] = 'Acest cod exista in baza de date.';
	            $this->response['errFields'] = array('cod_ext');
	            return json_encode($this->response);
	        }
	        else{
	            $lst = new DboListe_pret;
	        }
	    }
	    
	    $lst->cod_ext = $this->getPost("cod_ext");
	    $lst->cod_ext_old = $this->getPost("cod_ext_old");
	    $lst->denumire = $this->getPost("denumire");
	    $lst->pretEuro = $this->getPost("pretEuro");	    
	    $lst->furnizorid = $this->getPost("furnizorid");
	    $lst->observatii = $this->getPost("observatii");	    
	    $lst->image = $this->getPost("image");
	    $lst->actualizat = date('Y-m-d');
	    $lst->save();
		
		DboArticole::strictFields(false);
		$sql = "UPDATE articole SET pretEuro = '" . $this->getPost("pretEuro") . "' WHERE cod_ext = '" . $lst->cod_ext . "' AND cod_ext <> ''";
	    $art = DboArticole::finder()->findBySql($sql);
	    //echo $sql;
	    
	    $this->response['err'] = FALSE;
	    $this->response['listaid'] = $lst->listaid;
	    $this->response['imageid'] = '';
	    
	    return json_encode($this->response);
	    
	}
	
	public function DeleteListe() {
	    
	    $listaid = $this->getPost('listaid');
	    
	    DboListe_pret::strictFields(false);
	    $del = DboListe_pret::finder()->findBylistaid($listaid);
	    
	    $del->isActive = 0;
	    $del->save();	   
	    
	    $this->response['err'] = false;
	    $this->response['msg'] = "";
	    return json_encode($this->response);
	}
	
	
	protected function exportListe(){ //_cuOnservice

	    $furnizor = ($this->getPost('furnizor') > 0) ? " AND a.furnizorid = '" . $this->getPost('furnizor') . "' " : "";
	    
	    $select = "SELECT count(listaid) AS total FROM liste_pret a WHERE a.isActive = 1 " . $furnizor;
	    
	    DboListe_pret::strictFields(true);
	    $fp = DboListe_pret::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    $select = "
			SELECT a.*, f.nume AS furnizor, a.image AS image_pic
			FROM liste_pret a LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
			WHERE a.isActive = 1 " . $furnizor;
	    
	    $fp = DboListe_pret::finder()->findAllBySql($select);

	    //echo $sql;
	    $data = array();
	    
	    if( count($fp) > 0 ){
	        foreach($fp as $p){
	            //$image =  WEB_PATH . 'uploads/products/' . $p->image : "";
	            $image_pic = ($p->image == "") ? "" : '
    	            <a class="fancy" href="'. WEB_PATH . 'uploads/products/' . $p->image .'" target="#">
    	            <div class="image_wrapper"><img class="img_thumb" src="'. WEB_PATH . 'uploads/products/' . $p->image .'"/></div>
    	            </a>';
	            $data[] = array (
	                'cod furnizor' => $p->cod_ext,
	                'cod_furnizor_nou' => '',
	                'denumire' => stripslashes($p->denumire),
	                'denumire noua' => '',
	                'pretEuro_actual' => number_format($p->pretEuro,2,'.',''),
	                'furnizorid' => $p->furnizorid,
	                'observatii' => cleanText($p->observatii),
	                'imagine' => '',
	                'furnizor' => stripslashes($p->furnizor),
	                'pretEuro_nou' => '',
	                'observatii_pret' => ''
	                /*
	                'image_pic' => $image_pic,//($p->image == "") ? "" : '<img src="'. WEB_PATH . 'uploads/products/' . $p->image .'">',//$image_pic,
	                'img_src' => ($p->image != '') ? WEB_PATH . 'uploads/products/' . $p->image : '',
	                'image' => $p->image
	                */
	            );
	        }
	    };
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    $objPHPExcel->getActiveSheet()->getStyle('A2:A' . count($fp) . '')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	    
	    
	    $this->response['err'] = FALSE;
	    //$this->response['sql'] = $sql;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	
	
	/*
	 * 
	 * Reclamatii clienti
	 * 
	 */
    
	protected function loadGridComenziProd(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "AND o.status > '2'";//($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    $tipul_search = ($this->getPost('tipul_search') != "") ? " AND o.tip = '" . $this->getPost('tipul_search') . "'" : "";
	    //echo $search_serie;
	    //DboComenzi::strictFields(true);
	    
	    $select = "SELECT COUNT(o.comandaid)AS total
				FROM comenzi_det cd, comenzi o, adrese a, clienti c
				WHERE cd.comandaid = o.comandaid AND a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . $tipul_search . "AND o.isActive = 1 AND a.isClient=1 ";
	    
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findBySql($select);
	    $recordsTotal = $fp->total;
	    
	    
	    $select = "SELECT DISTINCT(o.comandaid) AS comanda, a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate, cd.denumire, cd.articolid, cd.cant, cd.serie, cd.ext_articolid, 
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, o.data, '' AS stat, c.nume, cd.garantie
		           FROM comenzi_det cd, comenzi o, adrese a, clienti c
		           WHERE cd.comandaid = o.comandaid AND a.adresaid = o.adresaid AND c.clientid = o.clientid " . $finalizate . $tipul_search . "AND o.isActive = 1 AND a.isClient=1";

	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //adaug si cautare dupa serie
	        //$where[] = "serie LIKE '%".$_POST['search']['value']."%'";
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboComenzi::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $fp = DboContracte::finder()->findAllBySql($sql);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    
	    $data = array();
	    $id = 0;
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            if($id != $p->comanda){
	                /*
	                //if ($p->status == 0) $stat = '<span class="icon-speech font-blue large-icons with-tip status to-miscari" title="Trimite in lucru"></span>';
	                if ($p->status == 0) $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
	                if ($p->status == 1) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Pregatire"></span>';
	                if ($p->status == 2) $stat = '<span class="icon-speech font-blue large-icons with-tip status" title="Facturare"></span>';
	                if ($p->status == 3) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizata"></span>';
	                if ($p->status == 4) $stat = '<span class="icon-info font-red large-icons with-tip status" title="Finalizata"></span>';
	                //echo $p->tipul;
	                $comanda = 'color:black;';
	                $tip = "";
	                switch ($p->tipul) {
	                    case 'CO':
	                        $tip = "comanda";
	                        $comanda = 'color:red;';
	                        break;
	                    case 'CI':
	                        $tip = "instalare";
	                        break;
	                    case 'IN':
	                        $tip = "interventie";
	                        break;
	                    case 'RZ':
	                        $tip = "revizie";
	                        break;
	                    case 'RC':
	                        $tip = "reclamatie";
	                        break;
	                }
	                */
	                
	                $data[] = array (
	                    'comanda' => $p->comanda,
	                    'data' => date_format(date_create($p->data),"d.m.Y"),//$p->data,
	                    'articolid' => $p->articolid,
	                    'ext_articolid' => $p->ext_articolid,
                        'denumire' => cleanText($p->denumire),
	                    'cant' => $p->cant,
	                    'serie' => $p->serie,
	                    'garantie' => $p->garantie,
	                    'nume' => $p->nume
	                );
	                $id = $p->comanda;
	            }
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	/*
	 * 
	 *  JURNAL VANZARI
	 * 
	 * 
	 */
	
	protected function loadGridJurnalVanzari(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    //$transfer = ($this->getPost('transfer') == "true") ? "AND m.tip != 'TR' " : "";
	    
	    $transfer = $this->getPost('transfer');
	    if (is_array($transfer)) {
	        $filtru = " AND (m.tip NOT IN ('" . implode("','", $transfer) . "')) ";
	    } else {
	        $filtru = ($transfer != '') ? " AND m.tip != '".$transfer."' " : "";
	    }
	    
	    if(!$this->getPost('transfer')) ;
	    
	    //$filtru = " AND m.tip != 'TR' ";
	    
	    
	    if (empty($_POST['search']['value']) && strlen($_POST['search']['value']) < 3 && empty($this->getPost('articolid')) && empty($this->getPost('furnizorid')) ){
	        $this->response['err'] = FALSE;
	        $this->response['draw'] = intval($draw);
	        $this->response['recordsTotal'] = 0;
	        $this->response['recordsFiltered'] = 0;
	        $this->response['data'] = [];
	        return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	    }
	    
	    /*
	     $sql = "SELECT COUNT(intrare_det_id) AS total FROM intrari_det WHERE isActive = 1";
	     DboIntrari_det::strictFields(true);
	     $fp = DboIntrari_det::finder()->findBySql($sql);
	     $recordsTotal = $fp->total;
	     //echo count((array)$sp1);
	     */
	    
	    
	    $select = "
                SELECT md.articolid, a.ext_articolid, SUM(md.iesit) AS iesit, a.denumire, m.data AS data, CONCAT(m.tip, m.tip_id) AS document, '' AS factura,
                c.nume AS partener, md.depozit, co.tip, a.pret, a.pretEuro, f.nume AS nume_furnizor, f.furnizorid
                FROM miscari_det md
                LEFT JOIN miscari m ON md.miscari_id = m.miscari_id AND m.isActive = 1 AND m.tip NOT IN ('TR', 'INV')
                LEFT JOIN comenzi co ON m.tip_id = co.comandaid AND m.tip = 'CO'
                LEFT JOIN clienti c ON c.clientid = m.partener
                LEFT JOIN articole a ON md.articolid = a.articolid
                LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                WHERE md.isActive = 1 AND m.status = 1 GROUP BY md.articolid";
	    
	    $select_count = "
                SELECT SUM(md.iesit) AS count_iesit, SUM(md.iesit) * a.pret AS valoare_ron, SUM(md.iesit) * a.pretEuro AS valoare_euro, f.furnizorid, m.data AS data 
                FROM miscari_det md
                LEFT JOIN miscari m ON md.miscari_id = m.miscari_id AND m.isActive = 1 AND m.tip NOT IN ('TR', 'INV')
                LEFT JOIN comenzi co ON m.tip_id = co.comandaid AND m.tip = 'CO'
                LEFT JOIN clienti c ON c.clientid = m.partener
                LEFT JOIN articole a ON md.articolid = a.articolid
                LEFT JOIN furnizori f ON a.furnizorid = f.furnizorid
                WHERE md.isActive = 1 AND m.status = 1 ";
    
	    
	    if($this->getPost('date_from') != $this->getPost('date_to')){
	        $select = $select . ' WHERE data BETWEEN "' . datefmt($this->getPost('date_from'), "Y-m-d") . '" AND "' . datefmt($this->getPost('date_to'), "Y-m-d") . '"';
	        $select_count = $select_count. ' WHERE data < "' . datefmt($this->getPost('date_from'), "Y-m-d") . '"';
	    }
	    
	    
	    DboIntrari_det::strictFields(true);
	    $fp = DboIntrari_det::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    //echo $select;
	    
	    
	    if(!empty($_POST['search']['value']) && empty($this->getPost('articolid')) && empty($this->getPost('furnizorid')) ){
	        echo "aici";
	        if(empty($this->getPost('column_search'))) {
	            for($i=0 ; $i<count($_POST['columns']);$i++){
	                $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	                if ($_POST['columns'][$i]['searchable'] == 'true') {
	                    $where[]="$column like '%".$_POST['search']['value']."%'";
	                }
	            }
	            $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        }
	        else{
	            $where = "HAVING " . $this->getPost('column_search') . " like '%".$_POST['search']['value']."%'";
	        }
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        //echo $sql;
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        $sql_count = sprintf("%s %s ORDER BY %s %s ", $select_count, $where, $orderBy, $orderType);
	    }	    
	    elseif(empty($_POST['search']['value']) && !empty($this->getPost('articolid'))){
            //echo "articolid";
	        $where = "HAVING articolid = '" . $this->getPost('articolid') . "'";
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        //echo $sql;
	        $sql = sprintf("%s %s ORDER BY %s %s", $select, $where, $orderBy, $orderType, $start, $length );
	        $sql_count = sprintf("%s GROUP BY a.articolid %s ORDER BY %s %s ", $select_count, $where, $orderBy, $orderType);
	        //$sql_count = $select_count . " GROUP BY a.articolid";
	    }	 
	    elseif(empty($_POST['search']['value']) && !empty($this->getPost('furnizorid'))){
	        //echo "articolid";
	        $where = "HAVING f.furnizorid = '" . $this->getPost('furnizorid') . "'";
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        //echo $sql;
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        $sql_count = sprintf("%s GROUP BY f.furnizorid %s ORDER BY %s %s ", $select_count, $where, $orderBy, $orderType);
	        //$sql_count = $select_count . " GROUP BY f.furnizorid";
	    }
	    elseif(empty($_POST['search']['value']) && empty($this->getPost('articolid')) && empty($this->getPost('furnizorid'))) {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        //$sql_count = sprintf("%s %s ORDER BY %s %s ", $select_count, $where, $orderBy, $orderType);
	        
	        $recordsFiltered = $recordsTotal;
	    }
	    else{
	        
	    }	    
	    	 
	    //echo $sql_count;
	    
	    $fp = DboService::finder()->findAllBySql($sql);
	    $fp_count = DboService_det::finder()->findBySql($sql_count);
	    
	    //echo $sql;
	    $data = array();
	    $total_out = 0;
	    $valoare_ron = 0;
	    $valoare_euro = 0;
	    
	    if( count($fp) > 0 ){	        
	        foreach($fp as $p){
	            //$total_in = $total_in + $p->intrat;
	            //$total_out = $total_out + $p->iesit;
	            $data[] = array (
	                'articolid' => $p->articolid,
	                'ext_articolid' => $p->ext_articolid,
	                'denumire' => $p->denumire,
	                'data' => ($p->data) ? date("d.m.Y", strtotime($p->data)) : '',
	                'document' => $p->document,
	                'tip' => $p->tip,
	                'factura' => $p->factura,
	                'partener' => utf8_encode($p->partener),
	                'iesit' => $p->iesit,
	                'pret' => $p->pret,
	                'pretEuro' => $p->pretEuro,
	                'furnizor' => $p->nume_furnizor,
	                //'depozitName' => !is_null($p->depozit) ? $depozite[$p->depozit]['denumire'] : '',
	                //'serie' => $p->serie
	            );
	        }
	        
	        $total_out = $fp_count->count_iesit;
	        $valoare_ron = $fp_count->valoare_ron;
	        $valoare_euro = $fp_count->valoare_euro;
	    };
	    
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    //$this->response['total_in'] = number_format($total_in, 2);
	    $this->response['total_out'] = number_format($total_out, 2);
	    $this->response['valoare_ron'] = number_format($valoare_ron, 2);
	    $this->response['valoare_euro'] = number_format($valoare_euro, 2);
	    return json_encode($this->response, JSON_UNESCAPED_UNICODE);
	}
	
	
	
	/*
	 * 
	 * 
	 * CALCUL COMISION
	 * 
	 * 
	 */
	protected function loadGridComenzi_comision(){
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    $tipul_search = ($this->getPost('tipul_search') != "") ? " AND o.tip = '" . $this->getPost('tipul_search') . "'" : "";
	    $angajat_search = ($this->getPost('angajat_search') != "") ? " AND o.angajatid = '" . $this->getPost('angajat_search') . "'" : "";
	    $tehnicianid_search = ($this->getPost('tehnicianid_search') != "") ? " AND o.tehn_v_id = '" . $this->getPost('tehnicianid_search') . "'" : "";
	    //echo $search_serie;
	    //DboComenzi::strictFields(true);

	    $select ="SELECT DISTINCT(o.comandaid),
                   o.status, o.urgent, o.solicitare, o.valoare, o.tip AS tipul,
                   a.adresaid AS adresaid, a.adresa1 AS adresa, a.localitate AS localitate,
                   c.*, c.nume AS client,
                   DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, o.data, '' AS stat,
                   f.nume AS tehnician,
                   
                   CASE 
                     WHEN cd_all.num_total IS NOT NULL AND cd_all.num_total = cd_valid.num_valid 
                     THEN 1 
                     ELSE 0 
                   END AS finalizat

                FROM comenzi o
                LEFT JOIN adrese a ON a.adresaid = o.adresaid
                LEFT JOIN clienti c ON c.clientid = o.clientid
                LEFT JOIN furnizori f ON f.furnizorid = o.tehn_v_id ";
                
                //-- Total rânduri comenzi_det per comandaid
	    $select .= "LEFT JOIN (
                    SELECT comandaid, COUNT(*) AS num_total
                    FROM comenzi_det
                    GROUP BY comandaid
                ) cd_all ON cd_all.comandaid = o.comandaid ";
                
                /// Total rânduri comenzi_det cu comision > 0 per comandaid
        $select .= "LEFT JOIN (
                    SELECT comandaid, COUNT(*) AS num_valid
                    FROM comenzi_det
                    WHERE comision > 0
                    GROUP BY comandaid
                ) cd_valid ON cd_valid.comandaid = o.comandaid
                
                WHERE o.isActive = 1 " . $finalizate . $tipul_search . $angajat_search . $tehnicianid_search . " AND a.isClient = 1 AND o.status = 3";
	    
        $select = "SELECT o.comandaid, o.status, o.solicitare, o.valoare, o.tip AS tipul, a.adresaid,
                   a.adresa1 AS adresa, a.localitate, c.nume AS client, DATE_FORMAT(o.data,'%d.%m.%Y') AS data1, o.data, f.nume AS tehnician, ";

        //-- câmpul calculat finalizat
        $select .= "CASE 
                        WHEN total_linii.num_total IS NOT NULL 
                             AND total_linii.num_total = total_valid.num_valid
                        THEN 1
                        ELSE 0
                    END AS finalizat
                
                FROM comenzi o
                JOIN adrese a ON a.adresaid = o.adresaid
                JOIN clienti c ON c.clientid = o.clientid
                LEFT JOIN furnizori f ON f.furnizorid = o.tehn_v_id ";
        
        //-- comenzi care au cel puțin o linie în ziua 2025-07-01
        $select .= "JOIN (
                        SELECT DISTINCT comandaid
                        FROM comenzi_det
                        WHERE 1=1 ";
        if($this->getPost('date_from') != "" && $this->getPost('date_to') != ""){
        $select .= "AND data_comision BETWEEN '" . datefmt($this->getPost('date_from'), "Y-m-d") . " 00:00:00' AND '" . datefmt($this->getPost('date_to'), "Y-m-d") . " 23:59:59' ";
        }
        $select .= ") cd_filtru ON cd_filtru.comandaid = o.comandaid ";
            
        //-- total linii pentru fiecare comanda (toate datele, nu doar filtrate)
        $select .= "LEFT JOIN (
                SELECT comandaid, COUNT(*) AS num_total
                FROM comenzi_det WHERE isActive = 1
                GROUP BY comandaid
            ) total_linii ON total_linii.comandaid = o.comandaid ";
            
        //-- total linii cu comision > 0 pentru fiecare comanda
        $select .= "LEFT JOIN (
                SELECT comandaid, COUNT(*) AS num_valid
                FROM comenzi_det
                WHERE comision > 0 AND isActive = 1
                GROUP BY comandaid
            ) total_valid ON total_valid.comandaid = o.comandaid
            
            WHERE o.isActive = 1 " . $finalizate . $tipul_search . $angajat_search . $tehnicianid_search . " 
              AND o.status = 3
              AND a.isClient = 1";
        
	    
	    //echo $select;
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findAllBySql($select);
	    $recordsTotal = count($fp);
	    
	    /*
	     $select = "SELECT DISTINCT(o.comandaid), o.status, o.urgent, o.solicitare, o.valoare, o.tip AS tipul, a.adresaid AS adresaid, a.adresa1 AS adresa,
	     a.localitate AS localitate, c.*, c.nume AS client,
	     DATE_FORMAT(o.data,'%d.%m.%Y') AS data, '' AS stat, cd.serie as serie
	     FROM comenzi o LEFT JOIN comenzi_det cd ON o.comandaid = cd.comandaid, adrese a, clienti c
	     WHERE o.adresaid = a.adresaid AND o.clientid = c.clientid " . $finalizate . $tipul_search . "AND o.isActive = 1 ";
	     */
	    /* SEARCH CASE : Filtered data */
	    if(!empty($_POST['search']['value'])){
	        
	        /* WHERE Clause for searching */
	        for($i=0 ; $i<count($_POST['columns']);$i++){
	            $column = $_POST['columns'][$i]['data'];//we get the name of each column using its index from POST request
	            if ($_POST['columns'][$i]['searchable'] == 'true') {
	                $where[]="$column like '%".$_POST['search']['value']."%'";
	            }
	        }
	        //adaug si cautare dupa serie
	        //$where[] = "serie LIKE '%".$_POST['search']['value']."%'";
	        $where = "HAVING ".implode(" OR " , $where);// id like '%searchValue%' or name like '%searchValue%' ....
	        /* End WHERE */
	        
	        $sql = sprintf("%s %s", $select, $where);//Search query without limit clause (No pagination)
	        
	        $fp = DboComenzi::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	        
	    }
	    /* END SEARCH */
	    /*
	     else {
	     $sql = sprintf("%s GROUP BY comandaid ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	     $fp = DboContracte::finder()->findAllBySql($sql);
	     $recordsFiltered = $recordsTotal;
	     }*/
	    
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    $fp = DboComenzi::finder()->findAllBySql($sql);
	    //echo $select;
	    
	    $data = array();
	    $id = 0;
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            if($id != $p->comandaid){
	                //if ($p->status == 0) $stat = '<span class="icon-speech font-blue large-icons with-tip status to-miscari" title="Trimite in lucru"></span>';
	                
	                $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
	                if ($p->status == 0) $stat = '<a class="dt-button btn green btn-outlines btn-sm with-tip to-miscari" title="Trimite in lucru">depozit</a>';
	                if ($p->status == 1) $stat = '<span class="icon-basket font-red large-icons with-tip status" title="Pregatire"></span>';
	                if ($p->status == 2) $stat = '<span class="icon-speech font-blue large-icons with-tip status" title="Facturare"></span>';
	                if ($p->status == 3) $stat = '<span class="icon-check font-green large-icons with-tip status" title="Finalizata"></span>';
	                if ($p->status == 4) $stat = '<span class="icon-close font-red large-icons with-tip status" title="Anulata"></span>';
	                //echo $p->tipul;
	                $comanda = 'color:black;';
	                $tip = "";
	                switch ($p->tipul) {
	                    case 'CO':
	                        $tip = "comanda";
	                        break;
	                    case 'CI':
	                        $tip = "instalare";
	                        break;
	                    case 'IN':
	                        $tip = "interventie";
	                        break;
	                    case 'RZ':
	                        $tip = "revizie";
	                        break;
	                    case 'RC':
	                        $tip = "reclamatie";
	                        break;
	                }
	                
	                switch ($p->finalizat) {
	                    case '0':
	                        $comanda = 'color:red;';
	                        break;
	                    case '1':
	                        $comanda = 'color:black;';
	                        break;
	                }
	                
	                
	                $data[] = array (
	                    'comandaid' => $p->comandaid,
	                    'status' => $stat,
	                    'data' => date_format(date_create($p->data),"d.m.Y"),//$p->data,
	                    'tipul' => $tip,
	                    'urgent' => '<div class="rateit" data-rateit-value="'.$p->urgent.'" data-rateit-ispreset="true" data-rateit-readonly="true" data-rateit-min="0" data-rateit-max="3" data-rateit-mode="font" style="font-size:20px"></div>',
	                    'client' => '<span style="'.$comanda.'">' . cleanText($p->client) . '</span>',
	                    'localitate' => $p->localitate,
	                    'adresa' => $p->adresa,
	                    'solicitare' => cleanText($p->solicitare),//$p->solicitare,
	                    'valoare' => $p->valoare,
	                    'clientid' => $p->clientid,
	                    'adresaid' => $p->adresaid,
	                    'tehnician' => '<span style="'.$comanda.'">' . $p->tehnician . '</span>',
	                    //'urgent' => $p->urgent
	                );
	                $id = $p->comandaid;
	            }
	        }
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    return json_encode($this->response);
	}
	
	
	protected function exportArticoleComisioane(){
	    
	    $finalizate = "";//($this->getPost('finalizate') == "true") ? "AND o.status < '3' " : "";
	    $tipul_search = ($this->getPost('tipul_search') != "") ? " AND o.tip = '" . $this->getPost('tipul_search') . "'" : "";
	    $angajat_search = ($this->getPost('angajat_search') != "") ? " AND o.angajatid = '" . $this->getPost('angajat_search') . "'" : "";
	    $tehnicianid_search = ($this->getPost('tehnicianid_search') != "") ? " AND o.tehn_v_id = '" . $this->getPost('tehnicianid_search') . "'" : "";
	    	    
	    $select = "SELECT o.comandaid, cd.denumire, cd.cant, cd.pret, cd.pretEuro, cd.comision, o.status, 
                    o.tip AS tipul, a.adresa1 AS adresa, a.localitate, c.nume AS client, 
                    DATE_FORMAT(o.data,'%d.%m.%Y') AS data, f.nume AS tehnician, ";
	    
	    //-- câmpul calculat finalizat
	    $select .= "CASE
                        WHEN total_linii.num_total IS NOT NULL
                             AND total_linii.num_total = total_valid.num_valid
                        THEN 1
                        ELSE 0
                    END AS finalizat
	        
                FROM comenzi o
                JOIN adrese a ON a.adresaid = o.adresaid
                JOIN clienti c ON c.clientid = o.clientid
                LEFT JOIN comenzi_det cd ON cd.comandaid = o.comandaid
                LEFT JOIN furnizori f ON f.furnizorid = o.tehn_v_id ";
	    
	    //-- comenzi care au cel puțin o linie în ziua 2025-07-01
	    $select .= "JOIN (
                        SELECT DISTINCT comandaid
                        FROM comenzi_det
                        WHERE 1=1 ";
	    if($this->getPost('date_from') != "" && $this->getPost('date_to') != ""){
	        $select .= "AND data_comision BETWEEN '" . datefmt($this->getPost('date_from'), "Y-m-d") . " 00:00:00' AND '" . datefmt($this->getPost('date_to'), "Y-m-d") . " 23:59:59' ";
	    }
	    $select .= ") cd_filtru ON cd_filtru.comandaid = o.comandaid ";
	    
	    //-- total linii pentru fiecare comanda (toate datele, nu doar filtrate)
	    $select .= "LEFT JOIN (
                SELECT comandaid, COUNT(*) AS num_total
                FROM comenzi_det WHERE isActive = 1
                GROUP BY comandaid
            ) total_linii ON total_linii.comandaid = o.comandaid ";
	    
	    //-- total linii cu comision > 0 pentru fiecare comanda
	    $select .= "LEFT JOIN (
                SELECT comandaid, COUNT(*) AS num_valid
                FROM comenzi_det
                WHERE comision > 0 AND isActive = 1
                GROUP BY comandaid
            ) total_valid ON total_valid.comandaid = o.comandaid
	        
            WHERE o.isActive = 1 " . $finalizate . $tipul_search . $angajat_search . $tehnicianid_search . "
              AND o.status = 3
              AND a.isClient = 1";
	    
	    DboComenzi::strictFields(true);
	    $fp = DboComenzi::finder()->findAllBySql($select);
	    //$data = $fp;
	    
	    //echo $select;
	    //exit();
	    
	    //$data = array();
	    $id = 0;
	    if( count((array)$fp) > 0 ){
	        foreach($fp as $p){
	            
	            //if ($p->status == 0) $stat = '<span class="icon-speech font-blue large-icons with-tip status to-miscari" title="Trimite in lucru"></span>';
	            
	            $stat = 'depozit';
	            if ($p->status == 0) $stat = "";
	            if ($p->status == 1) $stat = "Pregatire";
	            if ($p->status == 2) $stat = "Facturare";
	            if ($p->status == 3) $stat = "Finalizata";
	            if ($p->status == 4) $stat = "Anulata";
	            //echo $p->tipul;
	            $comanda = 'color:black;';
	            $tip = "";
	            switch ($p->tipul) {
	                case 'CO':
	                    $tip = "comanda";
	                    $comanda = 'color:red;';
	                    break;
	                case 'CI':
	                    $tip = "instalare";
	                    break;
	                case 'IN':
	                    $tip = "interventie";
	                    break;
	                case 'RZ':
	                    $tip = "revizie";
	                    break;
	                case 'RC':
	                    $tip = "reclamatie";
	                    break;
	            }
	            $pret = ($p->pret > 0) ? $p->pret : $p->pretEuro * $this->getRep('global','CursEuro');
	            $data[] = array (
	                'comandaid' => $p->comandaid,
	                'data' => $p->data,//date_format(date_create($p->data),"d.m.Y"),
	                'tehnician' => $p->tehnician,
	                //'status' => $p->status,//$stat,
	                'tipul' => $tip,
	                'client' => cleanText($p->client),	                
	                //'adresa' => $p->adresa,
	                'produs' => cleanText($p->denumire),
	                'cant' => $p->cant,
	                'pret' => number_format($p->pret, 2, '.', ''),
	                'valoare' => number_format($pret * $p->cant, 2, '.', ''),
	                'comision' => number_format($p->comision, 2, '.', ''),
	                'finalizat' => $p->finalizat
	            );
	            
	        };
	    };
	    
	    
	    //print_r($data);
	    //exit();
	    
	    require_once APP_PATH . 'lib/phpexcel/Classes/PHPExcel.php';
	    
	    // Create new PHPExcel object
	    $objPHPExcel = new PHPExcel();
	    
	    $objPHPExcel->getActiveSheet()->fromArray(array_keys(current($data)), null, 'A1'); // Header
	    $objPHPExcel->getActiveSheet()->fromArray($data, NULL, 'A2'); // Data
	    
	    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
	    $objPHPExcel->setActiveSheetIndex(0);
	    
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    ob_end_clean();
	    ob_start();
	    $objWriter->save('php://output');
	    
	    $xlsData = ob_get_contents();
	    ob_end_clean();
	    
	    $this->response['file'] = "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($xlsData);
	    return json_encode($this->response);
	    
	    /*
	     $this->response['err'] = FALSE;
	     $this->response['draw'] = intval($draw);
	     $this->response['recordsTotal'] = $recordsTotal;
	     $this->response['recordsFiltered'] = $recordsFiltered;
	     $this->response['data'] = $data;
	     return json_encode($this->response);
	     */
	    
	}
	
	
	/*** detalii comanda ****/
	
	protected function loadGridDetComenzi_comision(){
	    
	    $comandaid = $this->getPost('comandaid');
	    
	    $draw = $this->getPost('draw'); //counter used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables
	    $orderByColumnIndex  = $_POST['order'][0]['column'];	// index of the sorting column (0 index based - i.e. 0 is the first record)
	    $orderBy = $_POST['columns'][$orderByColumnIndex]['data'];	//Get name of the sorting column from its index
	    $orderType = $_POST['order'][0]['dir']; // ASC or DESC
	    $start = $this->getPost('start'); //Paging first record indicator.
	    $length = $this->getPost('length'); //Number of records that the table can display in the current draw
	    	    
	    $select = "SELECT DISTINCT(od.comanda_det_id), od.comandaid, od.articolid, od.ext_articolid, od.parent, od.serie, od.serie_pv, od.cant, od.pret,
                od.pretEuro, IF(od.comanda > 0, 1, 0) AS comanda, od.observatii, od.observatii_client, od.art_sn_id, od.iesireid, od.pv,
                a.cod_ext, a.denumire, IF(od.iesireid > 0, 'checked', '') AS checked, IF(od.pv > 0, 'checked', '') AS pv, DATE_FORMAT(od.data_comision, '%d.%m.%Y') AS data_comision
                FROM comenzi_det od
                LEFT JOIN articole a ON od.articolid = a.articolid
				WHERE od.isActive = 1 AND od.comandaid = '" . $comandaid ."'";
	    
	    //echo $select;
	    
	    DboComenzi_det::strictFields(true);
	    $fp = DboComenzi_det::finder()->findAllBySql($select);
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
	        
	        
	        $fp = DboOferte_det::finder()->findAllBySql($sql);//$recordsFiltered = count(getData($sql));//Count of search result
	        $recordsFiltered = count($fp);
	        
	        /* SQL Query for search with limit and orderBy clauses*/
	        $sql = sprintf("%s %s ORDER BY %s %s limit %d , %d ", $select, $where, $orderBy, $orderType, $start, $length );
	    }
	    /* END SEARCH */
	    else {
	        $sql = sprintf("%s ORDER BY %s %s limit %d , %d ", $select, $orderBy, $orderType, $start, $length);
	        $recordsFiltered = $recordsTotal;
	        
	        //$fp = DboComenzi_det::finder()->findAllBySql($sql);
	        //$recordsFiltered = $recordsTotal;
	    }
	    //echo $sql;
	    
	    $fp = DboComenzi_det::finder()->findAllBySql($sql);
	    $data = array();
	    
	    $totalRon = 0;
	    $totalEuro = 0;
	    $total = 0;
	    
	    if( count($fp) > 0 ){
	        
	        foreach($fp as $p){
	            
	            $pret = ($p->pret > 0) ? $p->pret : $p->pretEuro * $this->getRep('global','CursEuro');
	            $denumire = $p->denumire;
	            $data[] = array (
	                'validat' => '<input type="checkbox" class="dt-checkboxes validat" '.$p->checked.'>',//$p->validat,
	                'pv' => '<input type="checkbox" class="dt-checkboxes pv" '.$p->pv.'>',//$p->validat,
	                'comanda_det_id' => $p->comanda_det_id,
	                'articolid' => $p->articolid,
	                'denumire' => cleanText($denumire),
	                'cant' => $p->cant,
	                'comandat' => '',
	                'pret' => number_format($pret, 2, ',', ''),
	                'valoare' => number_format($pret * $p->cant, 2, ',', ''),
	                'comision' => number_format($p->comision, 2, ',', ''),
	                'data_comision' => $p->data_comision
	                
	            );
	            $totalRon += $p->cant * $p->pret;
	            $totalEuro += $p->cant * $p->pretEuro;// * $this->getRep('global','CursEuro');
	            //$total += $totalRon + ($totalEuro * $this->getRep('global','CursEuro'));
	            //echo $totalEuro * $this->getRep('global','CursEuro') . ", " . $total;
	        }
	        $total = $totalRon + ($totalEuro * $this->getRep('global','CursEuro'));
	    };
	    
	    $this->response['err'] = FALSE;
	    $this->response['draw'] = intval($draw);
	    $this->response['recordsTotal'] = $recordsTotal;
	    $this->response['recordsFiltered'] = $recordsFiltered;
	    $this->response['data'] = $data;
	    $this->response['totalRON'] = number_format($totalRon, 2, ',', '');
	    $this->response['totalEuro'] = number_format($totalEuro, 2, ',', '');
	    $this->response['total'] = number_format($total, 2, ',', '');
	    
	    return json_encode($this->response);
	}
	
	
	protected function saveDetComenzi_comision(){
	    
	    
	    //validez campurile
	    $ErrFields = array();
	    $err_msg = "Va rugam completati informatiile obligatorii.";    
	    
	    
	    $this->valid->filled_out(array('comision'));
	    if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());
	    
	    // validez prima data drepturile pe CRUD
	    DboComenzi_det::strictFields(false);
	    if ($this->getPost("comanda_det_id")) {
	        $this->operationPerm(PERM_VANZARI, 'U');
	        $this->userPerm("comenzi", $this->getPost("comandaid") );
	        $pac = DboComenzi_det::finder()->findBycomanda_det_id($this->getPost("comanda_det_id"));
	    }
	    else {
	        //$this->operationPerm(PERM_FISASERVICE, 'C');
	        $pac = new DboComenzi_det();	        
	    }
	    
	    if ($ErrFields){
	        $this->response['err'] = TRUE;
	        $this->response['msg'] = $err_msg;
	        $this->response['errFields'] = $ErrFields;
	        return json_encode($this->response);
	    }


        $pac->comision = $this->getPost('comision');
        $pac->data_comision = date('Y-m-d');
        $pac->save();
	    
	    
	    $this->response['err'] = FALSE;
	    $this->response['msg'] = "Inregistrare reusita !";
	    $this->response['comanda_det_id'] = $pac->comanda_det_id;
	    return json_encode($this->response);
	}
	
	

}

class CustomUploadHandlerComanda extends UploadHandler {
    
    protected function handle_form_data($file, $index) {
        $file->title = @$_REQUEST['title'][$index];
        $file->description = @$_REQUEST['description'][$index];
        $file->type = @$_REQUEST['type'][$index];
    }
    
    protected function handle_file_upload($uploaded_file, $name, $size, $type, $error,$index = null, $content_range = null) {
        $file = parent::handle_file_upload($uploaded_file, strtolower($name), $size, $type, $error, $index, $content_range);
        //echo 'ccc';
        if (empty($file->error)) {
            $pagina = new PageLucrare;
            
            DboImage::strictFields(false);
            $img = new DboImage;
            $img->clientid = $pagina->getPost("clientid");
            $img->lucrareid = $pagina->getPost("comandaid");
            $img->type = "comenzi";
            $img->image_date = datefmt($pagina->getPost("image_date"), "Y-m-d");
            $img->image_name = $name;
            $img->image_type = pathinfo($name, PATHINFO_EXTENSION);//$type;
            $img->image_tags = $pagina->getPost("image_tags");
            $img->image_path =  $this->get_download_url($file->name);
            $img->image_thumb = $this->options['upload_url'] . 'thumbnail/' . $file->name;
            $img->save();
        }
        return $file;
    }
    
}

class CustomUploadHandlerListe extends UploadHandler {
    
    protected function handle_form_data($file, $index) {
        $file->title = @$_REQUEST['title'][$index];
        $file->description = @$_REQUEST['description'][$index];
        $file->type = @$_REQUEST['type'][$index];
        //echo $file->name;
    }
    
    protected function handle_file_upload($uploaded_file, $name, $size, $type, $error,$index = null, $content_range = null) {
        $file = parent::handle_file_upload($uploaded_file, strtolower($name), $size, $type, $error, $index, $content_range);
        //echo 'ccc';
        if (empty($file->error)) {
            $pagina = new PageVanzari;
            
            DboListe_pret::strictFields(false);
            $sql = "UPDATE liste_pret SET image = '" . $name . "' WHERE listaid = '" . $pagina->getPost("listaid") . "'";
            $fp = DboListe_pret::finder()->findBySql($sql);
            
        }
        return $file;
    }
    
}
		
class CustomUploadHandlerXls extends UploadHandler {
    
    protected function handle_form_data($file, $index) {
        $file->title = @$_REQUEST['title'][$index];
        $file->description = @$_REQUEST['description'][$index];
        $file->type = @$_REQUEST['type'][$index];
        //echo $file->name;
    }
    
    protected function handle_file_upload($uploaded_file, $name, $size, $type, $error,$index = null, $content_range = null) {
        $file = parent::handle_file_upload($uploaded_file, strtolower($name), $size, $type, $error, $index, $content_range);
        //echo 'ccc';
        if (empty($file->error)) {
            
        }
        return $file;
    }
    
}