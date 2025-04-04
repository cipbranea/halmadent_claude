<?php

class RepDb extends RepBase implements RepModel{


	public $rname = 'db_config';


	function getField(){
		return array(
			'ConfigID',
			'CompanyID',
			'Host',
			'User',
			'Password',
			'Dbname',
			'AllConn',
			'MultiConn'
		);
	}


}