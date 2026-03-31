<?php

/**
 * Validation helper: version 090504-01
 */
class Validator {

	
	private $caller;

	
	private $valid = TRUE;

	
	private $errFields = array();
	
	
	function __construct($caller){ $this->caller = $caller;}
	
	
	/**
	 * test if a description with html for example is set
	 * @return 
	 * @param object $form_vars
	 */
	public function filled_out_html($form_vars){
		if(is_array($form_vars)){
			foreach ($form_vars as $field){
				$this->filled_out_html($field);
			}
		}else{
			$value = $this->caller->getPost($form_vars);
			$value = str_replace("&nbsp;", "", $value);
			$value = str_replace(" ", "", $value);
			$value = trim($value);
			$value = strip_tags($value);
			$value = trim($value);
			if (strlen($value)<1 || ($value == '')){ 
				$this->errFields[] = $form_vars;
				$this->valid = FALSE;
			}
		}
	}
	
	
	/**
	 * Form fill
	 *
	 * @param Array $form_vars
	 * @return Bool
	 */
	public function filled_out($form_vars){
		if(is_array($form_vars)){
			foreach ($form_vars as $field){
				$this->filled_out($field);
			}
		}else{
			$value = $this->caller->getPost($form_vars);
			if(is_array($value)){
				if(count($value)<1){
					$this->errFields[] = $form_vars;
					$this->valid = FALSE;
				}
			}
			else {
				if (strlen($value)<1 || ($value == '')){ 
					$this->errFields[] = $form_vars;
					$this->valid = FALSE;
				}
			}			
			/*
			if (strlen($value)<1 || ($value == '')){ 
				$this->errFields[] = $form_vars;
				$this->valid = FALSE;
			}
			*/
		}
	}
	
	
	
	/**
	 * Validate email address
	 *
	 * @param String $address
	 * @return bool
	 */
	public function valid_email($address){
		if(is_array($address)){
			foreach($address as $add){
				$this->valid_email($add);
			}
		}else{
			if ((preg_match('/^([a-z0-9])(([-a-z0-9._])*([a-z0-9]))*\@([a-z0-9])(([a-z0-9-])*([a-z0-9]))+' . '(\.([a-z0-9])([-a-z0-9_-])?([a-z0-9])+)+$/i', $this->caller->getPost($address)))){}
			else{ 
				$this->valid = FALSE;
				$this->errFields[] = $address;
			}
		}
	}
	
	
	
	/**
	 * Validate slection
	 *
	 * @param String/Array $keys
	 */
	public function isSelected($selections){
		if(is_array($selections)){
			foreach($selections as $selection){
				$this->isSelected($selection);
			}
		}else{
			if(is_numeric($this->caller->getPost($selections))){
				if(intval($this->caller->getPost($selections)<1)){
					$this->valid = FALSE;
					$this->errFields[] = $selections;
				}
			}else{
				if(strlen($this->caller->getPost($selections))<1){
					$this->valid = FALSE;
					$this->errFields[] = $selections;
				}
			}
		}
	}
	
	
	/**
	 * Validate number
	 *
	 * @param String/Array $address
	 * @return bool
	 */
	public function valid_number($numbers){
		if(is_array($numbers)){
			foreach($numbers as $number){
				$this->valid_number($number);
			}
		}else{
			if($this->caller->getPost($numbers)) {
				if(!is_numeric($this->caller->getPost($numbers))){
					$this->valid = FALSE;
					$this->errFields[] = $numbers;
				}
			}
		}
	}
		
	
	/**
	 * Validate integer
	 *
	 * @param String/Array $address
	 * @return bool
	 */
		
