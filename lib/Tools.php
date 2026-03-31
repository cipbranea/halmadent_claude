<?php

include_once 'config.php';
include_once 'functions.php';

class Tools{
	
	
	private $app;
	private $db;

	
	private $localMailToFile = false;//true;
	private $localSMSToFile = false;//true;
	
	
	private $localMailPath = 'logs/mail/';
	private $localSMSPath = 'logs/mail/';
	
	
	/**
	 * Constructor...
	 */
    function __construct() { 
		
	}


	public static function isMultiArray($a){
		foreach($a as $v) if(is_array($v)) return TRUE;
		return FALSE;
	}


	public static function prt($v, $end = false){
		echo '<pre>';
		print_r($v);
		echo '</pre>';
		if($end){
			exit();
		}
	}
	
	
	public function initDb() {
		$this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		if ($this->db->connect_error) {
			die('Connect Error (' . $this->db->connect_errno . ') ' . $this->db->connect_error);
		}		
	}
	
	
	public function getSMTP() {
		$this->initDb();		
		$sql = "SELECT set_option FROM setari WHERE set_name = 'email'";
		$result = $this->db->query($sql);

		$dbs = array();
		if($result){
			while ($row = $result->fetch_object()){
				$dbs[] = $row;
				$values = $row->set_option;
				$json = json_decode(htmlspecialchars_decode(stripslashes($values)), true);

				return $json;				
			}
			$result->close();
			$this->db->close();
		}
		else return false;
	}


	public function sendEmail($to, $subject, $body, $template='index', $Name="", $from='', $data = array()){		
	
		$mail_set = $this->getSMTP();
		if (!$mail_set) return false;		
		
		//public function sendEmail($data = array()){
		/*
		$from = $data[from];
		$body = '';
		$subject = $data[Subject];
		$template = $data[Template];
		$to = $data[Email];
		$Name = $data[Cabinet];
		*/

		if(empty($from)){
			$from = NO_REPLAY;
		}
		$mailTplFile = APP_PATH . 'email/' . $template . '.html';
		if(file_exists($mailTplFile)){
			$fc = file_get_contents($mailTplFile);
			$ba = array();
			if(!is_array($body)){
				$ba['content'] = $body;
				$body = $ba;
			}
			$body['WEBSITE'] = WEBSITE;
			if(!empty($data)){
				$body = array_merge($body, $data);
			}	
					
			foreach ($body as $k=>$v){
				$fc = str_replace('['.$k.']', $v, $fc);
			}
			$body = $fc;
		}
		$header = "From: ". $Name . " <" . $from . ">\r\n";
		$header .= "Content-type: text/html\r\n";


			if($this->localMailToFile){
				$fp = APP_PATH . $this->localMailPath . time() . '.mail';
				$fh = fopen($fp, 'w') or die("can't open file");
				$stringData = "mail Header: $header \n";
				$stringData .= "mail To: $to \n";
				$stringData .= "mail Subject: $subject \n";
				$stringData .= "mail Body: $body \n";
				fwrite($fh, $stringData);
				fclose($fh);
				echo 'Email generat: ' . $fp . '<br />';
			}else{
				/*
			//	$SMTPMail = new SMTPClient (SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, $from, $to, $subject, $body);
			//	$SMTPChat = $SMTPMail->SendMail();
				$body = htmlentities($body);
			//	$ar = json_encode(array($to, $subject, $body, $header));	
				$POSTVARS = 'mlt='.base64_encode($body).'&tml='.$to.'&sml='.$subject.'&hmlt='.base64_encode($header);
				$ch = curl_init(EMAIL_LOCAL_PATH);
				curl_setopt($ch, CURLOPT_POST, 1);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $POSTVARS);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
				curl_setopt($ch, CURLOPT_HEADER, 0); 			// DO NOT RETURN HTTP HEADERS
				curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);  // RETURN THE CONTENTS OF THE CALL
				$Rec_Data = curl_exec($ch);
				print_r($Rec_Data);
				if($Rec_Data){
					return true;
				}
				*/
				//print_r($mail_set);
				require_once(APP_PATH.'lib/phpmailer/class.phpmailer.php');
				require_once(APP_PATH.'lib/phpmailer/class.smtp.php');
				$mail  = new PHPMailer();
				$mail->IsSMTP();
				$mail->SMTPAuth  = true;                 #enable SMTP authentication
				$mail->SMTPSecure = "";               #sets the prefix to the server
				$mail->Host  	  = $mail_set['host'];//"smtp.gmail.com";         #sets GMAIL as the SMTP server
				$mail->Port       = $mail_set['port'];//465;                 #set the SMTP port
				$mail->Username   = $mail_set['user'];//"cipbranea@gmail.com";                  #your gmail username
				$mail->Password   = $mail_set['password'];//"MihaiD@rius13";                  #Your gmail password
				$mail->From       = $mail_set['from'];//"cipbranea@gmail.com";                  #your gmail id
				$mail->FromName   = $mail_set['fromname'];//$Name;
				$mail->Subject    = $subject;
				$mail->Body   	  = $body;
				//$mail->WordWrap   = 50;
				$mail->AltBody = 'To view the message, please use an HTML compatible email viewer!';
				$mail->AddAddress($to);//("recipient mail id","recipient name");
				$mail->IsHTML(true); // send as HTML

				/* enable pentru trimitere mail online
				 * */
				if(!$mail->Send()) {
					echo "Mailer Error: " . $mail->ErrorInfo;
					return false;
				}
				else {
					//echo "Message has been sent";
					return true;
				}
			}
		
	}
	
	
	
