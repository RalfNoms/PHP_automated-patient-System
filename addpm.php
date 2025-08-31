<?php
session_start();
include "db_pm.php";

$schoolid = "";
$fullname = "";
$gradesection = "";
$age = "";
$gender = "";
$complaint = "";
$intervention = "";
$description = "";
$temperature = "";
$pulserate = "";
$bloodpressure = "";
$height = "";
$weight = "";


$successmsg = "";
$errormsg = "";


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $schoolid = $_POST['school_id'];
    $fullname = $_POST['full_name'];
    $gradesection = $_POST['grade_section'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $complaint = $_POST['complaint'];
    $intervention = $_POST['intervention'];
    $description = $_POST['description'];
    $temperature = $_POST['temperature'];
    $pulserate = $_POST['pulse_rate'];
    $bloodpressure = $_POST['blood_pressure'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    
    do {
        if(empty($schoolid) || empty($fullname) || empty($gradesection) || empty($age) || empty($gender) || empty($complaint) || empty($intervention) || empty($description) || empty($temperature) || empty($pulserate) || empty($bloodpressure) || empty($height) || empty($weight)) {
            $errormsg = "All fields are required";
            break;
        }
        
        $sql = "INSERT INTO `patient_db`(`school_id`, `full_name`, `grade_section`, `age`, `gender`, `complaint`, `intervention`, `description`, `temperature`, `pulse_rate`, `blood_pressure`, `height`, `weight`) 
        VALUES ('$schoolid','$fullname','$gradesection','$age','$gender','$complaint','$intervention','$description','$temperature','$pulserate','$bloodpressure','$height','$weight')";

        $result = $connection->query($sql);
        
        $_SESSION['add_status'][] = "You added patient <strong>$fullname</strong> ID: <strong>$schoolid</strong> " ;
            $schoolid = "";
            $fullname = "";
            $gradesection = "";
            $age = "";
            $gender = "";
            $complaint = "";
            $intervention = "";
            $description = "";
            $temperature = "";
            $pulserate = "";
            $bloodpressure = "";
            $height = "";
            $weight = "";
            
            $successmsg = "Added successfully";

        if ($result) {
            if (!isset($_SESSION['add_status']) || !is_array($_SESSION['add_status'])) {
                $_SESSION['add_status'] = [];
            }

            
        
            // Check if add_status is not set or is not an array, then initialize it
        } else {
            $errormsg = "Error: " . $connection->error;
        }
        
       
    } while(false);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Management</title>
    <link rel="stylesheet" href="addpm.css">
    <script defer src="msg.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>
<body>
    <div class="container-content">
    <form id="patientForm" method="post">
    <div class="header-section"> 
            <a href="dashboard.php" class="btn btn-outline-primary">Back</a>
            <h2>ADD PATIENT</h2>
        </div>
    <div class="input-box">
        <label>ID Number:</label>
        <input type="text" id="idnumber" placeholder="Enter your ID Number" name="school_id" value="<?php echo htmlspecialchars($schoolid); ?>">
    </div>
    <div class="input-box">
        <label>Full Name:</label>
        <input type="text" class="fullname" placeholder="Enter your Full Name" name="full_name" id="full_name" value="<?php echo htmlspecialchars($fullname); ?>">
    </div>
    <div class="input-box">
        <label>Grade & Section:</label>
        <input type="text" id="gradesection" placeholder="Enter your Grade & Section" name="grade_section" value="<?php echo htmlspecialchars($gradesection); ?>">
    </div>
    <div class="input-box">
        <label>Age:</label>
        <input type="text" class="age" placeholder="Enter your Age" name="age" id="age" value="<?php echo htmlspecialchars($age); ?>">
    </div>
    <div class="input-box">
        <label>Gender:</label>
        <select class="gender" name="gender" id="gender">
            <option value="Male" <?php if($gender == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($gender == 'Female') echo 'selected'; ?>>Female</option>
        </select>
    </div>
    <div class="input-box">
        <label>Complaint:</label>
        <input type="text" class="complaint" placeholder="Enter your Complaint" name="complaint" id="complaint" value="<?php echo htmlspecialchars($complaint); ?>">
    </div>
    <div class="input-box">
        <label>Intervention:</label>
        <input type="text" class="intervention" placeholder="Enter your Intervention" name="intervention" id="intervention" value="<?php echo htmlspecialchars($intervention); ?>">
    </div>
    <div class="input-box">
        <label>Temperature:</label>
        <input type="text" class="temperature" placeholder="Enter your Temperature" name="temperature" id="temperature" value="<?php echo htmlspecialchars($temperature); ?>">
    </div>
    <div class="input-box">
        <label>Pulse Rate:</label>
        <input type="text" class="pulserate" placeholder="Enter your Pulse Rate" name="pulse_rate" id="pulserate" value="<?php echo htmlspecialchars($pulserate); ?>">
    </div>
    <div class="input-box">
        <label>Blood Pressure:</label>
        <input type="text" class="bloodpressure" placeholder="Enter your Blood Pressure" name="blood_pressure" id="blood_pressure" value="<?php echo htmlspecialchars($bloodpressure); ?>">
    </div>
    <div class="input-box">
        <label>Height:</label>
        <input type="text" class="height" placeholder="Enter your Height" name="height" id="height" value="<?php echo htmlspecialchars($height); ?>">
    </div>
    <div class="input-box">
        <label>Weight:</label>
        <input type="text" class="weight" placeholder="Enter your Weight" name="weight" id="weight" value="<?php echo htmlspecialchars($weight); ?>">
    </div>
    <div class="input-box full-width">
        <label>Notes:</label>
        <input type="text" id="notes" placeholder="Type Notes" class="text full-width" name="description" value="<?php echo htmlspecialchars($description); ?>">
    </div>
    <div class="submitbtn">
        <button class="btn btn-outline-danger" id="submit" type="submit" name="submit">Submit</button>
    </div>
</form>
    </div>
    <script>
$(document).ready(function() {
    // If there is an error, show an error message
    <?php if (!empty($errormsg)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '<?php echo $errormsg; ?>',
            confirmButtonText: 'OK'
        });
    <?php elseif (!empty($successmsg)): ?>
        // If the form submission is successful, show the success message and redirect after a delay
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '<?php echo $successmsg; ?>',
            timer: 1500,
            showConfirmButton: false
        }).then(function() {
            // Redirect after showing the success message
            window.location.href = "dashboard.php";
        });
    <?php endif; ?>

    $('#patientForm').on('submit', function(e) {
        var schoolId = $('input[name="school_id"]').val();
        var fullName = $('#full_name').val();
        var gradeSection = $('input[name="grade_section"]').val();
        var age = $('#age').val();
        var gender = $('#gender').val();
        var complaint = $('#complaint').val();
        var intervention = $('#intervention').val();
        var description = $('input[name="description"]').val();
        var temperature = $('input[name="temperature"]').val();
        var pulserate = $('input[name="pulse_rate"]').val();
        var bloodpressure = $('input[name="blood_pressure"]').val();
        var height = $('input[name="height"]').val();
        var weight = $('input[name="weight"]').val();

        if (!schoolId.trim() || !fullName.trim() || !gradeSection.trim() || !age.trim() || !gender.trim() || !complaint.trim() || !intervention.trim() || !description.trim() || !temperature.trim() || !pulserate.trim() || !bloodpressure.trim() || !height.trim() || !weight.trim()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'All fields are required',
                confirmButtonText: 'OK'
            });
            return;
        }
        var namePattern = /^[A-Za-z\s]+$/;
        var numberPattern = /^[0-9]+$/;
        var tempPattern = /^[0-9]+$/;
        var bpPattern = /^[0-9]+$/;
        var prPattern = /^[0-9]+$/;
        var compPattern = /^[A-Za-z\s]+$/;
        var interPattern = /^[A-Za-z\s]+$/;

        if (!namePattern.test(fullName)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Full name should contain only letters',
                confirmButtonText: 'OK'
            });
            return;
        }
        if (!compPattern.test(complaint)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Complaint should contain only letters',
                confirmButtonText: 'OK'
            });
            return;
        }
        if (!interPattern.test(intervention)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Intervention should contain only letters',
                confirmButtonText: 'OK'
            });
            return;
        }
        if (!bpPattern.test(bloodpressure)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Blood Pressure should contain only numbers',
                confirmButtonText: 'OK'
            });
            return;
        }
        if (!prPattern.test(pulserate)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Pulse Rate should contain only numbers',
                confirmButtonText: 'OK'
            });
            return;
        }
        if (!tempPattern.test(temperature)) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Temperature should contain only numbers',
                    confirmButtonText: 'OK'
                });
                return;
            }

        if (!numberPattern.test(age)) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Age should contain only numbers',
                confirmButtonText: 'OK'
            });
            return;
        }
        // Additional client-side validation can be added here
    });
});

    </script>
    
</body>
</html>