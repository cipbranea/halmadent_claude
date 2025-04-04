<?php


/**
 * page patient. the main page
 */
class PageAdmReport extends PageBase implements PageModel{
	
	
	public $pname = 'admReport';

	
	public $permName = 'Report';
	

	public function getCss(){
		return array(
			'js/framework/jquery.ux/browser-support/css/jquery.browser-support',
			'skin/' . SKIN_NAME . '/css/reset',
			'skin/' . SKIN_NAME . '/css/960',
			'skin/' . SKIN_NAME . '/css/jqueryui',
			'skin/' . SKIN_NAME . '/css/main',
			'js/framework/jquery.ux/jqGrid/css/ui.jqgrid',
			'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname)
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
			'js/framework/jquery.ux/design/jquery.accessibleList',
			'js/framework/jquery.ux/design/searchField',
			'js/framework/jquery.ux/design/common',
			'js/framework/jquery.ux/design/standard',
			'js/framework/jquery.ux/design/jquery.tip',
			'js/framework/jquery.ux/design/jquery.hashchange',
			'js/framework/jquery.ux/design/list',
			'js/app',
			'js/forms',
			'js/sw2a',
			'js/page/'.ucfirst($this->pname),
			'js/framework/jquery.ux/jqGrid/js/i18n/grid.locale-en',
			'js/framework/jquery.ux/jqGrid/js/jquery.jqGrid.min',
			//'js/framework/jquery.ux/jqGrid/js/jquery.jqGrid.fluid',
			'js/framework/jquery.ux/flexigrid-1.1/js/flexigrid'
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
	
	
	protected function getGridTotals(){
 
	}

	
}