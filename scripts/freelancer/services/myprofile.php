<?php
class fmyprofile extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    { 
        $this->setTitle("User profile page ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        include "scripts/freelancer/containers/my-profile-feed.php";
    }

   
   
}