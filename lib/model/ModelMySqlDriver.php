<?php 

/**
 * Microsoft SQL Driver 
 * @author florin
 *
 *
 *	limit	50
 *	start	63
 *	SELECT * FROM (SELECT TOP 50 * FROM (SELECT TOP 113 * FROM [vendorcheckin_dev].[dbo].[GT_Airlines] WHERE Deleted = 0 AND CountryID LIKE '233' ORDER BY [AirlineName] ASC, [CountryID] ASC) as [__inner top table__] ORDER BY [AirlineName] DESC, [CountryID] DESC) as [__outer top table__] ORDER BY [AirlineName] ASC, [CountryID] ASC
 *
 *	limit	50
 *	start	34
 *	SELECT * FROM (SELECT TOP 50 * FROM (SELECT TOP 65 * FROM [vendorcheckin_dev].[dbo].[GT_Airlines] WHERE Deleted = 0 AND CountryID LIKE '233' ORDER BY [AirlineName] DESC, [CountryID] DESC) as [__inner top table__] ORDER BY [AirlineName] ASC, [CountryID] ASC) as [__outer top table__] ORDER BY [AirlineName] DESC, [CountryID] DESC
 *
 *	SELECT * FROM 
 *			(SELECT row_number() OVER (ORDER BY AirportID) AS rownum, * FROM GT_Airports ) AS A
 *		WHERE A.rownum BETWEEN (@Offset) AND (@Offset + @Limit)
 *
 *
 */
class ModelMySqlDriver implements ModelDriverTemplate{
	
	
	private $db;

	
	private $sql = '';
	
	
	private $top = '';
	

	private $whereField;

	
	//private $link = NULL;
	
	
	private $sqlData = null;
	
	
	private $isSingleData = false;
	
	
	private $logSQL = MODEL_SQL_LOG;
	
	
	private $pkVal = 0;
	
	
	private $fields = '*';
	
	
	public function setFields($f){
		if(is_array($f)){
			if(array_keys($f) !== range(0, count($f) - 1)){
				$s = '';
				foreach($f as $fld=>$alias){
					if(is_numeric($fld)){
						$fld = $alias;
					}
					$s .= " $fld as $alias, ";
				}
				$f = substr($s, 0, strlen(trim($s)));
			}else{
				$f = implode(', ' , $f);
			}
		}
		$this->fields = $f;
	}
			
	
	/*public function __construct(){
		if(!$this->link){
			$connInfo = new RepDb();
			if($connInfo->ConfigID>0){
				$DB_NAME = $connInfo->Dbname;
				$this->link = mysql_connect($connInfo->Host, $connInfo->User, $connInfo->Password);
			}else{
				$DB_NAME = DB_NAME;
				$this->link = mysql_connect(DB_HOST, DB_USER, DB_PASS);
			}
		}
		if (!$this->link || !mysql_select_db($DB_NAME, $this->link)) {
    		die('Unable to connect or select database! ' . $DB_NAME);
		}
	}*/
	
	public function __construct(){
		if(!$this->link){
			$connInfo = new RepDb();
			//print_r($connInfo);

				$DB_NAME = DB_NAME;
				$this->link = new mysqli(DB_HOST, DB_USER, DB_PASS);
				mysqli_set_charset($this->link , 'utf8');
				//$this->link = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

		}
		//print_r($this->link) ;
		if (!$this->link || !mysqli_select_db($this->link, $DB_NAME)) {
    		//die('Unable to connect or select database! ' . $DB_NAME);
		}
	}
	

	public function initSql($type){
		switch($type){
			case 'delete':
				$this->sql = "DELETE FROM {$this->getTName()} ";
				break;
			case 'insert':
				$this->sql = "INSERT INTO {$this->getTName()} (";
				break;
			case 'update':
				$this->sql = "UPDATE {$this->getTName()} SET ";
				break;
			case 'findAll':
				$this->sql = "SELECT {$this->fields} FROM {$this->getTName()} ";
				break;
			case 'findComplex':
				/**
				 * add group by
				 */
				$this->sql = "SELECT {$this->fields} FROM {$this->getTName()} [WHERE] [Order] [Limit] [Offset] ";
				break;
			case 'find':
			default:
				$this->sql = "SELECT {$this->top} * FROM {$this->getTName()} ";
				break;
		}
	}
	
	
	public function appendSql($s){
		$this->sql .= $s;
	}
	
	
	public function setupWhere($w){
		if(strlen(trim($w))>0){
			$this->sql .= ' WHERE ' . $w;
		}
	}
	
	
	public function getSql(){
		return $this->sql;
	}

	
	public function setSql($s){
		$this->sql = $s;
	}	
	
	
	public function setLimit($l){
		$this->top = " TOP {$l} ";
	}
	
	
	public function setSingleData($s){
		$this->isSingleData = $s;
	}
	
	
	public function IsSingleData(){
		return $this->isSingleData;
	}
	
	
	public function clearLimit(){
		$this->top = '';
	}
	
	
	public function getPkVal(){
		return $this->pkVal;
	}
	
	
	private function disableStrictMode(){
		if(isset($_SESSION['MySQL_STRICT_DISABLE'])){
			return;
		}
		$link = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
		if (!$link || !mysqli_select_db($link, DB_NAME)) {
    		throw new Exception('Unable to connect or select database!');
		}
		$strictRs = mysqli_query($link, "select @@global.sql_mode as mode");
		$rRs = mysqli_fetch_assoc($strictRs);
    	mysqli_free_result($strictRs);
    	if(strlen(trim($rRs['mode']))>0){
    		mysqli_query("SET @@global.sql_mode= ''", $this->link);
    	}
    	$_SESSION['MySQL_STRICT_DISABLE'] = true;
	}
	

