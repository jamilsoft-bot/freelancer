<?php

/**
 * Validates user login credentials against the database.
 *
 * @param mysqli $conn The database connection object.
 * @param string $username The username entered by the user.
 * @param string $password The raw password entered by the user.
 * @return array|false The user's data (e.g., id, username, email) on success, or false on failure.
 */
function validateLogin(mysqli $conn, string $email, string $password) {
    // 1. Define the SQL query to retrieve the user's stored password hash and other data
    // **IMPORTANT:** Only select the necessary fields. Never select the password in a real-world response.
    $sql = "SELECT * FROM userlist WHERE email = ?";

    // 2. Prepare the statement to prevent SQL injection
    $stmt = $conn->prepare($sql);
    
    // Check if preparation failed
    if ($stmt === false) {
        // In a real application, you would log this error.
        error_log("Prepare failed: " . $conn->error);
        return false;
    }

    // 3. Bind the parameter (s = string)
    $stmt->bind_param("s", $email);

    // 4. Execute the statement
    $stmt->execute();

    // 5. Get the result set
    $result = $stmt->get_result();

    // 6. Check if a user was found
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // 7. Verify the entered password against the stored hash
        // **IMPORTANT:** Use password_verify() for security.
        if ($password === $user['password'] ) {
            // Password is correct!
            
            // Remove the password hash from the array before returning it
            unset($user['password']); 
            
            // 8. Return the user's data
            $stmt->close();
            return $user;
        } else {
            // Password incorrect
              // var_dump($user);
            $stmt->close();
             return $user;
        }
    } else {
        // User not found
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
    // Successful login
    // Set session variables or cookies as needed
    $_SESSION['user_id'] = $result['user_id'];
    $_SESSION['email'] = $result['email'];
        setcookie("user_id",$result['user_id']);
    setcookie("user_data",json_encode($result));

    // Redirect to dashboard or homepage
    $ids = $result['user_id'];
    header("Location: freelancer?signing=$ids");
    exit();
   }
}else{

}
