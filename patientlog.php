<?php
include "db_pm.php";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
    <link rel="stylesheet" href="patientlog.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container">
        <form method="POST">
            <h1>Patient Login</h1>
            <div class="form-group">
                <span>Enter ID Number:</span>
                <input type="text" name="idnumber" id="idnumber" class="idnumber">
            </div>
            <div>
                <input type="button" value="Submit" name="Submit" class="btn btn-outline-danger">
            </div>
            <div id="back">
                <a href="login.php" class="btn btn-outline-info">Admin Login</a>
            </div>
        </form>
    </div>

</body>
</html>