	public function doSql(){
		if(DISABLE_MySQL_STRICT_MODE){
			//$this->disableStrictMode();
		}
		if(!$this->link){
			throw new Exception('Database connection problem');
		}
		try{
			//if($this->logSQL){
			//	$this->logSQL($this->getSql());
			//}
			$result = array();
			
			$rs = mysqli_query($this->link, $this->getSql());
			$no = mysqli_errno($this->link);
			$er = mysqli_error($this->link);
			//echo $no;
			/*
			if($no == 0 && $this->logSQL){
			    $this->logSQL($this->getSql());
			} else {
			    if (DISABLE_MYSQL_ERROR_THROW) {
			        echo "Give up on 1: <b>" . $this->getSql() . "</b></br><pre>";
			        throw new Exception($er, $no);
			    }
			}
			*/
			/*
			if (DISABLE_MYSQL_ERROR_THROW) {
			    echo "Give up on: <b>" . $this->getSql() . "</b></br><pre>";
			    throw new Exception($er, $no);
			}
			*/
		}
		catch (ErrorException $e){
			//ErrorException $e
			//echo "Give up on: <b>" . $this->getSql() . "</b></br><pre>";
			//echo sprintf("An error has been caught\n %s", $e->getMessage());
			//throw new Exception($er, $no);
		    //if (DISABLE_MYSQL_ERROR_THROW) {
		        echo "Give up on: <b>" . $this->getSql() . "</b></br><pre>";
		        throw new Exception($er, $no);
		    //}
		}
/*        
		if($no>0){
				echo "Give up on: <b>" . $this->getSql() . "</b></br><pre>";
				throw new Exception($er, $no);
		}
		else{
		    if($this->logSQL){
		        $this->logSQL($this->getSql());
		    }
		}
*/

		if(gettype($rs)!='boolean'){
    		while ($row = mysqli_fetch_assoc($rs)) {
        		$result[] = $row;
    		}
    		mysqli_free_result($rs);
		}else{
			 $this->pkVal = mysqli_insert_id($this->link);
		}
		$this->sqlData = ($this->isSingleData==true) ? (isset($result[0]) ? $result[0] : $result) : $result;
		
		//if no errors, create log
		if($no == 0 && $this->logSQL){
		    $this->logSQL($this->getSql());
		} else {
		    if (DISABLE_MYSQL_ERROR_THROW) {
		        echo "Give up on 1: <b>" . $this->getSql() . "</b></br><pre>";
		        throw new Exception($er, $no);
		    }
		}
		
		return $this->sqlData;
		
		
	}
	
	
	public function logSql($sql){
	    $sql_arr = explode(' ',trim($sql));
	    $action = strtolower($sql_arr[0]);
	    if ($action == "insert" || $action == "update" || $action == "delete" ){
	        //echo $sql;
	        switch ($action) {
	            case "insert":
	                $tabel = strtolower($sql_arr[2]);
	                break;
	            case "update":
	                $tabel = strtolower($sql_arr[1]);
	                break;
	            case "delete":
	                $tabel= strtolower($sql_arr[2]);
	                break;
	        }	
	        $userid = isset($_SESSION['UserID']) ? $_SESSION['UserID'] : 0;
    	    $date = date('Y-m-d H:i:s');
    	    $query = sprintf('INSERT INTO audit (date, tabel, query, userid) VALUES ("%s", "%s", "%s", %s)', $date, $tabel, $sql, $userid);
    	    //echo $query;
    	    $audit = mysqli_query($this->link, $query);
    		//echo $sql . "<br />"; 
	    }	    
	}
	
}