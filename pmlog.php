

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
    <link rel="stylesheet" href="pmlog.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<header>
        <nav class="nav">
            <h1 class="header-text">SCHOOL CLINIC SYSTEM</h1>
            <ul>
                <li><a href="dashboard.php">Data Records</a></li>
                <li><a href="addpm.php">Add Records</a></li>
                <li><a href="pmlog.php">Patient Entries</a></li>
                <li><a href="recentact.php">Notification 
                    <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                     99</a></li>
                <li><a href="#" id="logout">Logout</a></li>
            </ul>
        </nav>
    </header>
<body>
    <div id="btn">
        <a href="patientlog.php" type="button" name="pe" class="btn btn-outline-danger">Patient Entries</a>
    </div>
    <div id="tables">
        <table id="example" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                <th>ID Number</th>
                    <th>Full Name</th>
                    <th>Grade & Section</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Date</th>
                    <th>Time in</th>
                    <th>Time out</th>
                </tr>
            </thead>
            <tbody>
            <?php
                    include "db_pm.php";
                    $sql = "SELECT id, school_id, full_name, grade_section, age, gender, 
                     DATE_FORMAT(date_time, '%M %e, %Y') AS formatted_date, 
                     DATE_FORMAT(timeIn, '%h:%i:%s %p') AS formatted_timein,
                     DATE_FORMAT(timeOut, '%h:%i:%s %p') AS formatted_timeout  
                        FROM patient_db";
                    $result = $connection->query($sql);

                    if(!$result){
                        die("Invalid query:" . $connection->error);
                        
                    }
                       
                while($row = $result->fetch_assoc()){
                    ?>
                <tr> 
                    <td><?php echo $row['school_id']?></td>
                    <td><?php echo $row['full_name']?></td>
                    <td><?php echo $row['grade_section']?></td>
                    <td><?php echo $row['age']?></td>
                    <td><?php echo $row['gender']?></td>
                    <td><?php echo $row['formatted_date']?></td>
                    <td><?php echo $row['formatted_timein']?></td>
                    <td><?php echo $row['formatted_timeout']?></td>
                </tr>
                <?php
                }
                ?>
                
            </tbody>
            <tfoot>
                <tr>
                <th>ID Number</th>
                    <th>Full Name</th>
                    <th>Grade & Section</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Date</th>
                    <th>Time in</th>
                    <th>Time out</th>
                </tr>
            </tfoot>
        </table>
</div>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.bootstrap5.js"></script>
    <script>
        new DataTable('#example');
    </script>
     <script>
$(document).ready(function() {
    $('#logout').on('click',function(e) {
        e.preventDefault(); // Prevent the default action
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out of the system!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, log out!',
            cancelButtonText: 'No, stay logged in'
        }).then((result) => {
            if (result.isConfirmed) {
                // If user clicks 'Yes', redirect to the login page (log out)
                window.location.href = 'login.php';
            }
        });
    });
});

    </script>
</body>
</html>