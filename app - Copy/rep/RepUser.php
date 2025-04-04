<?php

class RepUser extends RepBase implements RepModel{


	public $rname = 'user';


	function getField(){
		return array(
			'UserID',
			'Name',
			'Type',
			'Email',
			'Grad',
			'Lista',
			'Acces',
			'IsAdmin',
			'Users',
			'Permissions'
		);
	}


}