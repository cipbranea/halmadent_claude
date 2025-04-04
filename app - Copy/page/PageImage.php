<?php


/**
 * page image. the main page
 */
class PageImage extends PageBase{	
	
	public $pname = 'image';
	
	
	public $permName = 'PERM_IMAGE';
	
	
	public function getCss(){
		return array(		
			//'js/framework/jquery.ux/fancybox/jquery.fancybox-1.3.4',
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/main',	
			'skin/' . SKIN_NAME . '/css/fancybox',
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'js/framework/jquery.ux/uploader/fineuploader',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
		);
	}
	
	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',		
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/browser-support/jquery.browser-support',
			'js/framework/jquery.ux/design/jquery.accessibleList',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/framework/jquery.ux/fancybox/jquery.fancybox-1.3.4',
			'js/framework/jquery.ux/date.format',			
			'js/framework/jquery.ux/uploader/header',
			'js/framework/jquery.ux/uploader/util',
			'js/framework/jquery.ux/uploader/button',
			'js/framework/jquery.ux/uploader/handler.base',
			'js/framework/jquery.ux/uploader/handler.form',
			'js/framework/jquery.ux/uploader/handler.xhr',
			'js/framework/jquery.ux/uploader/uploader.basic',
			'js/framework/jquery.ux/uploader/dnd',
			'js/framework/jquery.ux/uploader/uploader',			
			'js/framework/jquery.ux/uploader/jquery-plugin',
			
			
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
		
		require_once APP_PATH . 'Zend/Loader.php';
		require_once APP_PATH . 'lib/ImageResize.php';


		Zend_Loader::loadClass('Zend_Gdata');
		Zend_Loader::loadClass('Zend_Gdata_ClientLogin');
		Zend_Loader::loadClass('Zend_Gdata_AuthSub');
		Zend_Loader::loadClass('Zend_Gdata_Photos');
		Zend_Loader::loadClass('Zend_Gdata_Photos_UserQuery');
		Zend_Loader::loadClass('Zend_Gdata_Photos_AlbumQuery');
		Zend_Loader::loadClass('Zend_Gdata_Photos_PhotoQuery');
		Zend_Loader::loadClass('Zend_Gdata_App_Extension_Category');	

		parent::pageData();	
		$this->securityRedirect('login');
		$this->PageAccess();
		
		$ab = DboSetari::finder()->findByset_name('imagistica');
		if (count($ab) > 0) {
			$json = json_decode(stripslashes($ab->set_option), true);
			$gb = new RepGlobal();
			$gb->PicasaUser = 'cipbranea@gmail.com';//$json['picasa_user'];
			$gb->PicasaPass = 'MihaiD@rius13';//$json['picasa_pass'];
			$gb->save();		
		}
		
		$user = $this->getRep('global','PicasaUser');
		$pass = $this->getRep('global','PicasaPass');	
		$application = "neotech-prodent-v1";
		
		try {
			$service = Zend_Gdata_Photos::AUTH_SERVICE_NAME;		
			$httpClient = Zend_Gdata_ClientLogin::getHttpClient($user, $pass, $service);
			$AuthToken = $httpClient->getClientLoginToken();
			
			$client = new Zend_Gdata_HttpClient();
			$httpClient = $client->setClientLoginToken($AuthToken);
			
			$client->setConfig(array('keepalive' => true));
			$_SESSION['AuthToken'] = $AuthToken;
		}
		
		catch (Zend_Gdata_App_AuthException $ae) {
		   echo 'Problem authenticating: ' . $ae->exception() . "\n";
		}
		
		/*catch (Zend_Gdata_App_HttpException $e) {			
			$httpStatus = $e->getResponse()->getStatus();
		    if($httpStatus > 500) {
		    	$video = 'SERVER_ERROR';
		    } else {
		    	$video = 'NOT_AVAILABLE';
		    }
		    			
		    echo "Error: " . $e->getMessage() . "<br />\n";
		    echo "Cod: " . $httpStatus . "<br />\n";
		    if ($e->getResponse() != null) {
		        echo "Body: <br />\n" . $e->getResponse()->getBody() . "<br />\n"; 
	    	}
		}*/
		
