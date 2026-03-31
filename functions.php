<?php

require 'lib/libphonenumber/vendor/autoload.php';

/**
 * Helper function for create a new page !
 *
 * @param string $className
 * @param string $lang
 */
function createNewPage($className, $lang){
	
	if(!AUTOCREATE_OBJECTS){
		die('unable to create ' . $className);
		return;
	}
	
	
	$fileName = str_replace ("Page", "",$className);

//	create page class
	if(!file_exists(APP_PATH . 'app/page/'. $className.'.php')){
		$myFile = APP_PATH . 'app/page/'. $className .'.php';
		$fh = fopen($myFile, 'w') or die("can't open file");
		$template = file_get_contents(APP_PATH . 'template/Page.php');
		$template = strtoupper("Sample", $fileName, $template);
		$template = str_replace("Sample", $fileName, $template);
		$fileName[0] = strtolower($fileName[0]);
		$template = str_replace("sample", $fileName, $template);
		fwrite($fh, $template);
		fclose($fh);
	}

//	create template file
	if(!file_exists(APP_PATH . 'web/view/' . SKIN_NAME . '/' . ucfirst($fileName).'.phtml')){
		$myFile = APP_PATH . 'web/view/' . SKIN_NAME . '/' .  ucfirst($fileName) .'.phtml';
		$fh = fopen($myFile, 'w') or die("can't open file");
		$template = file_get_contents(APP_PATH . 'template/View.phtml');
		$template = str_replace("Sample", $fileName, $template);
		fwrite($fh, $template);
		fclose($fh);
	}

//	lang file
	if(!file_exists(APP_PATH . 'locale/' . SKIN_NAME . '/' . $lang .'/'. $fileName .".lang.php")){
		fopen(APP_PATH . 'locale/' . SKIN_NAME . '/' . $lang .'/'. $fileName .".lang.php", "w");
	}

	$fileName[0] = strtolower($fileName[0]);

//	css file
	if(!file_exists(APP_PATH . 'web/skin/' . SKIN_NAME . '/css/page/' .ucfirst($fileName) .".css")){
		fopen(APP_PATH . 'web/skin/' . SKIN_NAME . '/' .ucfirst($fileName) .".css", "w");
	}

//	js file
	if(!file_exists(APP_PATH . 'web/js/page/' .ucfirst($fileName) .".js")){
		fopen(APP_PATH . 'web/js/page/' .ucfirst($fileName) .".js", "w");
	}
}


/**
 *
 */
function getSystemLang(){
	return DEFAULT_LANG;
}


/**
 * Open a page for a given name and index
 *
 * @param string $page
 * @param int $index
 * @return string
 */
function openPage($page, $index = 0, $hasParams = false){
	$app = $GLOBALS['app'];
	$links = $app->getSetting('route');
	$accept_pages = $app->getSetting('accept_pages');
	if(in_array($page, $accept_pages)){
		return WEB_PATH . $page .'/';
	}
	$lang = SYSTEM_LANG;
	if(MULTILANG){
		$link = WEB_PATH . $lang .'/';
	}else{
		$link = WEB_PATH;
	}
	$pageName = isset($links[$lang][$page]) ? $links[$lang][$page] : "[$page]";
	if(is_array($pageName)){
		$link .= $pageName[$index];
	}else{
		$link .= $pageName;
	}
	if(strlen(SEO_EXT)>0){
		return $hasParams ? ($link.'/') : ($link.SEO_EXT);
	}else{
		return $link.'/';
	}
}

function redirect($page, $die = true){
	header("Location: ".openPage($page));
	if($die) exit();
}

/**
 * Get a element from dictio (localization)
 *
 * @param string $item
 * @return string
 */
function getDictio($item){
	$app = $GLOBALS['app'];
	$item_value = $app->getObject('lang')->getDictioItem($item);
	if(empty($item_value)){
		return "[".$item."]";
	}else{
		return $item_value;
	}
}


/**
 * 	Get index from route by page name and segment
 * @param $page
 * @param $segment
 * @return int
 */
function getIndexBySegment($page, $segment){
	$app = $GLOBALS['app'];
	$route = $app->getSetting('route');
	$arrr = isset($route[DEFAULT_LANG][$page]) ? $route[DEFAULT_LANG][$page] : array();
	$index = -1;
	for($i=0;$i<count($arrr); $i++){
		if($segment==$arrr[$i]){
			$index=$i;
			break;
		}
	}
	return $index;
}


if( !function_exists('json_encode') ) {
    function json_encode($data) {
        $app = $GLOBALS['app'];
        $json = $app->getObject('json');
        return( $json->encode($data) );
    }
}


if( !function_exists('json_decode') ) {
    function json_decode($data) {
        $app = $GLOBALS['app'];
        $json = $app->getObject('json');
        return( $json->decode($data) );
    }
}