	public function valid_integer($form_vars){
		if(is_array($form_vars)){
			foreach ($form_vars as $field){
				$this->valid_integer($field);
			}
		}else{
			$value = $this->caller->getPost($form_vars);
			if (!ctype_digit($value)){ 
				$this->errFields[] = $form_vars;
				$this->valid = FALSE;
			}
		}
	}

	
	/**
	 * Validate CNP
	 *
	 * @param String/Array $address
	 * @return bool
	 */
	public function valid_CNP($field){
		$cnp = $this->caller->getPost($field);
		$result = false;
		
		if (!is_numeric($cnp) || strlen($cnp)!=13) {
			$result = false;
		}
		else {
			$year = $cnp[1].$cnp[2];
			$mounth = $cnp[3].$cnp[4];
			$day = $cnp[5].$cnp[6];
			if (checkdate($mounth, $day, $year)==false) $result = false;
			
			$sum=$cnp[0]*2 + $cnp[1]*7 + $cnp[2]*9 + $cnp[3]*1 + $cnp[4]*4 + $cnp[5]*6 + $cnp[6]*3 + $cnp[7]*5 + $cnp[8]*8 + $cnp[9]*2 + $cnp[10]*7 + $cnp[11]*9;
			$rest=fmod($sum, 11);
			if ( ($rest<10 && $rest==$cnp[12]) || ($rest==10 && $cnp[12]==1) ) $result = true;
			else $result = false;
		}
		
		if ($result == false) {
			$this->errFields[] = $field;
			$this->valid = FALSE;
		}
	}
	
	/**
	 * Validate Phone
	 *
	 * @param String/Array $address
	 * @return bool
	 */
	public function valid_phone($field){	  
	    $phone = $this->caller->getPost($field);
	    $result = (bool)preg_match('/^07[0-9]{8}$/', $phone);	   
	    if (!$result) {
	        $this->errFields[] = $field;
	        $this->valid = FALSE;
	    }
	}


	/**
	 * Compare 2 fields, and return false if are differnces
	 * @return 
	 * @param string $str1
	 * @param string $str2
	 */
	public function duplicateFields($str1, $str2){
		if(!($this->caller->getPost($str1) === $this->caller->getPost($str2))){
			$this->errFields[] = $str2;
			$this->valid = false;
		}
	}
	
	
	public function validateMinim($field, $length){
		$fieldV = $this->caller->getPost($field);
		if(strlen($fieldV) < $length){
			$this->errFields[] = $field;
			$this->valid = false;
		}
	}

	
	/**
	 * Check captcha code
	 * @return 
	 * @param object $key
	 */
	public function checkCaptcha($field){
		if(!isset($_SESSION['captcha_id']) || ($_SESSION['captcha_id']!=$this->caller->getPost($field))){
			$this->errFields[] = $field;
			$this->valid = FALSE;
		}
	}
	
	
	/**
	 * Check is a corect date
	 * @return 
	 * @param string $field
	 */
		
	public function valid_date($field, $format='DD.MM.YYYY'){
		$date = $this->caller->getPost($field);
		
		if(strlen($date) >= 8 && strlen($date) <= 10){
	        $separator_only = str_replace(array('M','D','Y'),'', $format);
	        $separator = $separator_only[0];
	        if($separator){
	            $regexp = str_replace($separator, "\\" . $separator, $format);
	            $regexp = str_replace('MM', '(0[1-9]|1[0-2])', $regexp);
	            $regexp = str_replace('M', '(0?[1-9]|1[0-2])', $regexp);
	            $regexp = str_replace('DD', '(0[1-9]|[1-2][0-9]|3[0-1])', $regexp);
	            $regexp = str_replace('D', '(0?[1-9]|[1-2][0-9]|3[0-1])', $regexp);
	            $regexp = str_replace('YYYY', '\d{4}', $regexp);
	            $regexp = str_replace('YY', '\d{2}', $regexp);
	            if($regexp != $date && preg_match('/'.$regexp.'$/', $date)){
	                foreach (array_combine(explode($separator,$format), explode($separator,$date)) as $key=>$value) {
	                    if ($key == 'YY') $year = '20'.$value;
	                    if ($key == 'YYYY') $year = $value;
	                    if ($key[0] == 'M') $month = $value;
	                    if ($key[0] == 'D') $day = $value;
	                }
	                if (checkdate($month,$day,$year)) return true;
	            }
	        }
	    }
	    //return false;
	    $this->errFields[] = $field;
		$this->valid = FALSE;
        
	}
	
		
	/**
	 * Check is is a corect day
	 * @return 
	 * @param string $field
	 */
	public function valid_day($field){
		$date = $this->caller->getPost($field);
		$result = preg_match("^[0-9]+$",$date,$trashed);
		if(!($result)){
			$this->errFields[] = $field;
			$this->valid = FALSE;
		}else{
			if(($date<=0)OR($date>31)){
				$this->errFields[] = $field;
				$this->valid = FALSE;
			}
		}
	}
	
