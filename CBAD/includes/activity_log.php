<?php

function logActivity($conn, $action, $medicine_id, $medicine_name, $user_name, $details) {
    $action = $conn->real_escape_string($action);
    $medicine_name = $conn->real_escape_string($medicine_name);
    $user_name = $conn->real_escape_string($user_name);
    $details = $conn->real_escape_string($details);
    
    $query = "INSERT INTO activity_log (action, medicine_id, medicine_name, user_id, user_name, details) 
              VALUES ('$action', $medicine_id, '$medicine_name', 0, '$user_name', '$details')";
    
    if ($conn->query($query) === TRUE) {
        return true;
    } else {
      
        return false;
    }
}

function getActivityLog($conn, $limit = 10) {
    $limit = intval($limit);
    $query = "SELECT * FROM activity_log ORDER BY created_at DESC LIMIT $limit";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        return $logs;
    }
    return [];
}
?>