/**
 * Get class of current page.
 */
function getCurrentPage(){
	$currentPage = 'PageHome';
	$app = $GLOBALS['app'];
	$segments = $app->getSetting('segments');
	if(!empty($segments)){
		$accept_pages = $app->getSetting('accept_pages');
		if(!empty($accept_pages) && (in_array($segments[0], $accept_pages))){
			$currentPage = 'Page'.ucfirst($segments[0]);
			return $currentPage;
		}
		if(function_exists("customRouting")){
			$page = customRouting();
			if(strlen($page)>0){
				$currentPage = $page;
				return $currentPage;
			}
		}
	//	routing pages...
		$s_url = isset($segments[1]) ? $segments[1] : '';
		$s_url = str_replace( SEO_EXT, '', $s_url);
		$links = $app->getSetting('route');
		$final = 'home';
		$lang = $_SESSION['system_lang'];
		$links = $links[$lang];
		foreach ($links as $item => $link){
			$found = FALSE;
			if(!is_array($link)){
				if($s_url==$link){
					$final = $item;
					break;
				}
			}else{
				foreach ($link as $link_index){
					if($s_url == $link_index){
						$found = true;
						break;
					}
				}
			}
			if($found){
				$final = $item;
				break;
			}
		}
		$currentPage = 'Page'.ucfirst($final);
	}
	return $currentPage;
}

