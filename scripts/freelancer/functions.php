<?php
function updateData( string $tableName, array $data, string $primaryKeyColumn, $primaryKeyValue): bool {
    global $JX_db;
    $conn = $JX_db;
    if (empty($data)) {
        echo "Error: Data array is empty. Nothing to update.\n";
        return false;
    }

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $setClauses = [];
    $types = '';
    $params = [];

    foreach ($data as $column => $value) {
        $setClauses[] = "`{$column}` = ?";
        
        if (is_int($value)) {
            $types .= 'i';
        } elseif (is_float($value)) {
            $types .= 'd';
        } else {
            $types .= 's';
        }
        
        $params[] = $value;
    }

    $sql = "UPDATE `{$tableName}` SET " . implode(', ', $setClauses) . " WHERE `{$primaryKeyColumn}` = ?";

    if (is_int($primaryKeyValue)) {
        $types .= 'i';
    } elseif (is_float($primaryKeyValue)) {
        $types .= 'd';
    } else {
        $types .= 's';
    }
    $params[] = $primaryKeyValue;


    if ($stmt = $conn->prepare($sql)) {
        $bind_params = array_merge([$types], $params);
        $stmt->bind_param(...$bind_params);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "Success: Record with {$primaryKeyColumn} = '{$primaryKeyValue}' updated successfully.\n";
                $stmt->close();
                return true;
            } else {
                echo "Notice: No rows were updated (data may be the same or key not found).\n";
                $stmt->close();
                return false;
            }
        } else {
            echo "Error executing statement: " . $stmt->error . "\n";
            $stmt->close();
            return false;
        }
    } else {
        echo "Error preparing statement: " . $conn->error . "\n";
        return false;
    }
}

function fetchdata($table,$prikey,$prikeyvalue){
    global $JX_db;
    $sql = "SELECT * FROM $table WHERE $prikey = '$prikeyvalue'";
    $xt = $JX_db->query($sql);
    return $xt->fetch_assoc();
}

  function insertdata($table,$data_array)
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

    $sql = "INSERT INTO $table ("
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

  function fetchuserprofile($id){
    global $JX_db;
    $sql = "SELECT * FROM userlist WHERE user_id = '$id'";
    $xt = $JX_db->query($sql);
    return $xt->fetch_assoc();
}

function fetchTableWithFilter($table,$prikey,$prikeyvalue){
    global $JX_db;
    $sql = "SELECT * FROM $table WHERE $prikey = '$prikeyvalue'";
    return $JX_db->query($sql);
}

function fetchAllRows($table){
    global $JX_db;
    $sql = "SELECT * FROM $table";
    return $JX_db->query($sql);
    
}

function f_delete_item($table,$key){
  global $Url, $JX_db;
  if($Url->get('del') !== null){
      $id = $Url->get('del');
          $code = $Url->get('b');
          $link = "?action=".$Url->get('action');
      echo "<div class='w3-margin-top'>";
      echo "<div class='alert w3-border w3-border-red w3-leftbar alert-dismissible fade show' role='alert'>";
          echo "<strong>Delete Alert!</strong><br> Are you Sure, You want to delete this Item?.<br>";
          echo "<br><a href='$link&yesdel=$id' class='btn btn-danger '>Comfrim Delete</a>";
          echo "<button type='button' class='btn-close w3-white' data-bs-dismiss='alert' aria-label='Close'></button>";
      echo "</div></div>";
      
  }
      if($Url->get('yesdel') !== null){
          $id = $Url->get('yesdel');

          $sql ="DELETE FROM `$table` WHERE `$key`=$id";
          if($JX_db->query($sql)){
              echo "<div class='w3-margin-top'>";
              echo "<div class='alert w3-red alert-dismissible fade show' role='alert'>";
              echo "<strong>Delete Alert!</strong> the Item was successfully deleted.<br>";
              echo "<button type='button' class='btn-close w3-white' data-bs-dismiss='alert' aria-label='Close'></button>";
              echo "</div></div>";
          }
        }
}

$DB_Data = parse_ini_file('.env');
$conn = mysqli_connect($DB_Data['DB_HOST'],$DB_Data['DB_USER'],$DB_Data['DB_PASS'],$DB_Data['DB_NAME']);
function createNotification(
    $conn,
    $user_id,
    $title,
    $body,
    $type,
    $application_id = null,
    $message_id = null,
    $action_url = null
) {
    $stmt = mysqli_prepare($conn, "
        INSERT INTO notifications
        (user_id, application_id, message_id, title, body, type, action_url)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "iiissss",
        $user_id,
        $application_id,
        $message_id,
        $title,
        $body,
        $type,
        $action_url
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return true;
}


function getUserNotifications($conn, $user_id, $limit = 20) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM notifications
        WHERE user_id = ?
        ORDER BY created_at DESC
        LIMIT ?
    ");

    mysqli_stmt_bind_param($stmt, "ii", $user_id, $limit);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $notifications = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);

    return $notifications;
}


