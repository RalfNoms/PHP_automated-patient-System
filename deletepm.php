<?php
session_start();
include "db_pm.php";

$id = $_GET["id"];

// Initialize delete_status as an array if it isn't already
if (!isset($_SESSION['delete_status']) || !is_array($_SESSION['delete_status'])) {
    $_SESSION['delete_status'] = [];
}

// Fetch the patient's details before deleting
$sql = "SELECT school_id, full_name FROM patient_db WHERE id=?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();

if ($patient) {
    // Proceed to delete the patient
    $sqlDelete = "DELETE FROM patient_db WHERE id=?";
    $stmtDelete = $connection->prepare($sqlDelete);
    $stmtDelete->bind_param("i", $id);
    $resultDelete = $stmtDelete->execute();

    if ($resultDelete) {
        // Add a message to the session variable with the patient's details
        $_SESSION['delete_status'][] = "You deleted patient: <strong>{$patient['full_name']}</strong> School ID: <strong>{$patient['school_id']}</strong>";
    } else {
        $_SESSION['delete_status'][] = "Failed to delete patient with ID: $id.";
    }
} else {
    $_SESSION['delete_status'][] = "Patient not found.";
}

$stmt->close();
$stmtDelete->close();
header("location: /automated-patient/dashboard.php");
exit;
?>

