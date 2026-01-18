<?php
class updateprofileapi extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Projects list  ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        if(isset($_POST)){
          updateData("userlist",$_POST,"reset_id",$_POST['reset_id']);
        }
    }

   
   
}