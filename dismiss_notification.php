<?php
session_start();

if (isset($_POST['type']) && in_array($_POST['type'], ['add_status', 'update_status', 'delete_status'])) {
    $type = $_POST['type'];
    
    // Remove the last message for the specific type
    if (isset($_SESSION[$type]) && is_array($_SESSION[$type])) {
        // Remove the last message (you can adjust the logic as needed)
        array_pop($_SESSION[$type]);
    }

    // Optionally, if the array is empty, you might want to unset it
    if (empty($_SESSION[$type])) {
        unset($_SESSION[$type]);
    }
}
?>


