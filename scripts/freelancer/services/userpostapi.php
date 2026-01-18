<?php
class userpostapi extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Projects list  ");
        $this->setTopic("");
        //$this->setText("")
    }
    public function addAction()
    {
        if(isset($_POST)){
            $file = UploadFile($_FILES['files']);
                $_POST['files'] = $file;
          echo insertdata("user_posts",$_POST);

           //var_dump($_POST);
        }
    }

   
   
}