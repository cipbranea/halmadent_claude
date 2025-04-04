<?php

/**
 * page patient. the main page
 */
class PageSample extends PageBase implements PageModel{


	public $pname = 'sample';
	
	
	public $permName = 'PERM_SAMPLE';


	public function getCss(){
		return array(
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)			
		);
	}


	public function getJs(){
		return array(			
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname)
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
		parent::pageData();	
		$this->securityRedirect('login');	
		$this->PageAccess();
		
		$s = $this->registry->get("segments");
		$seg = explode('.', $s[1]);
		$this->subpage = $seg[0];
		//print_r($seg);
	}
			
		
}