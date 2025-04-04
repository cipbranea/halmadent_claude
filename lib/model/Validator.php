<?php

/**
 * Validation helper: version 20100124-01
 */
class Validator {

	
	private $caller;

	
	private $valid = TRUE;

	
	private $errFields = array();
	
	
	function __construct($caller){ 
		$this->caller = $caller;
	}
	
	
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
			if (strlen(trim($value))<1 || ($value == '')){
				$this->errFields[] = $form_vars;
				$this->valid = FALSE;
			}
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
			if(preg_match(
				'/^([a-z0-9])(([-a-z0-9._])*([a-z0-9]))*\@([a-z0-9])' .
				'(([a-z0-9-])*([a-z0-9]))+' .
				'(\.([a-z0-9])([-a-z0-9_-])?([a-z0-9])+)+$/i',
			$this->caller->getPost($address))){
			//	void
			//	$this->valid = true;
			}else{
				$this->valid = FALSE;
				$this->errFields[] = $address;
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
			if(!is_numeric($this->caller->getPost($numbers))){
				$this->valid = FALSE;
				$this->errFields[] = $numbers;
			}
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
			$this->errFields[] = $str1;
			$this->errFields[] = $str2;
			$this->valid = false;
		}
	}
	
	
	/**
	 * CNP validation
	 * PIN: Personal Identification Number
	 * @param array/string $fields
	 */
	public function valid_cnp($fields){
		if(is_array($fields)){
			foreach($fields as $field){
				$this->valid_cnp($field);
			}
		}else{
			$v = $this->caller->getPost($fields);
			$test = (strlen($v)==13 && ( substr($v, 0, 1)==1 || substr($v, 0, 1)==2)) ? true : false;
			if(!$test){
				$this->valid = FALSE;
				$this->errFields[] = $fields;
			}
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
	 * Check is is a corect day
	 * @return
	 * @param string $field
	 */
	public function valid_day($field){
		$date = $this->caller->getPost($field);
		$result = ereg("^[0-9]+$",$date,$trashed);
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
		$result = ereg("^[0-9]+$",$date,$trashed);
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
		$result = ereg("^[0-9]+$",$date,$trashed);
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
		if((strlen($strdate)<8) || (strlen($strdate)>10)){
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
		$f = array_unique($this->errFields);
		return array_unique(array_values($f));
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