function getUnreadNotificationCount($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "
        SELECT COUNT(*) AS total
        FROM notifications
        WHERE user_id = ? AND is_read = 0
    ");

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $row['total'];
}


function markNotificationAsRead($conn, $notification_id, $user_id) {
    $stmt = mysqli_prepare($conn, "
        UPDATE notifications
        SET is_read = 1, is_seen = 1
        WHERE id = ? AND user_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "ii", $notification_id, $user_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}


function markAllNotificationsSeen($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "
        UPDATE notifications
        SET is_seen = 1
        WHERE user_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}


function deleteNotification($conn, $notification_id, $user_id) {
    $stmt = mysqli_prepare($conn, "
        DELETE FROM notifications
        WHERE id = ? AND user_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "ii", $notification_id, $user_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}

// After inserting message
createNotification(
    $conn,
    $receiver_id = null,
    "New Message",
    "You have a new message regarding your application.",
    "message",
    $application_id = null,
    $message_id = null,
    "/chat.php?app=".$application_id
);


function createApplication(
    $conn,
    $user_id,
    $post_id,
    $post_type,
    $cover_letter,
    $bid_amount = null,
    $estimated_duration = null,
    $source = 'bidder'
) {
    $stmt = mysqli_prepare($conn, "
        INSERT INTO applications
        (user_id, post_id, post_type, cover_letter, bid_amount, estimated_duration, source)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "iissdss",
        $user_id,
        $post_id,
        $post_type,
        $cover_letter,
        $bid_amount,
        $estimated_duration,
        $source
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return true;
}


function getApplicationsByPost($conn, $post_id, $post_type) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM applications
        WHERE post_id = ? AND post_type = ?
        ORDER BY created_at DESC
    ");

    mysqli_stmt_bind_param($stmt, "is", $post_id, $post_type);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $applications = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);

    return $applications;
}


function getUserApplications($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM applications
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $applications = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);

    return $applications;
}


function getApplication($conn, $application_id) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM applications
        WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $application_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $application = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $application;
}


