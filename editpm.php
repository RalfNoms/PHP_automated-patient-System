<?php
session_start();
ob_start(); // Start output buffering to suppress any extra output
include "db_pm.php"; // Database connection

$id = $_GET['id']; 

// Default empty values for fields
$schoolid = $fullname = $gradesection = $age = $gender = $complaint = "";
$intervention = $temperature = $pulserate = $bloodpressure = $height = $weight = $description = "";
$successmsg = $errormsg = "";

// Fetch the original data for comparison
$original_sql = "SELECT `school_id`, `full_name`, `grade_section`, `age`, `gender`, `complaint`, `intervention`, `description`, `Temperature`, `pulse_rate`, `blood_pressure`, `height`, `weight` 
                 FROM `patient_db` WHERE `id`=?";
$original_stmt = $connection->prepare($original_sql);
$original_stmt->bind_param("i", $id);
$original_stmt->execute();
$original_result = $original_stmt->get_result();
$original_data = $original_result->fetch_assoc();
$original_stmt->close();

// Check if it's a POST request to handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $schoolid = $_POST['school_id'];
    $fullname = $_POST['full_name'];
    $gradesection = $_POST['gradesection'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $complaint = $_POST['complaint'];
    $description = $_POST['description'];
    $intervention = $_POST['intervention'];
    $temperature = $_POST['Temperature'];
    $pulserate = $_POST['pulse_rate'];
    $bloodpressure = $_POST['blood_pressure'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    // Validate fields - ensure all required fields are filled
    if (empty($schoolid) || empty($fullname) || empty($gradesection) || empty($age) || empty($gender) || empty($complaint) || 
        empty($intervention) || empty($temperature) || empty($pulserate) || empty($bloodpressure) || empty($height) || empty($weight) || empty($description)) {
        $errormsg = "All fields are required";
    } else {
        // Prepare an array to track changes
        $changed_fields = [];

        // Compare the new values with the original ones
        if ($schoolid !== $original_data['school_id']) $changed_fields[] = "School ID";
        if ($fullname !== $original_data['full_name']) $changed_fields[] = "Full Name";
        if ($gradesection !== $original_data['grade_section']) $changed_fields[] = "Grade Section";
        if ($age !== $original_data['age']) $changed_fields[] = "Age";
        if ($gender !== $original_data['gender']) $changed_fields[] = "Gender";
        if ($complaint !== $original_data['complaint']) $changed_fields[] = "Complaint";
        if ($description !== $original_data['description']) $changed_fields[] = "Description";
        if ($intervention !== $original_data['intervention']) $changed_fields[] = "Intervention";
        if ($temperature !== $original_data['Temperature']) $changed_fields[] = "Temperature";
        if ($pulserate !== $original_data['pulse_rate']) $changed_fields[] = "Pulse Rate";
        if ($bloodpressure !== $original_data['blood_pressure']) $changed_fields[] = "Blood Pressure";
        if ($height !== $original_data['height']) $changed_fields[] = "Height";
        if ($weight !== $original_data['weight']) $changed_fields[] = "Weight";

        // Proceed to update only if there are changes
        if (!empty($changed_fields)) {
            // Prepare and bind parameters to prevent SQL injection
            $stmt = $connection->prepare("UPDATE `patient_db` 
                                          SET `school_id`=?, `full_name`=?, `grade_section`=?, `age`=?, `gender`=?, `complaint`=?, 
                                              `intervention`=?, `description`=?, `Temperature`=?, `pulse_rate`=?, `blood_pressure`=?, 
                                              `height`=?, `weight`=? 
                                          WHERE `id`=?");
            $stmt->bind_param("sssssssssssssi", $schoolid, $fullname, $gradesection, $age, $gender, $complaint, 
                              $intervention, $description, $temperature, $pulserate, $bloodpressure, $height, $weight, $id);
            
                              if ($stmt->execute()) {
                                // Build success message indicating which fields were updated
                                $updated_fields = implode(", ", $changed_fields);
                                $_SESSION['update_status'] = "You updated the following fields: <strong>$updated_fields</strong> from patient <strong>$fullname</strong> ID Number <strong>$schoolid</strong>";
                                $schoolid = "";
                                $fullname = "";
                                $successmsg = "Updated successfully";
            } else {
                $errormsg = "Error: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            $successmsg = "No changes were made!";
        }

        $connection->close();

        // If there is an error message, send it as a JSON response
        if (!empty($errormsg)) {
            echo json_encode([
                'success' => false,
                'message' => $errormsg
            ]);
        } else {
            // Return a JSON response for AJAX success
            echo json_encode([
                'success' => true,
                'message' => $successmsg
            ]);
        }

        exit; // Stop execution after the response is sent
    }
}

// Flush the output buffer (to ensure no extraneous output is included in the response)
ob_end_clean();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="editpm.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container-content">
    <form id="patientForm" method="POST" >
    <?php
$id = $_GET['id'];
$sql = "SELECT * FROM `patient_db` WHERE id=$id";
$result = $connection->query($sql);
$row = $result->fetch_assoc();
?>
    <div class="header-section"> 
        <a href="/automated-patient/dashboard.php" class="btn btn-outline-primary">Back</a>
        <h2>EDIT PATIENT</h2>
    </div>
        <div class="content">
            <div class="input-box">
                <label>ID Number:</label>
                <input type="text" id="idnumber" placeholder="Enter your ID Number" name="school_id" value="<?php echo $row['school_id']; ?>">
            </div>
            <div class="input-box">
                <label>Full Name:</label>
                <input type="text" class="fullname" placeholder="Enter your Full Name" name="full_name" id="full_name" value="<?php echo $row['full_name']; ?>">
            </div>
            <div class="input-box">
                <label>Grade & Section:</label>
                <input type="text" id="gradesection" placeholder="Enter your Grade & Section" name="gradesection" value="<?php echo $row['grade_section']; ?>">
            </div>
            <div class="input-box">
                <label>Age:</label>
                <input type="text" class="age" placeholder="Enter your Age" name="age" id="age" value="<?php echo $row['age']; ?>">
            </div>
            <div class="input-box">
    <label>Gender:</label>
    <select class="gender" name="gender" id="gender">
        <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
        <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
    </select>
</div>
            <div class="input-box">
                <label>Complaint:</label>
                <input type="text" class="complaint" placeholder="Enter your Complaint" name="complaint" id="complaint" value="<?php echo $row['complaint']; ?>">
            </div>
            <div class="input-box">
                <label>Intervention:</label>
                <input type="text" class="intervention" placeholder="Enter your Intervention" name="intervention" id="intervention" value="<?php echo $row['intervention']; ?>">
            </div>
            <div class="input-box">
                <label>Temperature:</label>
                <input type="text" class="temperature" placeholder="Enter your Temperature" name="Temperature" id="Temperature" value="<?php echo $row['Temperature']; ?>">
            </div>
            <div class="input-box">
                <label>Pulse Rate:</label>
                <input type="text" class="pulserate" placeholder="Enter your Pulse Rate" name="pulse_rate" id="pulse_rate" value="<?php echo $row['pulse_rate']; ?>">
            </div>
            <div class="input-box">
                <label>Blood Pressure:</label>
                <input type="text" class="bloodpressure" placeholder="Enter your Blood Pressure" name="blood_pressure" id="blood_pressure" value="<?php echo $row['blood_pressure']; ?>">
            </div>
            <div class="input-box">
                <label>Height:</label>
                <input type="text" class="height" placeholder="Enter your Height" name="height" id="height" value="<?php echo $row['height']; ?>">
            </div>
            <div class="input-box">
                <label>Weight:</label>
                <input type="text" class="weight" placeholder="Enter your Weight" name="weight" id="weight" value="<?php echo $row['weight']; ?>">
            </div>
            <div class="input-box full-width">
                <label>Notes:</label>
                <input type="text" id="notes" placeholder="Type Notes" class="text full-width" name="description" value="<?php echo $row['description']; ?>">
            </div>
            <div class="submitbtn">
                <button class="btn btn-outline-danger" id="submit" type="submit" name="submit">Update</button>
            </div>
        </div>
    </form>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    // Store initial form data
    var initialFormData = $('#patientForm').serialize();

    $('#patientForm').submit(function(e){
        e.preventDefault(); // Prevent default form submission

        var form = $(this);
        var formData = form.serialize();

        // Check if form data has changed
        if(formData === initialFormData){
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'No changes were made!',
            });
            return;
        }

        // Check if any field is empty
        var isEmpty = false;
        form.find('input').each(function(){
            if($(this).val() == ''){
                isEmpty = true;
                return false; // Exit loop early if empty field found
            }
        });

        if(isEmpty){
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'All fields are required!',
            });
            return;
        }

        // Validate fields
        var full_name = $('#full_name').val();
        if(!/^[A-Za-z\s]+$/.test(full_name)){
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Full Name must contain only letters!',
            });
            return;
        }
        var age = $('#age').val();
        if(!/^[0-9]+$/.test(age)){
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Age must contain only letters!',
            });
            return;
        }
        // Proceed with AJAX submission if all fields are filled and validated
        $.ajax({
            type: 'POST',
            url: "editpm.php?id=<?php echo $id; ?>", 
            data: formData,
            dataType: 'json', // Expect a JSON response
            success: function(response){
            if(response.success){
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = "dashboard.php";
            });
        }
    },
    error: function(xhr, status, error){
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'An error occurred while updating: ' + error,
        });
    }
});

    });
});
</script>

</body>
</html>
