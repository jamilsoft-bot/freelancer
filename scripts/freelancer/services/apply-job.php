<?php
class applyjob extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Explore Available Jobs ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        include "Apps/freelancer/containers/apply-job.php";
    }

   
   
}