	public function sendSMS($data = array()){
	    $body = '';
	    //$subject = $data['Subject'];
	    $template = isset($data['Template']) ? $data['Template'] : '';
	    $body = isset($data['Body']) ? $data['Body'] : '';
	    $Telefon = $data['Telefon'];
	    $date = date('Y-m-d H:i');//$data[SendDate];	    
	    $response = false;
	    
	    $mailTplFile = APP_PATH . 'SMS/' . $template . '.txt';
	    if(file_exists($mailTplFile)){
	        $fc = file_get_contents($mailTplFile);

	        foreach ($data as $k=>$v){
	            $fc = str_replace('['.$k.']', $v, $fc);
	        }

	        $body = $fc;
	        //echo $body . "<br>";
	    }
	    
	    
	     $url = "http://localhost/kalkun/index.php/plugin/rest_api/send_sms?";
	     $url.= "phoneNumber=".urlencode($Telefon);
	     $url.= "&uid=".urlencode('2');
	     $url.= "&date=".urlencode($date);
	     $url.= "&message=".urlencode($body);
	     
	     //echo $url . "<br>";
	    
	    // Trimiterea mesajului
	    $trimite = file_get_contents($url);
	    //$trimite = true; //se dezactiveaza pentru productie
	    
	    
	     if($trimite === FALSE) {
	     //echo 'eroare';//aici da eroarea daca e ceva in link
	     }
	     else {
	       $json = json_decode($trimite);
	     }
	     
	    
	    //echo $json->error . "<br/>";
	    $response['send_err'] = "false";//$json->error;//"false";//
	    $response['message'] = $body;
	    
	    return $response;
	  
	    
	}
	
	
	/**
	 * Format a phrase to a seo url construction !
	 */
	public function makeSeoLink($str) {
		$str = str_replace('  ', ' ', $str);
		$str = str_replace('"', '', $str);
		$str = str_replace('/', SEO_SEPARATOR, $str);
		$str = str_replace(' ', SEO_SEPARATOR, $str);
		$str = str_replace(' ', SEO_SEPARATOR, $str);
		$str = str_replace(' ', SEO_SEPARATOR, $str);
		$str = str_replace(',', '', $str);
		$str = str_replace(', ', SEO_SEPARATOR, $str);
		$str = str_replace('&nbsp;', SEO_SEPARATOR, $str);
		return strtolower($str).SEO_EXT;
	}
	
	
	/**
	 * Insert an element into array at specific position
	 *
	 * @param unknown_type $array
	 * @param unknown_type $insert
	 * @param unknown_type $position
	 * @return unknown
	 */
	public function array_insert(&$array, $insert, $position = -1) {
	     $position = ($position == -1) ? (count($array)) : $position ;
	     if($position != (count($array))) {
	          $ta = $array;
	          for($i = $position; $i < (count($array)); $i++) {
	               if(!isset($array[$i])) {
	                    die(print_r($array, 1)."\r\nInvalid array: All keys must be numerical and in sequence.");
	               }
	               $tmp[$i+1] = $array[$i];
	               unset($ta[$i]);
	          }
	          $ta[$position] = $insert;
	          $array = $ta + $tmp;
	          //print_r($array);
	     } else {
	          $array[$position] = $insert;         
	     }
	         
	     ksort($array);
	     return true;
	}

	
	/**
	 * Return the link for a page
	 *
	 * @param String $name
	 * @param Int $index
	 * @param string $lang
	 * @return String
	 */
	public function openPage($name, $index = 0, $lang = NULL) {
		if(!$lang){
			$lang = $this->app->getObject('lang')->getSystemLang();
		}
		$arr_data = '';
		$links = $this->app->getSetting('route');
		
	//	$this->prt($links[$lang]);
		$gasit = FALSE;
		foreach ($links[$lang]  as $key => $val){
			if($key == $name){
				if(is_array($val)){
					$gasit = TRUE;
					$arr_data = $val[$index];
				}else{
					$gasit = TRUE;
					$arr_data = $val;
				}
				break;	
			}
			if($gasit){
				break;
			}
		}
		return $arr_data;
	}
	
