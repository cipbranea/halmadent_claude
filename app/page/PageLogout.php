<?php

class PageLogout extends PageBase{
	
	
	public $pname = 'logout';
	
	public function getCss(){
		return array(
			
		);
	}
	
	public function getJs(){
		return array(
			
		);
	}
	
	
	function render ( $registry ){
		parent::render($registry);
		session_destroy();
		header("Location: " . openPage('home'));
		exit();
	}
	
	

}

