<?php
                    if(isset($_GET['id'])){
                    $id = $_GET['id'];
                    include "db_pm.php";
                    $sql = "SELECT id, school_id, full_name, grade_section, age, gender, complaint,
                    intervention, description, 
                     DATE_FORMAT(date_time, '%M %e, %Y') AS formatted_date, 
                     DATE_FORMAT(time, '%h:%i:%s %p') AS formatted_time,
                     Temperature, pulse_rate, blood_pressure, height, weight
                        FROM `patient_db` WHERE id=$id";
                    $result = $connection->query($sql);
                    $row = mysqli_fetch_array($result);
                                        
                
                    
                    ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW PATIENT DATA</title>
    <link rel="stylesheet" href="patientview.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container-content">
        <h2 class="header-text">View Patient</h2>
        <a href="dashboard.php"><button class="btn btn-outline-primary">Back</button></a>
        <div class="content">
            <tbody id="showdata">
                <div class="text-box">
                    <h3>Date</h3>
                    <p><?php echo $row['formatted_date']?></p>
                </div>
                <div class="text-box">
                    <h3>Time</h3>
                    <p><?php echo $row['formatted_time']?></p>
                </div>
            <div class="text-box">
                <h3>ID Number</h3>
                <p><?php echo $row['school_id']?></p>
            </div>
            <div class="text-box">
                <h3>Full Name</h3>
                <p><?php echo $row['full_name']?></p>
            </div>
            <div class="text-box">
                <h3>Grade & Section</h3>
                <p><?php echo $row['grade_section']?></p>
            </div>
            <div class="text-box">
                <h3>Age</h3>
                <p><?php echo $row['age']?></p>
            </div>
            <div class="text-box">
                <h3>Gender</h3>
                <p><?php echo $row['gender']?></p>
            </div>
            <div class="text-box">
                <h3>Complaint</h3>
                <p><?php echo $row['complaint']?></p>
            </div>
            <div class="text-box">
                <h3>Intervention</h3>
                <p><?php echo $row['intervention']?></p>
            </div>
            <div class="text-box">
                <h3>Temperature</h3>
                <p><?php echo $row['Temperature']?></p>
            </div>
            <div class="text-box">
                <h3>Pulse Rate</h3>
                <p><?php echo $row['pulse_rate']?></p>
            </div>
            <div class="text-box">
                <h3>Blood Pressure</h3>
                <p><?php echo $row['blood_pressure']?></p>
            </div>
            <div class="text-box">
                <h3>Height</h3>
                <p><?php echo $row['height']?></p>
            </div>
            <div class="text-box">
                <h3>width</h3>
                <p><?php echo $row['weight']?></p>
            </div>
            <div class="text-box full-width">
                <h3>Notes</h3>
                <p><?php echo $row['description']?></p>
            </div>
            <a href='pdf.php?id=<?php echo $row['id']?>' class="btn btn-danger">PDF document</a>
        </div>
        <?php
                    
                    }
                      ?>

    </tbody>
    </div>
</body>
</html>


