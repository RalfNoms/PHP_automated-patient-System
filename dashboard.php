

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWC CLINIC</title>
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script defer src="search.js"></script>
    <script type="text/javascript">
        window.history.forward();
    </script>
</head>
    <header>
        <nav class="nav">
            <h1 class="header-text">SCHOOL CLINIC SYSTEM</h1>
            <ul>
                <li><a href="dashboard.php">Data Records</a></li>
                <li><a href="addpm.php">Add Records</a></li>
                <li ><a href="recentact.php">Recent Activity</a></li>
                <li><a href="#" id="logout">Logout</a></li>
                
            </ul>
        </nav>
    </header>
    <body>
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
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="showdata">
                   <?php
                    include "db_pm.php";
                    $sql = "SELECT id, school_id, full_name, grade_section, age, gender, 
                     DATE_FORMAT(date_time, '%M %e, %Y') AS formatted_date, 
                     DATE_FORMAT(time, '%h:%i:%s %p') AS formatted_time 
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
                    <td><?php echo $row['formatted_time']?></td>
                    <td>
                        <a href='viewpm.php?id=<?php echo $row['id']?>' class='view' id="view"><i class='bi bi-file-earmark-fill'></i></a>
                        <a href='editpm.php?id=<?php echo $row['id']?>' class='edit' id="edit"><i class='bi bi-pencil-square'></i></a>
                        <a href='#' data-id='<?php echo $row['id']?>' class='delete' id="delete"><i class='bi bi-trash-fill'></i></a>
                    </td>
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
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Load jQuery and DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.bootstrap5.js"></script>

    <!-- DataTables Initialization -->
    <script>
        new DataTable('#example');
    </script>

    <!-- SweetAlert2 Scripts -->
    <script>
        $(document).ready(function() {
            // Delete button with SweetAlert2 confirmation
            $(document).on('click', '.delete', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                console.log("Delete button clicked for ID: " + id); // Debugging log
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log("User confirmed deletion"); // Debugging log
                        window.location.href = 'deletepm.php?id=' + id;
                    } else {
                        console.log("User cancelled deletion"); // Debugging log
                    }
                }).catch((error) => {
                    console.error("SweetAlert2 error: ", error); // Debugging log
                });
            });

            // Logout button with SweetAlert2 confirmation
            $('#logout').on('click', function (e) {
                e.preventDefault();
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
                        // Redirect to the logout page if confirmed
                        window.location.href = 'login.php';
                    }
                });
            });
        });
    </script>
</body>
</html>
