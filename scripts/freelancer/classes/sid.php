<?php

class SID{
    private $data;
    public function __construct($sid)
    {
        global $JX_db;
        $Inid = intval($sid);
        $sql = "SELECT * FROM `k_student` WHERE `id`=$Inid";

        $this->data = $JX_db->query($sql);
    }
    public function name(){
        $name = mysqli_fetch_assoc($this->data);

        return $name['name'];
    }
}

