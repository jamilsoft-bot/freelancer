<?php

/**
 * Validates user login credentials against the database.
 */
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
        $hashedPassword = $user['password'];

        $passwordMatches = password_verify($password, $hashedPassword);
        $needsRehash = false;

        if (!$passwordMatches && hash_equals($hashedPassword, $password)) {
            $passwordMatches = true;
            $needsRehash = true;
        }

        if ($passwordMatches) {
            if ($needsRehash) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE userlist SET password = ? WHERE user_id = ?");
                if ($updateStmt) {
                    $updateStmt->bind_param("si", $newHash, $user['user_id']);
                    $updateStmt->execute();
                    $updateStmt->close();
                }
            }

            unset($user['password']); 

            $stmt->close();
            return $user;
        }

        $stmt->close();
        return false;
    } else {
        $stmt->close();
        return false;
    }
}

global $JX_db;

if(isset($_POST['loginbtn'])){
   $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
   $password = $_POST['password'] ?? '';

   if (!$email || $password === '') {
       header("Location: entry?error=" . urlencode("Please enter your email and password."));
       exit();
   }

   $result = validateLogin($JX_db, $email, $password);
   if(!$result){
        header("Location: entry?error=" . urlencode("Invalid email or password."));
        exit();
   }

    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['email'] = $result['email'];
    setcookie("user_id",$result['user_id']);
    setcookie("user_data",json_encode($result));

    header("Location: freelancer");
    exit();
}else{
    header("Location: entry");
    exit();
}
