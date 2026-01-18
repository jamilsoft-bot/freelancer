<?php
class settings extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Account Settings  ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        include "Apps/freelancer/containers/profile-account-setting.php";
    }

   
   
}