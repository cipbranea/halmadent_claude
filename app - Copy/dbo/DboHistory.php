<?php

/**
 * Auto Generated Dbo
 *		-	generated at: 2011-09-06 21:44:06
 */
class DboHistory extends RecordHistory{


	public function saveItem($arr, $e, $eid){
		foreach ($arr as $k=>$v){
			$h = new DboHistory();
			$h->Entity = mysql_real_escape_string($e);
			$h->EntityID = mysql_real_escape_string($eid);
			$h->Field = mysql_real_escape_string($k);
			$h->OldValue = mysql_real_escape_string($v['old']);
			$h->NewValue = mysql_real_escape_string($v['new']);
			$h->CreatedBy = mysql_real_escape_string($_SESSION['UserID']);
			$h->save();
		}
	}

}