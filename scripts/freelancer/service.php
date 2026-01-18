<?php

class freelancer extends JX_Serivce implements JX_service
{

  private function getmain()
  {
    // if (!isset($_SESSION['user_id'])) {

    //   Redirect("entry");
    // } else {
      include "themes/light/land.php";
    // }
  }
  private function checkpaths()
  {
    global $Url;
    $count = count($Url->get_paths());

    if ($count > 1) {
      $path2 = $Url->get_paths();
      $serv = $path2[1];
      $ns = new $serv();
      $ns->main();
    } else {
      $this->getmain();
      //echo $count;
    }
  }
  public function main()
  {
    $this->checkpaths();
  }
  public function is_multi_Url()
  {
    return true;
  }
}


class fdashboard extends JX_Serivce implements JX_service
{

  private function getmain()
  {
    if (!isset($_SESSION['user_id'])) {

      Redirect("entry");
    } else {
      include "themes/light/dashboard.php";
    }
  }
  private function checkpaths()
  {
    global $Url;
    $count = count($Url->get_paths());

    if ($count > 1) {
      $path2 = $Url->get_paths();
      $serv = $path2[1];
      $ns = new $serv();
      $ns->main();
    } else {
      $this->getmain();
      //echo $count;
    }
  }
  public function main()
  {
    $this->checkpaths();
  }
  public function is_multi_Url()
  {
    return true;
  }
}

class fapi extends JX_Serivce implements JX_service
{

  private function getmain()
  {
    $st = isset($_GET['action']) ? $_GET['action'] : "fhome";
    $action = new $st();

    $action->addAction();
  }
  private function checkpaths()
  {
    global $Url;
    $count = count($Url->get_paths());

    if ($count > 1) {
      $path2 = $Url->get_paths();
      $serv = $path2[1];
      $ns = new $serv();
      $ns->main();
    } else {
      $this->getmain();
      //echo $count;
    }
  }
  public function main()
  {
    $this->checkpaths();
  }
  public function is_multi_Url()
  {
    return true;
  }
}


class entry extends JX_Serivce implements JX_service
{
  public function main()
  {

    include "themes/light/pages-login.php";
  }
}


class register extends JX_Serivce implements JX_service
{
  public function main()
  {

    include "themes/light/pages-register.php";
  }
}

class deposit extends JX_Serivce implements JX_service
{
  public function main()
  {

    include "containers/add-fund.php";
  }
}

class fadmin extends JX_Serivce implements JX_service
{
  public function main()
  {

    include "containers/admin.php";
  }
}

class fupdateprofile extends JX_Serivce implements JX_service
{
  public function main()
  {
    $userdata = fetchdata('userlist','user_id',$_SESSION['user_id']);
    include "containers/updateprofile1.php";
  }
}

class addexperience extends JX_Serivce implements JX_service
{
  public function main()
  {
    $userdata = fetchdata('userlist','user_id','0');
    include "containers/add-experience.php";
  }
}

class processlogin extends JX_Serivce implements JX_service
{
  public function main()
  {


    include "themes/light/processlogin.php";
  }
}



class processreg extends JX_Serivce implements JX_service
{
  public function main()
  {
    global $JX_db;

    if (isset($_POST['regbtn'])) {
      // var_dump($_POST);
      //unset($_POST['repeat-password']);
      unset($_POST['cc']);
      unset($_POST['regbtn']);

      $_POST['reset_id'] = random_int(1000000, 9999999);
      $result =  $this->insert($_POST);
      $usertype = $_POST['account_type'];
      $resetid = $_POST['reset_id'];
      if ($usertype == 'standard') {
        include "scripts/freelancer/themes/light/welcomepage.php";
      } else {
        include "scripts/freelancer/themes/light/welcomepage2.php";
      }
    }
  }

  public function insert($data_array)
  {
    global $JX_db;
    $columns = array_keys($data_array);
    $values = array_values($data_array);
    $escaped_values = array_map(function ($value) {
      if (is_string($value)) {
        return "'" . $value . "'";
      }
      return $value;
    }, $values);

    $sql = "INSERT INTO userlist ("
      . implode(", ", $columns)
      . ") VALUES ("
      . implode(", ", $escaped_values)
      . ")";

    if ($JX_db->query($sql)) {
      return true;
    } else {
      return $JX_db->error;
    }
  }
}



class jobsearch extends JX_Serivce implements JX_service
{
  public function main()
  {
    if(isset($_POST)){

     // var_dump($_POST);
    include "themes/light/job-search.php";

    }else{
          include "themes/light/job-list.php";

    }
  }
}