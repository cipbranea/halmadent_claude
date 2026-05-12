<?php

class DboHistory extends RecordHistory{

    public function saveItem($arr, $e, $eid, $userId = null){
        $createdBy = $userId ?: (isset($_SESSION['UserID']) ? intval($_SESSION['UserID']) : 0);
        foreach( $arr as $k => $v ){
            $h = new DboHistory();
            $h->Entity      = $e;
            $h->EntityID    = intval($eid);
            $h->Field       = $k;
            $h->OldValue    = $v['old'];
            $h->NewValue    = $v['new'];
            $h->CreatedBy   = $createdBy;
            $h->DateCreated = date('Y-m-d H:i:s');
            $h->save();
        }
    }
}
