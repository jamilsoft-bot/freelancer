<?php
class updatejobapi extends JK_Action implements JXK_Action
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
          insertdata("user_experiences",$_POST);
        //   var_dump($_POST);
        }
    }

   
   
}