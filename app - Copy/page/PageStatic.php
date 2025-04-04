<?php

/**
 * page static. the administration page
 */
class PageStatic extends PageBase{
	
	
	public $pname = 'static';
	
	
	function render ( $registry ){
		parent::render($registry);
		echo $this->pageData();
	}
	
	
	/**
	 * Data for this page !
	 **/
	public function pageData(){
		parent::pageData();
		$r = $this->registry->get('segments');
		/**
		 * finish static HTML content....
		 */
		if(isset($r[1])){
			$s = file_get_contents(APP_PATH . 'web/view/' . SKIN_NAME . '/frm/' . $r[1] . '.phtml');
			eval('?>' . $s . '<?');
		}
	}

}

