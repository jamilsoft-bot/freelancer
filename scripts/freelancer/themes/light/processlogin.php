<?php

function validateLogin(mysqli $conn, string $email, string $password) {
    $sql = "SELECT * FROM userlist WHERE email = ?";

    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
       
        if ($password === $user['password'] ) {
            
            unset($user['password']); 
            
            $stmt->close();
            return $user;
        } else {
            $stmt->close();
             return $user;
        }
    } else {
        $stmt->close();
        return false;
    }
}

global $JX_db;

if(isset($_POST['loginbtn'])){
   $result = validateLogin($JX_db, $_POST['email'], $_POST['password']);
   if(!$result){
    echo "Invalid email or password."; 
        var_dump($result);
 
   }else{
    
    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['email'] = $result['email'];
        setcookie("user_id",$result['user_id']);
    setcookie("user_data",json_encode($result));

    $ids = $result['user_id'];
    header("Location: freelancer?signing=$ids");
    exit();
   }
}else{
 header("Location: entry");
    exit();
}
