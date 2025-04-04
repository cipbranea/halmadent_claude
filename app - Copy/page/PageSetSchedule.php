<?php

/**
 * page home. the main page
 */
class PageSetSchedule extends PageBase{
	
	
	public $pname = 'setschedule';
	
	public function getCss(){
		return array(
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/main',	
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/ui.jqgrid',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
		    'js/framework/jquery.ux/color-picker/jquery.miniColors',
		);
	}
	
		
	public function getJs(){
		return array(
			'js/framework/jquery.ux/design/html5',
			'js/framework/jquery/jquery-1.7.2.min',
			'js/framework/jquery.ux/ui/js/jquery-ui-1.8.9.custom.min',		
			'js/framework/jquery/jquery.form',
			'js/framework/jquery/json',
			'js/framework/jquery.ux/browser-support/jquery.browser-support',
			//'js/framework/jquery.ux/design/old-browsers',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',
			'js/framework/jquery.ux/design/jquery.contextMenu',
			'js/framework/jquery.ux/design/jquery.simplemodal',
			'js/framework/jquery.ux/design/list',
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/framework/jquery.ux/jqGrid/js/i18n/grid.locale-en',
			'js/framework/jquery.ux/jqGrid/js/jquery.jqGrid.min',
			'js/framework/jquery.ux/jqGrid/js/jquery.jqGrid.fluid',
			'js/framework/jquery.ux/color-picker/jquery.miniColors',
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
	}
	
	
	
	protected function ScheduleLegend(){
		$denumire = $this->getPost("denumire");
		$color = $this->getPost("color");
		$color_font = $this->getPost("color_font");
		
		$val = array();

		for($c = 0; $c < sizeof($denumire); $c++) {        	
        	$val[$c] = array('denumire' => $denumire[$c], 'color' => $color[$c], 'color_font' => $color_font[$c]);
    	}
		//echo json_encode($val);
		
		DboSetari::strictFields(false);
			$a = DboSetari::finder()->findByset_name("event_legend");	
			if (!$a) $a = new DboSetari();
			
			$a->set_name = "event_legend";
			$a->set_option = json_encode($val);			
			$a->save();	
		
		return json_encode($this->response);
	}
	
}