spl_autoload_register(function ($class_name) {
    $classesDir = array (
        APP_PATH . 'app/rep/',
        APP_PATH . 'app/dbo/',
        APP_PATH . 'app/record/',
        APP_PATH . 'app/page/'
    );
    $classesDir[] = APP_PATH . 'lib'.(MODEL_USE_SRC?'-src':'').'/';
    $classesDir[] = APP_PATH . 'lib'.(MODEL_USE_SRC?'-src':'').'/model/';
    $classesDir[] = APP_PATH . 'lib'.(MODEL_USE_SRC?'-src':'').'/phpmailer/';
    foreach ($classesDir as $directory) {
        if (file_exists($directory . $class_name . '.php')) {
            require_once ($directory . $class_name . '.php');
            return;
        }
    }
});
/*
function __autoload($class_name) {
	$classesDir = array (
    	APP_PATH . 'app/rep/',
    	APP_PATH . 'app/dbo/',
    	APP_PATH . 'app/record/',
    	APP_PATH . 'app/page/'
	);
	$classesDir[] = APP_PATH . 'lib'.(MODEL_USE_SRC?'-src':'').'/';
	$classesDir[] = APP_PATH . 'lib'.(MODEL_USE_SRC?'-src':'').'/model/';
	$classesDir[] = APP_PATH . 'lib'.(MODEL_USE_SRC?'-src':'').'/phpmailer/';
	foreach ($classesDir as $directory) {
        if (file_exists($directory . $class_name . '.php')) {
			require_once ($directory . $class_name . '.php');
			return;
        }
    }
}
*/	
	
	//date_convert('28/10/2013 02:00:00', 'Europe/Athens', 'd/m/Y H:i:s', 'UTC', 'YmdHis');
	//date_convert('20131028000000', 'UTC', 'YmdHis', 'Europe/Athens', 'd/m/Y H:i:s');
	//function datefmt($dt, $tz1, $df1, $tz2, $df2) {
	function datefmt($dt, $df2) {
		/*
		 * @param string $dt -date to format
		 * @param string $tz1 - timezone to format
		 * @param string $df1 - original format
		 * @param string $tz2 - timezone result
		 * @param string $df2 - result format
		 * @return string
		 */
		$tz1 = date_default_timezone_get();
		$tz2 = date_default_timezone_get();
		$df1 = "d.m.Y H:i";
		
		if (!$dt) return null;
		
		//verific tipul de data introdusa si pun sufix timpul, daca nu exista
		if (strlen($dt)==10){
			$dt .= " 00:00";
		}	
		// create DateTime object
		$d = DateTime::createFromFormat($df1, $dt, new DateTimeZone($tz1));
		// convert timezone
		$d->setTimeZone(new DateTimeZone($tz2));
		// convert dateformat
		return $d->format($df2);
	}
	
	function date_convert($dt, $tz1, $df1, $tz2, $df2) {
	  $res = '';
	  if(!in_array($tz1, timezone_identifiers_list())) { // check source timezone
	    trigger_error(__FUNCTION__ . ': Invalid source timezone ' . $tz1, E_USER_ERROR);
	  } elseif(!in_array($tz2, timezone_identifiers_list())) { // check destination timezone
	    trigger_error(__FUNCTION__ . ': Invalid destination timezone ' . $tz2, E_USER_ERROR);
	  } else {
	    // create DateTime object
	    $d = date_create_from_format($df1, $dt, new DateTimeZone($tz1));
	    echo $d;
	    // check source datetime
	    if($d) {
	      // convert timezone
	      $d->setTimeZone(new DateTimeZone($tz2));
	      // convert dateformat
	      $res = date_format($d, $df2);
	    } else {
	      trigger_error(__FUNCTION__ . ': Invalid source datetime ' . $dt . ', ' . $df1, E_USER_ERROR);
	    }
	  }
	  return $res;
	}
	

	function curs($tip) {
		
		$doc = new DOMDocument();
		
		if (@$doc->load( 'https://www.bnr.ro/nbrfxrates.xml' )){
			//echo "valid";
			$valute = $doc->getElementsByTagName( "Cube" );
			
			foreach( $valute as $valuta )
			{
				$cursul = $valuta->getElementsByTagName( "Rate" );
				$lungime=$cursul->length;
					
				for($i=0;$i<$lungime;$i=$i+1) {
					$moneda=$cursul->item($i)->getAttribute('currency');
			
					if ($moneda == $tip) {
						return (float)$cursul->item($i)->nodeValue;;
					}
				}
			}
		}
		else {
			//echo "invalid";
			return 0;
		}
	}

	/*
	function PayTotals($pacientid){		
		$p = DboPacienti_stat::finder()->findBystat_pacientid($pacientid);
		$deplata = round($p->stat_deplata, 2);
		$achitat = round($p->stat_achitat, 2);
		$sold = round($deplata-$achitat, 2);
		
		//return array("deplata" => $total_deplata, "achitat" => $total_achitat);
		return array("deplata" => $deplata, "achitat" => $achitat, "sold" => $sold);		
	}
	*/
		
	function stripslashes_deep($value){
	    $value = is_array($value) ?
			array_map('stripslashes_deep', $value) :
 			stripslashes($value);

	    return $value;
	}
		
	
	function stripDiacritics($str) {
	    //return strtr(utf8_decode($str), utf8_decode('ÃƒÂ ÃƒÂ¡ÃƒÂ¢ÃƒÂ£ÃƒÂ¤ÃƒÂ§ÃƒÂ¨ÃƒÂ©ÃƒÂªÃƒÂ«ÃƒÂ¬ÃƒÂ­ÃƒÂ®ÃƒÂ¯ÃƒÂ±ÃƒÂ²ÃƒÂ³ÃƒÂ´ÃƒÂµÃƒÂ¶ÃƒÂ¹ÃƒÂºÃƒÂ»ÃƒÂ¼ÃƒÂ½ÃƒÂ¿Ãƒâ‚¬Ãƒï¿½Ãƒâ€šÃƒÆ’Ãƒâ€žÃƒâ€¡ÃƒË†Ãƒâ€°ÃƒÅ Ãƒâ€¹ÃƒÅ’Ãƒï¿½ÃƒÅ½Ãƒï¿½Ãƒâ€˜Ãƒâ€™Ãƒâ€œÃƒâ€�Ãƒâ€¢Ãƒâ€“Ãƒâ„¢ÃƒÅ¡Ãƒâ€ºÃƒÅ“Ãƒï¿½'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
	    return strtr(utf8_decode($str), utf8_decode('Ã„Æ’ÃƒÂ¢ÃƒÂ®Ãˆâ€ºÃˆâ„¢Ãƒâ€šÃ„â€šÃƒÅ½ÃˆÅ¡ÃˆËœ'), 'aaitsAAITS');
	}
	
	
	function htmlspecialchars_deep($value){
	    $value = is_array($value) ?
			array_map('htmlspecialchars_deep', $value) :
 			htmlspecialchars($value);

	    return $value;
	}
	
	
	function real_escape_string_deep($value){
	    $value = is_array($value) ?
			array_map('real_escape_string_deep', $value) :
			//$a = new DboAchit();
			//$lk = $a->link;
			//$lk->real_escape_string($value);
 			htmlspecialchars($value);

	    return $value;
	}
	
	
	function strLei($No, $sp=',', $pct='.' ) {
	   // numerele literal
	   $na = array ( "", "Unu", "Doi", "Trei", "Patru", "Cinci", "Sase", "Sapte", "Opt", "Noua");
	   $nb = array ( "", "Un",  "Doua", "Trei", "Patru", "Cinci", "Sase", "Sapte", "Opt", "Noua");
	   $nc = array ( "", "Una", "Doua","Trei", "Patru", "Cinci", "Sase", "Sapte", "Opt", "Noua");
	   $nd = array ( "", "Unu", "Doua", "Trei", "Patru", "Cinci", "Sase", "Sapte", "Opt", "Noua");
	
	   // exceptie "saizeci"
	   $ex1 = 'Sai';
	
	   // unitati
	   $ua = array ( "", "Zece", "Zeci", "Zeci","Zeci","Zeci","Zeci","Zeci","Zeci","Zeci");
	   $ub = array ( "", "Suta", "Sute", "Sute","Sute","Sute","Sute","Sute","Sute","Sute");
	   $uc = array ( "", "Mie", "Mii");
	   $ud = array ( "", "Milion", "Milioane");
	   $ue = array ( "", "Miliard", "Miliarde");
	
	   // legatura intre grupuri
	   $lg1 = array ("", "Spre", "Spre", "Spre", "Spre", "Spre", "Spre", "Spre", "Spre", "Spre");
	   $lg2 = array ("", "", "Si",  "Si", "Si", "Si", "Si", "Si", "Si", "Si" );
	
	   // moneda
	   $mon = array ("", " leu", " lei");
	   $ban = array ("", " ban ", " bani ");
	
	   //se elimina $sp din numar
	   $sNo = (string) $No;
	   $sNo = str_replace($sp,"",$sNo);
	
	   //extrag partea intreaga si o completez cu zerouri la stg.
	   $NrI = sprintf("%012s",(string) strtok($sNo,$pct));
	
	   // extrag zecimalele
	   $Zec = (string) strtok($pct);
	   $Zec = substr($Zec . '00',0,2);
	
	   // grupul 4 (miliarde)
	   $Gr = substr($NrI,0,3);
	   $n1 = (integer) $NrI[0];
	   $n2 = (integer) $NrI[1];
	   $n3 = (integer) $NrI[2];
	   $Rez = $nc[$n1] . $ub[$n1];
	   $Rez = ($n2 == 1) ? $Rez . $nb[$n3] . $lg1[$n3] . $ua[$n2] :
	   $Rez . ($n2==6?$ex1:$nc[$n2]) . $ua[$n2] . $lg2[$n2] . 
	      ($Gr=="001"||$Gr=="002"?$nb[$n3]:$nd[$n3]);
	
	   $Rez = ($Gr == "000")?$Rez:(($Gr == "001")?($Rez . $ue[1]):($Rez . $ue[2]));
	
	   // grupul 3 (milioane)
	   $Gr = substr($NrI,3,3);
	   $n1 = (integer) $NrI[3];
	   $n2 = (integer) $NrI[4];
	   $n3 = (integer) $NrI[5];
	   $Rez = $Rez . $sp . $nc[$n1] . $ub[$n1];
	   $Rez = ($n2 == 1)?$Rez . $nb[$n3] . $lg1[$n3] . $ua[$n2]:
	   $Rez . ($n2==6?$ex1:$nc[$n2]) . $ua[$n2] . $lg2[$n2] . 
	      ($Gr=="001"||$Gr=="002"?$nb[$n3]:$nd[$n3]);
	   $Rez = ($Gr == "000")?$Rez:(($Gr == "001")?($Rez . $ud[1]):($Rez . $ud[2]));
	
	   // grupul 2 (mii)
	   $Gr = substr($NrI,6,3);
	   $n1 = (integer) $NrI[6];
	   $n2 = (integer) $NrI[7];
	   $n3 = (integer) $NrI[8];
	   $Rez = $Rez . $sp . $nc[$n1] . $ub[$n1];
	   $Rez = ($n2 == 1)?$Rez . $nb[$n3] . $lg1[$n3] . $ua[$n2]:
	   $Rez . ($n2==6?$ex1:$nc[$n2]) . $ua[$n2] . $lg2[$n2] . 
	      ($Gr=="001"||$Gr=="002"?$nc[$n3]:$nd[$n3]);
	   $Rez = ($Gr == "000")?$Rez:(($Gr == "001")?($Rez . $uc[1]):($Rez . $uc[2]));
	
	   // grupul 1 (unitati)
	   $Gr = substr($NrI,9,3);
	   $n1 = (integer) $NrI[9];
	   $n2 = (integer) $NrI[10];
	   $n3 = (integer) $NrI[11];
	   $Rez = $Rez . $sp . $nc[$n1] . $ub[$n1];
	   $Rez = ($n2 == 1)?($Rez . $nb[$n3] . $lg1[$n3] . $ua[$n2].$mon[2]):($Rez . 
	      ($n2==6?$ex1:$nc[$n2]). $ua[$n2] .
	      ($n3>0?$lg2[$n2]:'') . ($NrI=="000000000001"?($nb[$n3] .$mon[1]):($na[$n3]). $mon[2]));
	
	   if ((integer) $NrI == 0) {$Rez = ""; }
	
	   // banii
	   if ((integer) $Zec>0) {
	      $n2 = (integer) substr($Zec,0,1);
	      $n3 = (integer) substr($Zec,1,1);
	      $Rez .= ' si ';
	      $lg22 = ($n3=='0'?'':$lg2[$n2]);
	      $Rez = ($n2 == 1)?($Rez . $nb[$n3] . $lg1[$n3] . $ua[$n2].$ban[2]):
	      ($Rez . ($n2==6?$ex1:$nc[$n2]) . $ua[$n2] . $lg22 . ($Zec=="01"?($nb[$n3] .
	         $ban[1]):($na[$n3]). $ban[2]));
	   }
	
	   return $Rez;
	}
	
	function encrypt($data){	 
        //$encrypted_text = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5(SALT_KEY), $data, MCRYPT_MODE_CBC, md5(md5(SALT_KEY))));
        $encrypted_text = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5(SALT_KEY), $data, MCRYPT_MODE_CBC, md5(md5(SALT_KEY))));
        return $encrypted_text;
	}

	function decrypt($data){
		$decrypted_text = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5(SALT_KEY), base64_decode($data), MCRYPT_MODE_CBC, md5(md5(SALT_KEY))), "\0");
		return $decrypted_text;
	}
	
	
	function encrypt2($string) {
	    $output = false;
	
	    $encrypt_method = "AES-256-CBC";
	    $secret_key = 'This is my secret key';
	    $secret_iv = 'This is my secret iv';
	
	    // hash
	    $key = hash('sha256', $secret_key);
	    
	    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
	    $iv = substr(hash('sha256', $secret_iv), 0, 16);

        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);	    
	
	    return $output;
	}
	
	
	function decrypt2($string) {
	    $output = false;
	
	    $encrypt_method = "AES-256-CBC";
	    $secret_key = 'This is my secret key';
	    $secret_iv = 'This is my secret iv';
	
	    // hash
	    $key = hash('sha256', $secret_key);
	    
	    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
	    $iv = substr(hash('sha256', $secret_iv), 0, 16);	
	    
	    $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
	
	    return $output;
	}
	
	

    function encrypt1($text)
    {
        return trim(base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, SALT_KEY, $text, MCRYPT_MODE_CBC, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_CBC), MCRYPT_RAND))));
    }

    function decrypt1($text)
    {
        return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, SALT_KEY, base64_decode($text), MCRYPT_MODE_CBC, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_CBC), MCRYPT_RAND)));
    }
    
    
    function maintenance($mode = FALSE){
    	//$GLOBALS[$mode];
    	//echo 'ceva';
		if($mode){
			header('Location: ' . APP_PATH . '/maintenace.php');
			exit;
		}else{
			header('Location: ' . APP_PATH);
			exit;
		}
	}
	
	function star_rating($rate){
		$font_size = "font-size:16px;";
		$red_color = "color:#fd7b12;";
		$grey_color = "color:#ccc;";
		if ($rate == 0){
			$stars = '<i class="fa fa-star" style="'.$grey_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$grey_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$grey_color.$font_size.'"></i>';
		}
		if ($rate == 1){
			$stars = '<i class="fa fa-star" style="'.$red_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$grey_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$grey_color.$font_size.'"></i>';
		}
		if ($rate == 2){
			$stars = '<i class="fa fa-star" style="'.$red_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$red_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$grey_color.$font_size.'"></i>';
		}
		if ($rate == 3){
			$stars = '<i class="fa fa-star" style="'.$red_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$red_color.$font_size.'"></i>';
			$stars.= '<i class="fa fa-star" style="'.$red_color.$font_size.'"></i>';
		}
		return $stars;
	}
	
	function arrayToObject($array) {
		$obj = new stdClass;
		foreach($array as $k => $v) {
			if(strlen($k)) {
				if(is_array($v)) {
					$obj->{strtolower($k)} = arrayToObject($v); //RECURSION
				} else {
					$obj->{strtolower($k)} = rtrim($v);
				}
			}
		}
		return $obj;
	}
		
	function array_to_xml($array, &$xml) {
		foreach($array as $key => $value) {
			if(is_array($value)) {
				if(!is_numeric($key)){
					$subnode = $xml->addChild("$key");
					array_to_xml($value, $subnode);
				} else {
					array_to_xml($value, $xml);
				}
			} else {
				$xml->addChild("$key","$value");
			}
		}
	}
	
	function generateEAN_cucoddesaga($number){
		$code = '5940' . $number;
		$weightflag = true;
		$sum = 0;
		// Weight for a digit in the checksum is 3, 1, 3.. starting from the last digit.
		// loop backwards to make the loop length-agnostic. The same basic functionality
		// will work for codes of different lengths.
		for ($i = strlen($code) - 1; $i >= 0; $i--){
			$sum += (int)$code[$i] * ($weightflag?3:1);
			$weightflag = !$weightflag;
		}
		$code .= (10 - ($sum % 10)) % 10;
		return $code;
	}
	
	function generateEAN($number){
	    
	    $str_length = 8;	    
	    // Left padding if number < $str_length
	    $number = substr("00000000{$number}", -$str_length); 
	    
	    $code = '5940' . $number;
	    $weightflag = true;
	    $sum = 0;
	    // Weight for a digit in the checksum is 3, 1, 3.. starting from the last digit.
	    // loop backwards to make the loop length-agnostic. The same basic functionality
	    // will work for codes of different lengths.
	    for ($i = strlen($code) - 1; $i >= 0; $i--){
	        $sum += (int)$code[$i] * ($weightflag?3:1);
	        $weightflag = !$weightflag;
	    }
	    $code .= (10 - ($sum % 10)) % 10;
	    return $code;
	}
	
	function generateEAN8($number){
	    
	    $str_length = 8;
	    // Left padding if number < $str_length
	    $number = substr("00000000{$number}", -$str_length);
	    
	    $code = '5940' . $number;
	    $weightflag = true;
	    $sum = 0;
	    // Weight for a digit in the checksum is 3, 1, 3.. starting from the last digit.
	    // loop backwards to make the loop length-agnostic. The same basic functionality
	    // will work for codes of different lengths.
	    for ($i = strlen($code) - 1; $i >= 0; $i--){
	        $sum += (int)$code[$i] * ($weightflag?3:1);
	        $weightflag = !$weightflag;
	    }
	    $code .= (10 - ($sum % 10)) % 10;
	    return $code;
	}
	
	function cleanText($value, $allTags = false){	   
	    if (is_array($value) || is_object($value)){
	        $arr = json_decode(json_encode($value), TRUE);//objectToArray($value);
	        $value = array_map('cleanText', $arr);
	    }
	    else{
	        $value = clean_deep($value, $allTags);
	    }	    
	    return $value;	    
	}
	
	function clean_deep($value, $allTags){
	    if ( get_magic_quotes_gpc() )	{
	        $value = htmlspecialchars_decode( stripslashes((string)$value) );
	    }
	    else	{
	        $value = htmlspecialchars_decode( (string)$value );
	    }
	    $cleaned = str_replace(array('\r\n','\r','\n'), '<br/>', $value);
	    if($allTags) $cleaned = str_replace(array('\r\n','\r','\n','<br/>','\\'), '', $value);
	    $cleaned = str_replace("&AMP;", "&", $cleaned);
	    $cleaned = str_replace('&QUOT;', '"', $cleaned);
	    //$cleaned = str_replace('&GT;', '"', $cleaned);
	    return stripslashes($cleaned);
	}
	
	function objectToArray($d) { //unused
	    if (is_object($d)) {
	        // Gets the properties of the given object
	        // with get_object_vars function
	        $d = get_object_vars($d);
	    }
	    
	    if (is_array($d)) {
	        /*
	         * Return array converted to object
	         * Using __FUNCTION__ (Magic constant)
	         * for recursive call
	         */
	        return array_map(__FUNCTION__, $d);
	    }
	    else {
	        // Return array
	        return $d;
	    }
	}
	
	
	function object_2_array($data) //unused
	{
	    if(is_object($data))
	    {
	        $result = array();
	        foreach ($data as $key => $value)
	        {
	            $result[$key] = object_2_array($value);
	        }
	        return $result;
	    }
	    return $data;
	}
	
	/*
	function formatPhone_test($number, $format = "E164", $country = "RO" ){
	    
	    if ( strlen($number < 6) ){
	        return false;
	    }
	    
	    $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
	    
	    try {
	        $NumberProto = $phoneUtil->parse($number, $country);            //with default country
	        $validNumber = $phoneUtil->isValidNumber($NumberProto);                 //returns true
	        $phoneNumberType = $phoneUtil->getNumberType($NumberProto); // 0 fixed, 1 mobile
	        if ($format == "E164") $formattedNumber = $phoneUtil->format($NumberProto, \libphonenumber\PhoneNumberFormat::E164);
	        if ($format == "INT") $formattedNumber = $phoneUtil->format($NumberProto, \libphonenumber\PhoneNumberFormat::INTERNATIONAL);
	        if ($format == "NAT") $formattedNumber = $phoneUtil->format($NumberProto, \libphonenumber\PhoneNumberFormat::NATIONAL);
	    } catch (NumberParseException $e) {
	        echo $e;
	    }
	    
	    if ($validNumber){
	    //$phoneNumberType = $phoneUtil->getNumberType($NumberProto); // 0 fixed, 1 mobile	    
	       return array('mobile' => $phoneNumberType, 'number' => str_replace(' ', '', $formattedNumber) );	
	    }
	   
	}
	*/
		
	
	function formatPhone($number, $format = "E164", $country = "RO" ){
	    
	    if ( strlen($number < 6) ){
	        return false;
	    }
	    
	    $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
	    
	    try {
	        $NumberProto = $phoneUtil->parse($number, $country);
	    } catch (NumberParseException $e) {
	        //echo $e;
	        return false;
	    }
	    
	    /*
	    try {
	       $validNumber = $phoneUtil->isValidNumber($NumberProto);
	    } catch (NumberParseException $e) {
	        //echo $e;
	        return false;
	    }
	    */
	    
	    $validNumber = $phoneUtil->isValidNumber($NumberProto);
	    
	    //echo $validNumber;
	    
	    //echo $NumberProto;
	    if ($validNumber){
	        $phoneNumberType = $phoneUtil->getNumberType($NumberProto); // 0 fixed, 1 mobile
	        
	        if ($format == "E164") $formattedNumber = $phoneUtil->format($NumberProto, \libphonenumber\PhoneNumberFormat::E164);
	        if ($format == "INT") $formattedNumber = $phoneUtil->format($NumberProto, \libphonenumber\PhoneNumberFormat::INTERNATIONAL);
	        if ($format == "NAT") $formattedNumber = $phoneUtil->format($NumberProto, \libphonenumber\PhoneNumberFormat::NATIONAL);
	        
	        return array('mobile' => $phoneNumberType, 'number' => str_replace(' ', '', $formattedNumber) );
	    }
	    else {
	        return false;
	    }
	    
	}
	
	function DrawSelectJudet($name, $id, $class, $selected = ''){
	    echo '<select name="' . $name . '" id="' . $id . '" class="' . $class . '">';
	    $judete1 = array('Alba','Arad','Argeș','Bacău','Bihor','Bistrița-Năsăud','Botoșani','Brăila','Brașov','București','Buzău','Călărași','Caraș-Severin',
	        'Cluj','Constanța','Covasna','Dâmbovița','Dolj','Galați','Giurgiu','Gorj','Harghita','Hunedoara','Ialomița','Iași','Ilfov','Maramureș',
	        'Mehedinți','Mureș','Neamț','Olt','Prahova','Sălaj','Satu Mare','Sibiu','Suceava','Teleorman','Timiș','Tulcea','Vâlcea',
	        'Vaslui','Vrancea');
	    echo '<option value="">-selectati-</option>';
	    foreach (arr_judete() as $k => $v){
	        echo '<option value="'.$k.'"';
	        if ($k == $selected) echo 'selected';
	        echo '>'.$v.'</option>';
	    }
	    echo '</select>';
	}
	
	function arr_judete(){
    	$judete1 = array(
    	    'AB'=>'Alba',
    	    'AR'=>'Arad',
    	    'AG'=>'Argeș',
    	    'BC'=>'Bacău',
    	    'BH'=>'Bihor',
    	    'BN'=>'Bistrița-Năsăud',
    	    'BT'=>'Botoșani',
    	    'BR'=>'Brăila',
    	    'BV'=>'Brașov',
    	    'B'=>'București',
    	    'BZ'=>'Buzău',
    	    'CL'=>'Călărași',
    	    'CS'=>'Caraș-Severin',
    	    'CJ'=>'Cluj',
    	    'CT'=>'Constanța',
    	    'CV'=>'Covasna',
    	    'DB'=>'Dâmbovița',
    	    'DJ'=>'Dolj',
    	    'GL'=>'Galați',
    	    'GR'=>'Giurgiu',
    	    'GJ'=>'Gorj',
    	    'HR'=>'Harghita',
    	    'HD'=>'Hunedoara',
    	    'IL'=>'Ialomița',
    	    'IS'=>'Iași',
    	    'IF'=>'Ilfov',
    	    'MM'=>'Maramureș',
    	    'MH'=>'Mehedinți',
    	    'MS'=>'Mureș',
    	    'NT'=>'Neamț',
    	    'OT'=>'Olt',
    	    'PH'=>'Prahova',
    	    'SJ'=>'Sălaj',
    	    'SM'=>'Satu Mare',
    	    'SB'=>'Sibiu',
    	    'SV'=>'Suceava',
    	    'TR'=>'Teleorman',
    	    'TM'=>'Timiș',
    	    'TL'=>'Tulcea',
    	    'VL'=>'Vâlcea',
    	    'VS'=>'Vaslui',
    	    'VN'=>'Vrancea'
    	);
    	$judete = array(
    	    'AB'=>'Alba',
    	    'AR'=>'Arad',
    	    'AG'=>'Arges',
    	    'BC'=>'Bacau',
    	    'BH'=>'Bihor',
    	    'BN'=>'Bistrita-Nasaud',
    	    'BT'=>'Botosani',
    	    'BR'=>'Braila',
    	    'BV'=>'Brasov',
    	    'B'=>'Bucuresti',
    	    'BZ'=>'Buzau',
    	    'CL'=>'Calarasi',
    	    'CS'=>'Caras-Severin',
    	    'CJ'=>'Cluj',
    	    'CT'=>'Constanta',
    	    'CV'=>'Covasna',
    	    'DB'=>'Dambovita',
    	    'DJ'=>'Dolj',
    	    'GL'=>'Galati',
    	    'GR'=>'Giurgiu',
    	    'GJ'=>'Gorj',
    	    'HR'=>'Harghita',
    	    'HD'=>'Hunedoara',
    	    'IL'=>'Ialomita',
    	    'IS'=>'Iasi',
    	    'IF'=>'Ilfov',
    	    'MM'=>'Maramures',
    	    'MH'=>'Mehedinti',
    	    'MS'=>'Mures',
    	    'NT'=>'Neamt',
    	    'OT'=>'Olt',
    	    'PH'=>'Prahova',
    	    'SJ'=>'Salaj',
    	    'SM'=>'Satu Mare',
    	    'SB'=>'Sibiu',
    	    'SV'=>'Suceava',
    	    'TR'=>'Teleorman',
    	    'TM'=>'Timis',
    	    'TL'=>'Tulcea',
    	    'VL'=>'Valcea',
    	    'VS'=>'Vaslui',
    	    'VN'=>'Vrancea'
    	    
    	);
    	    return $judete;
	}
	
	function convertJudet($judet, $type, $single = false){
	    $judete = array(
	        ''=>'',
	        'AB'=>'Alba',
	        'AR'=>'Arad',
	        'AG'=>'Arges',
	        'BC'=>'Bacau',
	        'BH'=>'Bihor',
	        'BN'=>'Bistrita-Nasaud',
	        'BT'=>'Botosani',
	        'BR'=>'Braila',
	        'BV'=>'Brasov',
	        'B'=>'Bucuresti',
	        'BZ'=>'Buzau',
	        'CL'=>'Calarasi',
	        'CS'=>'Caras-Severin',
	        'CJ'=>'Cluj',
	        'CT'=>'Constanta',
	        'CV'=>'Covasna',
	        'DB'=>'Dambovita',
	        'DJ'=>'Dolj',
	        'GL'=>'Galati',
	        'GR'=>'Giurgiu',
	        'GJ'=>'Gorj',
	        'HR'=>'Harghita',
	        'HD'=>'Hunedoara',
	        'IL'=>'Ialomita',
	        'IS'=>'Iasi',
	        'IF'=>'Ilfov',
	        'MM'=>'Maramures',
	        'MH'=>'Mehedinti',
	        'MS'=>'Mures',
	        'NT'=>'Neamt',
	        'OT'=>'Olt',
	        'PH'=>'Prahova',
	        'SJ'=>'Salaj',
	        'SM'=>'Satu Mare',
	        'SB'=>'Sibiu',
	        'SV'=>'Suceava',
	        'TR'=>'Teleorman',
	        'TM'=>'Timis',
	        'TL'=>'Tulcea',
	        'VL'=>'Valcea',
	        'VS'=>'Vaslui',
	        'VN'=>'Vrancea'
    	);
	    if ($single){
	        return $judete[$judet];
	    }
	    else {
        	foreach ($judete as $key => $value) {
        	    if ($type == "long") {
        	        if ($key == $judet) return $value;
        	    }
        	    else{
        	        return $key;
        	    }
        	    /*
        	    if ($type == "short"){
        	        if ($value == $judet) return $key;
        	    }
        	    */
        	}
	    }
    	
    	
    }
    
    function strip_diacritics($string){

        $table = array(
            'Š'=>'S', 'š'=>'s', 'Ð'=>'Dj', 'Ž'=>'Z', 'ž'=>'z', 'C'=>'C', 'c'=>'c', 'C'=>'C', 'c'=>'c',
            'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
            'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O',
            'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss',
            'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c', 'è'=>'e', 'é'=>'e',
            'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o',
            'ô'=>'o', 'õ'=>'o', 'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'ý'=>'y', 'þ'=>'b',
            'ÿ'=>'y', 'R'=>'R', 'Ș'=>'S', 'ș'=>'s', 'Ț'=>'T', 'ț'=>'t', 'r'=>'r', "'"=>'-', '"'=>'-'
        );
        
        $normalized = strtr($string, $table);
        return $normalized;
    }
    
    function getNumeById(array $angajati, $id_cautat) {
        // Separă ID-urile dacă sunt furnizate ca șir separat prin virgulă
        $id_list = is_string($id_cautat) ? explode(',', $id_cautat) : [$id_cautat];
        
        $nume_list = [];
        
        // Caută fiecare ID în array-ul de angajați
        foreach ($id_list as $id) {
            $id = trim($id); // Elimină spațiile albe
            $found = false;
            foreach ($angajati as $a) {
                if ($a['angajatid'] === $id) {
                    $nume_list[] = $a['nume'];
                    $found = true;
                    break;
                }
            }
            // Dacă ID-ul nu este găsit, adaugă null
            if (!$found) {
                $nume_list[] = null;
            }
        }
        
        // Elimină valorile null și unește numele cu virgulă
        $nume_list = array_filter($nume_list, function($value) { return $value !== null; });
        return !empty($nume_list) ? implode(',', $nume_list) : null;
    }
    