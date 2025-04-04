<?php


/**
 * page patient. the main page
 */
class PageFisaService extends PageBase implements PageModel{


	public $pname = 'fisaservice';
	
	
	public $permName = 'PERM_FISASERVICE';


	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/main',
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/flexigrid',
			'js/framework/jquery/jquery-ui-timepicker-addon',
			'js/framework/jquery.ux/multiselect/jquery.multiselect',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
			'js/framework/jquery.ux/upload-form/css/style',
		);
	}


	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',	
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/page/frm/editClient',
			'js/page/frm/editAdresa',	
			'js/page/frm/detaliiLucrare',
			//'js/page/frm/eventLucrare',
			//'js/page/frm/setariClient',
			//'js/page/frm/Pay',
			'js/page/frm/fisa_imagini',		
			'js/framework/jquery.ux/flexigrid/js/flexigrid',
			'js/framework/jquery/jquery-ui-timepicker-addon',	
			'js/framework/jquery.ux/upload-form/js/jquery.knob',
			'js/framework/jquery.ux/upload-form/js/jquery.ui.widget-custom',
			'js/framework/jquery.ux/upload-form/js/jquery.iframe-transport',
			'js/framework/jquery.ux/upload-form/js/jquery.fileupload',	
			'js/framework/jquery.ux/multiselect/jquery.multiselect.min',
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
		require_once APP_PATH . 'lib/UploadHandler.php';				
		$this->securityRedirect('login');
		$this->PageAccess();
		parent::pageData();
	}
	
	
	
	protected function LoadGridService(){		
		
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
		if ($query) $where = " AND $qtype LIKE '%$query%' ";
		
		$finalizate = ($this->getPost('finalizate') == "true" || $this->getRep('user','Acces') > 1) ? "AND data_send_client IS NULL " : "";
		//$finalizate .= ($this->getRep('user','Acces') > 1) ? "AND ev.eventUser LIKE '%" . $this->getRep('user','UserID') . "%' " : ""; 

		DboService::strictFields(true);
		$sql = "
		SELECT DISTINCT(l.serviceid), c.nume AS nume, a.adresa1 AS adresa 
		FROM service l
		LEFT JOIN clienti c ON l.clientid = c.clientid
		LEFT JOIN adrese a ON l.adresaid = a.adresaid 
		LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
		WHERE l.isActive = 1 " . $finalizate . "" . $where;
		
		//echo $sql;
		
		$pTotal = DboService::finder()->findAllBySql($sql);
		$count = count($pTotal);
		
		$sql = "
		SELECT DISTINCT(l.serviceid), l.*, l.serviceid AS serviceid, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate, a.adresa1 AS adresa, m.denumire AS echipament    
		FROM service l
		LEFT JOIN clienti c ON l.clientid = c.clientid
		LEFT JOIN adrese a ON l.adresaid = a.adresaid 
		LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
		LEFT JOIN materiale m ON l.materialid = m.materialid
		WHERE l.isActive = 1 " . $finalizate . "" . $where;
		$sql .= " $sort $limit";
		$p = DboService::finder()->findAllBySql($sql);

		if( $count >0 ) {
			$total_pages = ceil($count/$rp);
		} else {
			$total_pages = 0;
		}
		if ($page > $total_pages){
			$page = $total_pages;
		}

		if (count($p) > 0) {
			
			$nr_exec = 0;
			$nr_aprov = 0;
		
			for($i=0; $i<count($p); $i++){	
				
				/*
				$percent = ($p[$i]->countExec != 0) ? ($p[$i]->countExec / $p[$i]->countTotDet ) * 100 : '0';
				$class_color = ($p[$i]->countOrder != 0) ? 'red' : 'green'; 
				$programat = ($p[$i]->countEvent != 0) ? '<span class="icon16 clock with-tip" title="Programata"></span>' : '';				
				
				if ($p[$i]->status == 1) {
					$status = '<span class="icon16 ok"></span>';
				}
				else {
					$status = '<p class="nb-events"><span class="' . $class_color . '" style="width:' . number_format($percent,0) . '%;"></span><span class="perc">' . number_format($percent,0) . ' %</span></p>' . $programat;
				}				
				
				if ($p[$i]->contractid) $nrcontract = 'C-' . $p[$i]->contractid;
				elseif ($p[$i]->solicitareid) $nrcontract = 'S-' . $p[$i]->solicitareid;
				else $nrcontract = '';
				$contract = ($p[$i]->contractid) ? '1' : '0';
				*/
				
				$status_color = "red"; 
				$status_color = ($this->valid->valid_date($p[$i]->data_send_service)) ? "yellow" : $status_color;
				$status_color = ($this->valid->valid_date($p[$i]->data_receive_service)) ? $status_color : "blue";
				$status_color = ($this->valid->valid_date($p[$i]->data_send_client)) ? $status_color : "green";
				
				//echo strtotime($p[$i]->data_send_service);
				
				
				$status = '<p class="nb-events" style="width:50px"><span class="' . $status_color . '"></span></p>';
				
				$data_intrare = ($p[$i]->data_intrare) ? date('d.m.Y', strtotime($p[$i]->data_intrare)) : '';
				$data_send_service = ($p[$i]->data_send_service) ? date('d.m.Y', strtotime($p[$i]->data_send_service)) : '';
				$data_receive_service = ($p[$i]->data_receive_service) ? date('d.m.Y', strtotime($p[$i]->data_receive_service)) : '';
				$data_send_client = ($p[$i]->data_send_client) ? date('d.m.Y', strtotime($p[$i]->data_send_client)) : '';
				
				$rows[] = array (
						'id' => $i,
						'cell' => array(
								'serviceid' => $p[$i]->serviceid,
								'status' => $status,
								'clientid' => $p[$i]->clientid,
								'nume' => $p[$i]->nume,
								'adresaid' => $p[$i]->adresaid,
								'adresa' => $p[$i]->adresa,
								'localitate' => $p[$i]->localitate,
								'echipament' => $p[$i]->echipament,
								'defect' => str_replace(array('\r\n','\r','\n'), '<br/>', $p[$i]->defect),//$p[$i]->defect,
								'mod_rezolvare' => $p[$i]->mod_rezolvare,
								'rezolvare' => $p[$i]->rezolvare,
								'data_intrare' => $data_intrare,
								'data_send_service' => $data_send_service,
								'data_receive_service' => $data_receive_service,
								'data_send_client' => $data_send_client
						),
				);	
			}		
		}
		else {$rows = 0;}

		$this->response['page'] = $page;
		$this->response['total'] = $count;
		$this->response['rows'] = $rows;

		return json_encode($this->response);
	}

	
	protected function getService(){		
		$serviceid = ($this->getPost('serviceid'));
		
		if ($serviceid != null) {
			DboService::strictFields(true);
			/*
			$str_sql = "SELECT c.clientid, a.adresaid, l.*, con.nrcontract, c.deplata - c.achitat AS sold, c.nume AS numeclient, c.nume AS nume, a.adresa1 AS locatie 				
			 FROM clienti c, adrese a, lucrari l 
			 LEFT JOIN contracte con ON l.contractid = con.contractid AND con.isActive=1 WHERE l.lucrareid = '" . $lucrareid . "' 
			 AND a.clientid = l.clientid AND c.clientid = l.clientid AND l.isActive = 1";	
			*/
			$str_sql = "SELECT l.*, l.serviceid AS serviceid, l.clientid AS clientid, c.nume AS nume, l.adresaid AS adresaid, a.localitate AS localitate, a.adresa1 AS adresa, m.denumire AS echipament,
						DATE_FORMAT(l.data_intrare, '%d.%m.%Y') AS data_intrare, DATE_FORMAT(l.data_send_service, '%d.%m.%Y') AS data_send_service, DATE_FORMAT(l.data_receive_service, '%d.%m.%Y') AS data_receive_service,
						DATE_FORMAT(l.data_send_client, '%d.%m.%Y') AS data_send_client, m.denumire AS material, ev.nume AS numefurnizor, c.nume AS numeclient
						FROM service l
						LEFT JOIN clienti c ON l.clientid = c.clientid
						LEFT JOIN adrese a ON l.adresaid = a.adresaid 
						LEFT JOIN furnizori ev ON l.furnizorid = ev.furnizorid
						LEFT JOIN materiale m ON l.materialid = m.materialid
						WHERE l.serviceid = '" . $serviceid . "'";
			
			
			//echo $str_sql;	
			$pac = DboService::finder()->findBySQL($str_sql);
			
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
	
	
	
	protected function saveService(){
		
		// validez prima data drepturile pe CRUD
		
		DboService::strictFields(false);
		//$pac = ($this->getPost("lucrareid")) ? DboLucrari::finder()->findBylucrareid($this->getPost("lucrareid")) : $pac = new DboLucrari();
		if ($this->getPost("serviceid")) {
			//$this->userPerm( $this->getPost("serviceid") );
			//$this->operationPerm(PERM_FISASERVICE, 'U');
			$pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));
			//echo '1';
		}
		else {
			$this->operationPerm(PERM_FISASERVICE, 'C');
			$pac = new DboService();
		}
		
		//validez campurile
		$ErrFields = array();
		$err_msg = "Va rugam completati informatiile obligatorii.";
		
		$this->valid->filled_out(array('clientid', 'adresaid', 'materialid', 'serie'));
		if(!$this->valid->isValid())	$ErrFields = array_merge($ErrFields, $this->valid->getErrFields());

				
		if ($ErrFields){
			$this->response['err'] = TRUE;
			$this->response['msg'] = $err_msg;
			$this->response['errFields'] = $ErrFields;
			return json_encode($this->response);
		}
		//echo '2';

		$pac->angajatid = $this->getPost('angajatid');
		$pac->clientid = $this->getPost('clientid');
		$pac->adresaid = $this->getPost('adresaid');
		$pac->furnizorid = $this->getPost('furnizorid');
		$pac->materialid = $this->getPost('materialid');
		$pac->serie = $this->getPost('serie');
		$pac->factura = $this->getPost('factura');
		$pac->accesorii = $this->getPost('accesorii');
		$pac->garantie = $this->getPost('garantie');
		$pac->alt_furnizor = $this->getPost('alt_furnizor');
		$pac->defect = $this->getPost('defect');
		$pac->accesory_sent = $this->getPost('accesory_sent');
		$pac->rezolvare = $this->getPost('rezolvare');
		$pac->recomandari = $this->getPost('recomandari');
		$pac->mod_rezolvare = $this->getPost('mod_rezolvare');
		$pac->data_intrare = ($this->getPost('data_intrare')) ? datefmt($this->getPost('data_intrare'), "Y-m-d") : 'NULL';
		$pac->data_send_service = ($this->getPost('data_send_service')) ? datefmt($this->getPost('data_send_service'), "Y-m-d") : 'NULL';
		$pac->data_receive_service = ($this->getPost('data_receive_service')) ? datefmt($this->getPost('data_receive_service'), "Y-m-d") : 'NULL';
		$pac->data_send_client = ($this->getPost('data_send_client')) ? datefmt($this->getPost('data_send_client'), "Y-m-d") : 'NULL';
		$pac->cost = $this->getPost('cost');
		$pac->observatii = $this->getPost('observatii');

		$pac->isActive = 1;		
		
		$pac->save();
		
		//echo '3';
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Inregistrare reusita !";
		$this->response['serviceid'] = $pac->serviceid;
		return json_encode($this->response);
	}
	
	
	protected function deleteService()	{	
		$this->operationPerm(PERM_FISASERVICE, 'D');
		$this->userPerm( $this->getPost("serviceid") );
		
		DboService::strictFields(false);
		$pac = DboService::finder()->findByserviceid($this->getPost("serviceid"));
		$pac->isActive = 0;		
		$pac->save();
		
		$this->response['err'] = FALSE;
		$this->response['msg'] = "Operatiune reusita !";
		return json_encode($this->response);
	}	
	
	
	
	protected function searchMatMan(){
		
		DboLucrari_det::strictFields(true);	

		if(strlen(trim($this->getPost("search_key")))>0){
			$man = DboMateriale::finder(array('materialid'=>'id','denumire'=>'value','cost'=>'cost','pret'=>'pret','um'=>'um'))->findAll("denumire LIKE '%?%' OR cod_int LIKE '%?%' AND isActive=1", $this->getPost("search_key"), $this->getPost("search_key"));
		}
		
		if (!empty($man)) {
			$this->response['date'] = $man;
			return json_encode($this->response);
		}
		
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
		
		$serviceid = $this->getPost('serviceid');
		//$path_lucrare = ($serviceid) ? '/lucrari/' . $lucrareid . '/' : '';
		$upload_dir = APP_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid; 
		$upload_url = WEB_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid; 		
	
		$options = array(
			'param_name' => 'files',
			'max_file_size' => 10 * 1024 * 1024,// ,
			'upload_dir' => $upload_dir,
			'upload_url' => $upload_url,
			'image_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx)$/i',
			'accept_file_types' => '/\.(gif|jpe?g|png|pdf|doc|docx|rar|zip)$/i',		
			'image_versions' => array(
                '' => array(
                    // Automatically rotate images based on EXIF meta data:
                    'auto_orient' => true
                ),
                'thumbnail' => array(
                    'crop' => true,
                    'max_width' => 120,
                    'max_height' => 120
                )
            )
          
		);

		//$upload_handler = new UploadHandler($options, true, $messages);
		
		if ($serviceid) {
			$upload_handler = new CustomUploadHandlerFisa($options);
		}
		else {
			$this->response['err'] = FALSE;
			$this->response['msg'] = "Nici o fisa selectata";
			return json_encode($this->response);
		}

		//print_r($upload_handler);
		//echo $upload_url = WEB_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid; 		;//APP_PATH . UPLOAD_PATH . $clientid . '/' . $lucrareid;
	}
		
	
	
	public function outputAlbumFeed()	{
		
		/*
		if (!$this->hasPerm(PERM_IMAGE, 'R')){
			echo 'Nu aveti dreptul de vizualizare al imaginilor si documentelor atasate';
			exit();
		}
		*/
		$serviceid = $this->getPost('serviceid');
		
		if (!$serviceid) return;
		
		DboImage::strictFields(true);
		$sql = "SELECT *, DATE_FORMAT(image_date, '%d.%m.%Y') AS data FROM image WHERE lucrareid = '" . $serviceid . "' AND type = 'service' ORDER BY image_date ASC";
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
		    	$imageUrl = $p[$i]->image_path;
		    	$imageID = $p[$i]->image_id;
		    	$imageThumb = $p[$i]->image_thumb;
				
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
			            	<div id="pic_edit" class="pic_button"><p class="icon16 edit" onClick="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></p></div>
			            	<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" class="icon16 arrow-270" target="blank" title="Descarca imagine"></a></div>
			            	<?php if ($this->hasPerm(PERM_FISASERVICE, 'U')){?>
			            		<div id="pic_delete" class="pic_button"><p href="#" class="icon16 stop" onClick="DeletePic('<?php echo $imageID;?>')"  title="Sterge imagine"></p></div>
			            	<?php }?>
			            </div>
			        </li>			  
		    	<?php 	
		    	}
		    	else {
				?>	
	            <li class="albums" id="<?php echo $imageID;?>">
            		<a class="fancy" href="<?php echo $imageUrl;?>">
            			<div class="image_wrapper">
		            		<img class="thumb" src="<?php echo $imageThumb;?>" />
		            		<div class="img_title"><?php echo $p[$i]->data;?></div>
		            	</div>
            		</a>		            		            
		            <div class="pic_menu">
		            	<div id="pic_edit" class="pic_button"><p class="icon16 edit" onClick="EditPic('<?php echo $imageID;?>')" title="Editeaza imagine"></p></div>
		            	<div id="pic_ceva" class="pic_button"><a href="<?php echo $imageUrl;?>" class="icon16 arrow-270" target="blank" title="Descarca imagine"></a></div>
		            	<?php if ($this->hasPerm(PERM_FISASERVICE, 'U')){?>
		            		<div id="pic_delete" class="pic_button"><p href="#" class="icon16 stop" onClick="DeletePic('<?php echo $imageID;?>')"  title="Sterge imagine"></p></div>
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
		$this->userPerm( $lucrareid);
		
		if($del) {
			$path_lucrare = ($del->lucrareid) ? '/lucrari/' . $del->lucrareid . '/' : '';
			
			
			//$upload_dir = APP_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid;
			//$upload_url = WEB_PATH . UPLOAD_PATH . '/fise_service/' . $serviceid;
			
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
	
		
	
}
		
	class CustomUploadHandlerFisa extends UploadHandler {
	    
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
				$img->type = 'service';
				$img->lucrareid = $pagina->getPost("serviceid");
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
