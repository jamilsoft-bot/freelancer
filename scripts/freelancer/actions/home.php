<?php
class fhome extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Welcome ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        
    }
    public function addAction()
    {
        include "Apps/freelancer/containers/home.php";
    }

  

    
}