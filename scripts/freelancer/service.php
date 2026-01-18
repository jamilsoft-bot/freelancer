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
  /**
   * Handles registration submissions and starts onboarding flow.
   */
  public function main()
  {
    global $JX_db;

    if (isset($_POST['regbtn'])) {
      $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
      $password = $_POST['password'] ?? '';
      $fullname = sanitizeText($_POST['fullname'] ?? '');
      $accountType = $_POST['account_type'] ?? '';

      if (!$email || $fullname === '' || $password === '' || !in_array($accountType, ['standard', 'premium'], true)) {
        header("Location: register?error=" . urlencode("Please complete all required fields."));
        exit();
      }

      if (strlen($password) < 8) {
        header("Location: register?error=" . urlencode("Password must be at least 8 characters."));
        exit();
      }

      $stmt = $JX_db->prepare("SELECT user_id FROM userlist WHERE email = ?");
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $result = $stmt->get_result();
      if ($result->num_rows > 0) {
        $stmt->close();
        header("Location: register?error=" . urlencode("Email already registered."));
        exit();
      }
      $stmt->close();

      $resetId = random_int(1000000, 9999999);
      $passwordHash = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $JX_db->prepare("INSERT INTO userlist (email, password, fullname, account_type, reset_id) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("ssssi", $email, $passwordHash, $fullname, $accountType, $resetId);

      if (!$stmt->execute()) {
        $stmt->close();
        header("Location: register?error=" . urlencode("Unable to create account. Please try again."));
        exit();
      }

      $userId = $stmt->insert_id;
      $stmt->close();

      $_SESSION['user_id'] = $userId;
      $_SESSION['email'] = $email;

      $resetid = $resetId;
      if ($accountType === 'standard') {
        include "scripts/freelancer/themes/light/welcomepage.php";
      } else {
        include "scripts/freelancer/themes/light/welcomepage2.php";
      }
    }
  }
}

class logout extends JX_Serivce implements JX_service
{
  /**
   * Clears the authenticated session and returns to the login page.
   */
  public function main()
  {
    session_unset();
    session_destroy();
    header("Location: entry?success=" . urlencode("You have been logged out."));
    exit();
  }
}



class jobsearch extends JX_Serivce implements JX_service
{
  public function main()
  {
    include "scripts/freelancer/containers/jobs.php";
  }
}
