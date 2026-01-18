<?php
class fposttask extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Welcome  ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        include "scripts/freelancer/themes/light/post-task.php";
    }

   
   
}