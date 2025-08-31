<?php
session_start();
include "db_pm.php"; // Include your database connection

// Fetch the latest added or updated patient from the database
$sql = "SELECT school_id, full_name FROM patient_db ORDER BY id DESC LIMIT 1";
$result = $connection->query($sql);

$recentPatient = null;
if ($result && $result->num_rows > 0) {
    $recentPatient = $result->fetch_assoc(); // Fetch the latest record
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification</title>
    <link rel="stylesheet" href="notification.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header>    
    <nav class="nav">
        <h1 class="header-text">SCHOOL CLINIC SYSTEM</h1>
        <ul>
            <li><a href="dashboard.php">Data Records</a></li>
            <li><a href="addpm.php">Add Records</a></li>
            <li><a href="recentact.php">Recent Activity</a></li>
            <li><a href="#" id="logout">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>Recent Activity</h2>

    <!-- Display add status messages from the session with close buttons -->
    <?php if (isset($_SESSION['add_status']) && is_array($_SESSION['add_status'])): ?>
    <?php foreach ($_SESSION['add_status'] as $status_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $status_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="dismissNotification('add_status')"></button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

    <!-- Display update status messages from the session with close buttons -->
    <?php if (isset($_SESSION['update_status'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert" id="update_status_alert">
            <?php echo $_SESSION['update_status']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="dismissNotification('update_status')"></button>
        </div>
    <?php endif; ?>
    <!-- Display delete status messages from the session with close buttons -->
    <!-- Display delete status messages from the session with close buttons -->
<?php if (isset($_SESSION['delete_status']) && is_array($_SESSION['delete_status'])): ?>
    <?php foreach ($_SESSION['delete_status'] as $message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="dismissNotification('delete_status')"></button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</div>
<!-- Include Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

<!-- JavaScript to handle the notification dismissal without page refresh -->
<script>
    function dismissNotification(type) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "dismiss_notification.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send("type=" + type);

        // Hide the alert on the frontend for immediate effect
        var alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            if (alert.id.includes(type)) {
                alert.style.display = 'none'; // Hide the specific alert
            }
        });
    }
    // Ensure that SweetAlert2 is included in your project
$('#logout').on('click', function (e) {
    e.preventDefault(); // Prevent the default link behavior

    // SweetAlert2 confirmation dialog
    Swal.fire({
        title: 'Do you want to exit?',
        text: "You will be logged out of the system!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, log out',
        cancelButtonText: 'No, stay logged in'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect to the logout page if confirmed
            window.location.href = 'login.php'; // Replace with your actual logout URL
        }
    });
});

</script>


</body>
</html>



