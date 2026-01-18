<?php
class messages extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("See Your Messages in one place  ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        include "scripts/freelancer/containers/messages.php";
    }

   
   
}