<?php

include_once 'config.php';

	class Saga{
		
		private $path;
		private $conn;
		private $app;
		
		function __construct($path=null){
			
			//$this->path = ($path) ? $path : SAGA_HOST;
			$host = (!is_null($path)) ? $path : SAGA_HOST1;
			//$this->conn = ibase_connect(SAGA_HOST . "cont_baza.fdb", SAGA_USER, SAGA_PASS, 'ISO8859_1');
			$this->conn = ibase_connect("localhost:" . $host . "cont_baza.fdb", SAGA_USER, SAGA_PASS, 'ISO8859_1');
			if (!$this->conn)	{ 
				die('Error connecting to host: ' . " SAGA_HOST1, SAGA_USER, SAGA_PASS");
			}
			
		}
		
		public function __deconstruct()
		{
			ibase_close ($this->conn);
		}
		
		
		public function getSaga($sql, $single = false){			
			/*
			$cursor = ibase_query($sql);
			$row_array = ibase_fetch_assoc($cursor);
			
			ibase_free_result($cursor);
			ibase_close;
			
			return $row_array;
			*/
			
			$dataArr = array();
			//$host = "svrname:path\filename.GDB";
			//$username = "whatever";
			//$password = "******";
			//$connection = ibase_connect ($host, $username, $password,'ISO8859_1', '100', '1');
			$rid = ibase_query ($this->conn, $sql);
			//if ($rid===false) errorHandle(ibase_errmsg(),$sql);
			$coln = ibase_num_fields($rid);
			$blobFields = array();
			for ($i=0; $i < $coln; $i++) {
				$col_info = ibase_field_info($rid, $i);
				if ($col_info["type"]=="BLOB") $blobFields[$i] = $col_info["name"];
			}
			while ($row = ibase_fetch_assoc ($rid)) {
				foreach ($blobFields as $field_num=>$field_name) {
					$blobid = ibase_blob_open($row[$field_num]);
					$row[$field_num] = ibase_blob_get($blobid,102400);
					ibase_blob_close($blobid);
				}
				$dataArr[] = $row;
			}
			ibase_free_result($rid);
			//ibase_close ($this->conn);
			//print_r($dataArr);
			//echo count($dataArr);
			if (count($dataArr) > 0) {
				$result = ($single) ? arrayToObject($dataArr[0]) : arrayToObject($dataArr);
				return $result;
			}
			else {
				return arrayToObject(array());//false;
			}

		}
		
		
		public function setSaga($sql){
		    
		    $dataArr = array();
		    //$host = "svrname:path\filename.GDB";
		    //$username = "whatever";
		    //$password = "******";
		    //$connection = ibase_connect ($host, $username, $password,'ISO8859_1', '100', '1');
		    $rid = ibase_query ($this->conn, $sql);
		    
		    return $rid;
		    
		}
		
		
		
	}