	/**
	 * Check is is a corect month
	 * @return 
	 * @param string $field
	 */
	public function valid_month($field){
		$date = $this->caller->getPost($field);
		$result = preg_match("^[0-9]+$",$date,$trashed);
		if(!($result)){
			$this->errFields[] = $field;
			$this->valid = FALSE;
		}else{
			if(($date<=0)OR($date>12)){
				$this->errFields[] = $field;
				$this->valid = FALSE;
			}
		}
	}


	/**
	 * Check if is a valid year
	 * @return 
	 * @param string $field
	 * @param int $diff[optional]
	 */
	public function valid_year($field, $diff = 0){
		$date = $this->caller->getPost($field);
		$result = preg_match("^[0-9]+$",$date,$trashed);
		if(!($result)){
			$this->errFields[] = $field;
			$this->valid = FALSE;
		}else{
			$thisYear = intval(date("Y"));
			if(($date<=$thisYear-100)OR($date>$thisYear-$diff)){
				$this->errFields[] = $field;
				$this->valid = FALSE;
			}
		}
	}
	
	
	
	/**
	 * Compare 2 dates
	 * @return 
	 * @param object $strdate
	 * @param object $nextday[optional]
	 */
	function dateComparation($strdate, $nextday = NULL){
		//echo $strdate;
		
		$show_echo = true;
		if($nextday==NULL){
			$nextday = time(0,0,0,date("m"),date("d")+1,date("Y"));
			$nextdate = date("d/m/Y", $nextday);
		}else{
			$nextdate =$nextday;
		}
	//	echo "<br />---- compare: ".$strdate." with: ".$nextdate." ----------<br />";
	//	Check the length of the entered date value
		if((strlen($strdate)<8)OR(strlen($strdate)>10)){
			if($show_echo){
				trigger_error("Lenght it's not good !");
			}
			$this->valid = FALSE;
		}else{
	//	The entered value is checked for proper date format
			if((substr_count($strdate,"/"))<>2){
				if($show_echo){
					trigger_error("Date is not valid... must have two / !");
				}
				$this->valid = FALSE;
			}else{
				$pos=strpos($strdate,"/");
				$date=substr($strdate,0,($pos));
				$date_a=substr($nextdate,0,($pos));
				$month=substr($strdate,($pos+1),($pos));
				$month_a=substr($nextdate,($pos+1),($pos));
				if(($date<=0)OR($date>31)){
					if($show_echo){
						trigger_error("Day must be from 0 to 31 !");
					}
					$this->valid = FALSE;
				}
				if(($date<$date_a) && $month<=$month_a){
					if($show_echo){
						trigger_error("Day must be greater than ".$date_a);
					}
					$this->valid = FALSE;
				}
			}
			$month=intval(substr($strdate,($pos+1),($pos)));
			$month_a= substr($nextdate,($pos+1),($pos));
			if(($month<=0)OR($month>12)){
				if($show_echo){
					trigger_error("Month must be from 0 to 12 $month");
				}
				$this->valid = FALSE;
			}
			if(($month<=0)OR($month>12)OR($month<$month_a)){
				if($show_echo){
					trigger_error("Month must be greater or equals with ".$month_a);
				}
				$this->valid = FALSE;
			}
			$year=substr($strdate,($pos+4),strlen($strdate));
			if(($year<date("Y"))OR($year>2200)){
				$this->valid = FALSE;
			}
		}
	}
	
	
	/**
	 * Getter for test validation of form
	 *
	 * @return boolean
	 */
	public function isValid(){
		return $this->valid;
	}
	

	/**
	 * Retrive error fields
	 * @return 
	 */
	public function getErrFields(){
		return $this->errFields;
	}


	
	//	must be EOF from here
	
	
	
	
	
	function valid_select($form_vars, $val){
		foreach ($form_vars as $key => $value){
			if ($value == 0){ 
				$this->errFields[] = $key;
				$this->valid = FALSE;
			}
		}
	}
	
	
	
}
?>