function markApplicationViewed($conn, $application_id) {
    $stmt = mysqli_prepare($conn, "
        UPDATE applications
        SET viewed = 1
        WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $application_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}


function updateApplicationStatus(
    $conn,
    $application_id,
    $status,
    $employer_note = null
) {
    $stmt = mysqli_prepare($conn, "
        UPDATE applications
        SET status = ?, employer_note = ?
        WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "ssi", $status, $employer_note, $application_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}


function withdrawApplication($conn, $application_id, $user_id) {
    $stmt = mysqli_prepare($conn, "
        UPDATE applications
        SET status = 'withdrawn'
        WHERE id = ? AND user_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "ii", $application_id, $user_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}


function deleteApplication($conn, $application_id) {
    $stmt = mysqli_prepare($conn, "
        DELETE FROM applications
        WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $application_id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return true;
}

updateApplicationStatus($conn, $app_id = null, 'accepted', 'Welcome onboard!');

createNotification(
    $conn,
    $freelancer_id = null,
    'Application Accepted',
    'Your proposal has been accepted.',
    'status_update',
    $app_id
);


function createEscrow(
    $conn,
    $application_id,
    $employer_id,
    $freelancer_id,
    $amount
) {
    $stmt = mysqli_prepare($conn, "
        INSERT INTO escrows
        (application_id, employer_id, freelancer_id, amount)
        VALUES (?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "iiid",
        $application_id,
        $employer_id,
        $freelancer_id,
        $amount
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return mysqli_insert_id($conn);
}

function fundEscrow(
    $conn,
    $escrow_id,
    $employer_id,
    $amount,
    $method,
    $reference
) {
    mysqli_begin_transaction($conn);

    try {
        // Record payment
        $stmt1 = mysqli_prepare($conn, "
            INSERT INTO payments
            (escrow_id, user_id, amount, payment_type, payment_method, status, reference)
            VALUES (?, ?, ?, 'fund', ?, 'successful', ?)
        ");

        mysqli_stmt_bind_param(
            $stmt1,
            "iidss",
            $escrow_id,
            $employer_id,
            $amount,
            $method,
            $reference
        );

        mysqli_stmt_execute($stmt1);

        // Update escrow
        $stmt2 = mysqli_prepare($conn, "
            UPDATE escrows
            SET status = 'funded'
            WHERE id = ?
        ");

        mysqli_stmt_bind_param($stmt2, "i", $escrow_id);
        mysqli_stmt_execute($stmt2);

        mysqli_commit($conn);
        return true;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}


function releaseEscrow(
    $conn,
    $escrow_id,
    $freelancer_id,
    $amount
) {
    mysqli_begin_transaction($conn);

    try {
        // Log release
        $stmt1 = mysqli_prepare($conn, "
            INSERT INTO payments
            (escrow_id, user_id, amount, payment_type, payment_method, status)
            VALUES (?, ?, ?, 'release', 'wallet', 'successful')
        ");

        mysqli_stmt_bind_param(
            $stmt1,
            "iid",
            $escrow_id,
            $freelancer_id,
            $amount
        );

        mysqli_stmt_execute($stmt1);

        // Update escrow
        $stmt2 = mysqli_prepare($conn, "
            UPDATE escrows
            SET status = 'released'
            WHERE id = ?
        ");

        mysqli_stmt_bind_param($stmt2, "i", $escrow_id);
        mysqli_stmt_execute($stmt2);

        mysqli_commit($conn);
        return true;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}


function refundEscrow(
    $conn,
    $escrow_id,
    $employer_id,
    $amount
) {
    mysqli_begin_transaction($conn);

    try {
        // Log refund
        $stmt1 = mysqli_prepare($conn, "
            INSERT INTO payments
            (escrow_id, user_id, amount, payment_type, payment_method, status)
            VALUES (?, ?, ?, 'refund', 'wallet', 'successful')
        ");

        mysqli_stmt_bind_param(
            $stmt1,
            "iid",
            $escrow_id,
            $employer_id,
            $amount
        );

        mysqli_stmt_execute($stmt1);

        // Update escrow
        $stmt2 = mysqli_prepare($conn, "
            UPDATE escrows
            SET status = 'refunded'
            WHERE id = ?
        ");

        mysqli_stmt_bind_param($stmt2, "i", $escrow_id);
        mysqli_stmt_execute($stmt2);

        mysqli_commit($conn);
        return true;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}


function getEscrow($conn, $escrow_id) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM escrows
        WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $escrow_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    return $data;
}


function createWallet($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "
        INSERT IGNORE INTO wallets (user_id)
        VALUES (?)
    ");

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return true;
}


function getWallet($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM wallets
        WHERE user_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $wallet = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    return $wallet;
}


function creditWallet(
    $conn,
    $user_id,
    $amount,
    $reason,
    $reference = null
) {
    mysqli_begin_transaction($conn);

    try {
        // Lock wallet row
        $wallet = mysqli_fetch_assoc(
            mysqli_query(
                $conn,
                "SELECT * FROM wallets WHERE user_id = $user_id FOR UPDATE"
            )
        );

        $before = $wallet['balance'];
        $after  = $before + $amount;

        // Update balance
        mysqli_query(
            $conn,
            "UPDATE wallets SET balance = $after WHERE user_id = $user_id"
        );

        // Ledger entry
        $stmt = mysqli_prepare($conn, "
            INSERT INTO wallet_transactions
            (wallet_id, user_id, amount, balance_before, balance_after, transaction_type, reason, reference)
            VALUES (?, ?, ?, ?, ?, 'credit', ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iiddiss",
            $wallet['id'],
            $user_id,
            $amount,
            $before,
            $after,
            $reason,
            $reference
        );

        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);
        return true;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}


function debitWallet(
    $conn,
    $user_id,
    $amount,
    $reason,
    $reference = null
) {
    mysqli_begin_transaction($conn);

    try {
        $wallet = mysqli_fetch_assoc(
            mysqli_query(
                $conn,
                "SELECT * FROM wallets WHERE user_id = $user_id FOR UPDATE"
            )
        );

        if ($wallet['balance'] < $amount) {
            throw new Exception("Insufficient balance");
        }

        $before = $wallet['balance'];
        $after  = $before - $amount;

        mysqli_query(
            $conn,
            "UPDATE wallets SET balance = $after WHERE user_id = $user_id"
        );

        $stmt = mysqli_prepare($conn, "
            INSERT INTO wallet_transactions
            (wallet_id, user_id, amount, balance_before, balance_after, transaction_type, reason, reference)
            VALUES (?, ?, ?, ?, ?, 'debit', ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iiddiss",
            $wallet['id'],
            $user_id,
            $amount,
            $before,
            $after,
            $reason,
            $reference
        );

        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);
        return true;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}


function getWalletTransactions($conn, $user_id, $limit = 50) {
    $stmt = mysqli_prepare($conn, "
        SELECT *
        FROM wallet_transactions
        WHERE user_id = ?
        ORDER BY created_at DESC
        LIMIT ?
    ");

    mysqli_stmt_bind_param($stmt, "ii", $user_id, $limit);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);
    return $rows;
}

