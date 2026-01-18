<?php
class company extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Search Available companies  ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function getData(){

    }
    public function addAction()
    {
        include "scripts/freelancer/containers/company-profile.php";
    }

   
   
}