  	public function generateRandomString(){
		// Create a random string, leaving out 'o' to avoid confusion with '0'
		$char = strtoupper(substr(str_shuffle('abcdefghjkmnpqrstuvwxyz'), 0, 4));
		// Concatenate the random string onto the random numbers
		// The font 'Anorexia' doesn't have a character for '8', so the numbers will only go up to 7
		// '0' is left out to avoid confusion with 'O'
		$str = rand(1, 7) . rand(1, 7) . $char;		
		return $str;
	}
	
	
	/*
	 * return an array whose elements are shuffled in random order.
	 */
	function arrayShuffle($my_array = array()) {
	  $copy = array();
	  while (count($my_array)) {
	    // takes a rand array elements by its key
	    $element = array_rand($my_array);
	    // assign the array and its value to an another array
	    $copy[$element] = $my_array[$element];
	    //delete the element from source array
	    unset($my_array[$element]);
	  }
	  return $copy;
	}
	
	
	/**
	 * Captcha id generator 
	 */
	public function captchaReset(){
		// Create a random string, leaving out 'o' to avoid confusion with '0'
		$char = strtoupper(substr(str_shuffle('abcdefghjkmnpqrstuvwxyz'), 0, 4));
		// Concatenate the random string onto the random numbers
		// The font 'Anorexia' doesn't have a character for '8', so the numbers will only go up to 7
		// '0' is left out to avoid confusion with 'O'
		$str = rand(1, 7) . rand(1, 7) . $char;
		$_SESSION['captcha_id'] = $str;
	}
	
	
	/**
	 * Function to cut a string
	 * @param string $str
	 * @param int $n
	 * @param string $delim
	 * @return string
	 */
	public function cutString($str, $n, $delim='...') {
		$len = strlen($str);
		if ($len > $n) {
			preg_match('/(.{' . $n . '}.*?)\b/', $str, $matches);
			return rtrim($matches[1]) . $delim;
		} else {
			return $str;
		}
	}
	

}


class t{
	public static function strEnc($str){
		$str = utf8_encode($str);
		$str = htmlentities($str, ENT_NOQUOTES, 'UTF-8');
		$str = addslashes($str);
		return $str;
	}
	public static function strDec($str){
		$str = stripcslashes($str);
		$str = html_entity_decode($str, ENT_NOQUOTES, 'UTF-8');
		$str = utf8_decode($str);
		return $str;
	}
	public static function p($v, $f=false){
		echo "<pre>";print_r ($v);echo "</pre>";if($f)	die('force stop');
	}
	public static function log($message, $level='INFO'){
		if(!DEV_MODE) return;
		if(file_exists(APP_PATH . 'misc/log/debug/')){
			$d = date('y_m_d_H');
			$myFile = APP_PATH . 'misc/log/debug/' . $d . ".log";
			$fh = fopen($myFile, 'a+') or die("can't open file");
			$stringData = $level . ' at ' . date('H:i:s')." - {$message}\n";
			fwrite($fh, $stringData);
			fclose($fh);
		}else{
			die("Location not found: " . APP_PATH . 'misc/log/sql/');
		}
	}
}