		catch (Zend_Gdata_App_Exception $e) {
	    	echo "Error: " . $e->getMessage() . "<br />\n"; 
		}
	}
	
		
	//private	
	
	
	public function ImageType($image_name) {		
		switch(strtolower(substr($image_name, -3))){
			case "peg":
	            return "image/jpeg";
	        break;
	        case "jpg":
	            return "image/jpeg";
	        break;
	        case "png":
	            return "image/png";
	        break;
	        case "gif":
	            return "image/gif";
	        break;
	        case "bmp":
	            return "image/bmp";
	        break;
	    }	
	}
	
	
	public function FileUpload() {

		$allowedExtensions = array("jpeg","jpg","png","bmp","gif","mp4","avi");
		$sizeLimit = 200 * 1024 * 1024;		
		
		$pacientid = $this->getRep('client','ClientID');
		$albumId = $this->CheckforAlbum($pacientid);
		$photoName = date("d.m.Y");
		$photoSummary = "";
		$photoTags = "";
			
		$err = false;
		echo $_FILES;
	
		if (!empty($_FILES)) {
			
			$tempFile = $_FILES['qqfile']['tmp_name'];
			$tempName = $_FILES['qqfile']['name'];
			
			// Validate the file type
			$fileParts = pathinfo($_FILES['qqfile']['name']);
			if (!in_array(strtolower($fileParts['extension']), $allowedExtensions)) {		
				$these = implode(', ', $allowedExtensions);
            	$result = array('error' => 'File has an invalid extension, it should be one of '. $these . '.');	
				$err = true;
			}
			 
			// Validate size
			$size = $_FILES['qqfile']['size'];
			if ($size == 0) {
	            $result = array('error' => 'File is empty');
	            $err = true;
	        }	        
	        if ($size > $sizeLimit) {
	            $result = array('error' => 'File is too large');
	            $err = true;
	        }
	        
	        $image_data = getimagesize($tempFile);
	        $image_width = $image_data[0];
	        
	        if ($image_width > PICASA_MAX_WIDTH) {
	        	// fac resize la 1280
	        	
	        	//verific daca exista folderul de upload temporar, daca nu, il creez		
				if (!$this->getRep('global','TempFolder')) {
					$folder = $this->getRep('global','UploadFolder') . "/" . time();
					mkdir(APP_PATH . $folder, 0777);
					$gb = new RepGlobal();
					$gb->TempFolder = $folder;
					$gb->save();
				}
				else {
					$folder = $this->getRep('global','TempFolder');
				}

				if(move_uploaded_file($tempFile, $folder. '/' . $_FILES['qqfile']['name'])){
					$tempFile = $folder . '/' . $_FILES['qqfile']['name'];
					$resizeObj = new resize($tempFile);
		
					// *** 2) Resize image (options: exact, portrait, landscape, auto, crop)
					$resizeObj -> resizeImage(PICASA_MAX_WIDTH, '', 'auto');
					$resizeObj -> saveImage($folder . '/' . $_FILES['qqfile']['name'], 100);
					$tempFile = $folder . '/' . $_FILES['qqfile']['name'];
				}
 
	        }

			if (!$err) {
				if ($this->UploadImage($tempFile, $tempName, $photoName, $photoSummary, $photoTags, $albumId)){
					$result = array('success' => true);
					echo htmlspecialchars(json_encode($result), ENT_NOQUOTES);
				}
			}
			else {
				echo htmlspecialchars(json_encode($result), ENT_NOQUOTES);
			}

		}	
	}
		
	
	
	public function CheckforAlbum($pacientid) {
		
		//verific daca are album creat	
		DboPacienti::strictFields(true);
		$p = DboPacienti::finder('picasa')->findBypacientid($pacientid);
		
		if ($p->picasa != 0) return $p->picasa;		
		else return $this->CreateAlbum($pacientid);
	}
	
	
	
	public function CreateAlbum($pacientid) {			
		
		DboPacienti::strictFields(false);
		//$sql = "SELECT nume, prenume FROM pacienti"
		$pac = DboPacienti::finder()->findBypacientid($pacientid);		
		$nume = $pac->nume;		
		$prenume = $pac->prenume;	

		$ab = DboSetari::finder()->findByset_name('imagistica');
		if (count($ab) > 0) {
			$json = json_decode($ab->set_option, true);		
			$user = $json['picasa_user'] . "";
			$pass = $json['picasa_pass'] . "";			
		}
		
		//$service = Zend_Gdata_Photos::AUTH_SERVICE_NAME;
	    //$client = Zend_Gdata_ClientLogin::getHttpClient($user, $pass, $service);
	    
		$client = new Zend_Gdata_HttpClient();
		$httpClient = $client->setClientLoginToken($_SESSION['AuthToken']);
	    $album_name = $nume . " " . $prenume;
	    $summary = "descriere";
	    
	    try {
	    	$photos = new Zend_Gdata_Photos($client);
    		$entry = new Zend_Gdata_Photos_AlbumEntry();
    		$entry->setTitle($photos->newTitle($album_name));
    		$entry->setSummary($photos->newSummary($summary));
    		$result = $photos->insertAlbumEntry($entry);
    		
    		if ($result) {
		        $AlbumId = $result->getGphotoId();
		        
		        //salvez in db
		        DboPacienti::strictFields(true);
		        $sSQL = "UPDATE pacienti SET picasa = '" . $AlbumId . "' WHERE pacientid = '" . $pacientid . "'";
		        $pac1 = DboPacienti::finder()->findBySQL($sSQL);				
		        
		        //salvez in rep
		        //$pr = new RepPatient();
				//$pr->Picasa = $AlbumId;
				//$pr->save();	
		        return $AlbumId;	        
		    } else {
		        //echo "Eroare la creare baza de date imagini.";
		        return 0;
		    }    		
	    }
	    
		catch (Zend_Gdata_App_HttpException $e) {			
			$httpStatus = $e->getResponse()->getStatus();
		    if($httpStatus > 500) {
		    	$video = 'SERVER_ERROR';
		    } else {
		    	$video = 'NOT_AVAILABLE';
		    }
		    			
		    echo "Error: " . $e->getMessage() . "<br />\n";
		    echo "Cod: " . $httpStatus . "<br />\n";
		    if ($e->getResponse() != null) {
		        echo "Body: <br />\n" . $e->getResponse()->getBody() . "<br />\n"; 
	    	}
		}
		
		catch (Zend_Gdata_App_Exception $e) {
	    	echo "Error: " . $e->getMessage() . "<br />\n"; 
		}
		
	}
	
	
	
	
	public function UploadImage($imagePath, $imageName, $photoName, $photoSummary = "", $photoTags = "", $albumId = "") {	
		
		//autentificare
		$client = new Zend_Gdata_HttpClient();
		$httpClient = $client->setClientLoginToken($_SESSION['AuthToken']);
		$result = false;
		
		try {
		
			// update the second argument to be CompanyName-ProductName-Version
			$photos = new Zend_Gdata_Photos($client, "neotech-prodent-v1");
			
			$content_type = $this->ImageType($imageName);
			
			$fd = $photos->newMediaFileSource($imagePath);
			$fd->setContentType($content_type);
			
			$photoEntry = $photos->newPhotoEntry();	
			$photoEntry->setMediaSource($fd);
			$photoEntry->setTitle($photos->newTitle($photoName));
			$photoEntry->setSummary($photos->newSummary($photoSummary));
			
			// add some tags
			$keywords = new Zend_Gdata_Media_Extension_MediaKeywords();
			$keywords->setText($photoTags);
			$photoEntry->mediaGroup = new Zend_Gdata_Media_Extension_MediaGroup();
			$photoEntry->mediaGroup->keywords = $keywords;			
			
			// We use the AlbumQuery class to generate the URL for the album
			$albumQuery = new Zend_Gdata_Photos_AlbumQuery;			
			//$albumQuery->setUser($user);
			$albumQuery->setAlbumId($albumId);
			
			$insertedEntry = $photos->insertPhotoEntry($photoEntry, $albumQuery->getQueryUrl());
			
			//echo pentru fineUploader			
			//$result = array('success' => true);
			//echo htmlspecialchars(json_encode($result), ENT_NOQUOTES);
			$result = true;
			return $result;
				
		}
		
		catch (Zend_Gdata_App_HttpException $e) {			
			$httpStatus = $e->getResponse()->getStatus();
		    if($httpStatus > 500) {
		    	$video = 'SERVER_ERROR';
		    } else {
		    	$video = 'NOT_AVAILABLE';
		    }
		    			
		    echo "Error: " . $e->getMessage() . "<br />\n";
		    echo "Cod: " . $httpStatus . "<br />\n";
		    if ($e->getResponse() != null) {
		        echo "Body: <br />\n" . $e->getResponse()->getBody() . "<br />\n"; 
	    	}
		}
		
		catch (Zend_Gdata_App_Exception $e) {
	    	echo "Error: " . $e->getMessage() . "<br />\n"; 
		}
		
	}
	
		

	public function outputAlbumFeed()	{
		/*
		 * Picasa image sizes
		 * 32, 48, 64, 72, 104, 144, 150, 160 + c = cropped
		 * 94, 110, 128, 200, 220, 288, 320, 400, 512, 576, 640, 720, 800, 912, 1024, 1152, 1280, 1440, 1600 + u = uncropped
		 */
				
		
		//se apeleaza la upload complete din js, deci pot sterge si temp folder
		$this->DeleteTempFolder(); 
		
		$pacientid = $this->getPost('pacientid');
		//$albumId = $this->getRep('patient','Picasa');
		
		if ($this->getRep('global','PicasaUser') == ""){
			echo "Nu ati setat contul Picasa";
			return;			
		}
		
		if ($albumId == '0') {
			DboPacienti::strictFields(true);
			$p = DboPacienti::finder('picasa')->findBypacientid($pacientid);
			$albumId = $p->picasa;
		}
		
		if ($albumId == '0')	{
			echo "Nici o imagine adaugata acestui pacient.";
			return;
		}
		else {			    
			$client = new Zend_Gdata_HttpClient();
			$httpClient = $client->setClientLoginToken($_SESSION['AuthToken']);
			
		    $photos = new Zend_Gdata_Photos($client);
		
		    $query = new Zend_Gdata_Photos_AlbumQuery();
		    //$query->setUser($user);
		    $query->setAlbumId($albumId);
		    $query->setImgMax("1280");
		    $query->setThumbsize("104c");
		    //$query->Projection("api");
			
		    try {
			    $albumFeed = $photos->getAlbumFeed($query);
			    echo "<ul class='albums'>\n";
			    foreach ($albumFeed as $entry) {
			        if ($entry instanceof Zend_Gdata_Photos_PhotoEntry) {
			        	//Load thumbnail info
			        	$thumb = $entry->getMediaGroup()->getThumbnail();
			        	$thumbUrl = $thumb[0]->getUrl();  
						$thumbHeight = $thumb[0]->getHeight();  
						$thumbWidth = $thumb[0]->getWidth(); 
						 
			        	// Load Picture Info  
						$mediaArray = $entry->getMediaGroup()->getContent();  
						$ImageUrl = $mediaArray[0]->getUrl();  
						$sImageTitle = $entry->getMediaGroup()->getDescription()->text;  
						$url = $entry->getLink('alternate')->href; 

						?>	
			            <li class="albums">
			            	<div class="img_content" id="<?php echo $entry->getGphotoId();?>">
			            		<a class="fancy" href="<?php echo $ImageUrl;?>" rel="2">
			            		<img class="thumb" src="<?php echo $thumb[0]->getUrl();?>" />
			            		<div class="img_title"><?php echo $entry->getTitle();?></div></a>
			            	</div>			            		            
				            <div class="pic_menu">
				            	<div id="pic_edit" class="pic_button"><a href="#" class="icon16 edit" onClick="EditPic('<?php echo $entry->getGphotoId();?>')" title="Editeaza imagine"></a></div>
				            	<div id="pic_ceva" class="pic_button"><a href="<?php echo $ImageUrl;?>" class="icon16 arrow-270" target="blank" title="Descarca imagine"></a></div>
				            	<div id="pic_delete" class="pic_button"><a href="#" class="icon16 stop" onClick="DeletePic('<?php echo $albumId;?>', '<?php echo $entry->getGphotoId();?>')"  title="Sterge imagine"></a></div>
				            </div>
				        </li>			            
			            <?php             
			        }
			    }
			    echo "</ul><br />\n";
			}		
			
			catch (Zend_Gdata_App_Exception $e) {
		    	echo "Error: " . $e->getMessage() . "<br />\n"; 
			}
		}
	    
	}
	
	
	public function DeleteImage() {
		$albumId = $this->getPost('album');
		$photoId = $this->getPost('image');
		
		$user = $this->getRep('global','PicasaUser');
		$client = new Zend_Gdata_HttpClient();
		$httpClient = $client->setClientLoginToken($_SESSION['AuthToken']);
		
		$photos = new Zend_Gdata_Photos($client);

	    $photoQuery = new Zend_Gdata_Photos_PhotoQuery;
	    $photoQuery->setUser($user);
	    $photoQuery->setAlbumId($albumId);
	    $photoQuery->setPhotoId($photoId);
	    $photoQuery->setType('entry');
	
	    $entry = $photos->getPhotoEntry($photoQuery);
	
	    $photos->deletePhotoEntry($entry, true);

	    $this->response['err'] = false;
		$this->response['msg'] = "";
		return json_encode($this->response);
	}

	
		
}


