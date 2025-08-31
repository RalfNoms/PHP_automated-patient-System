<?php
include "db_pm.php";

$errormsg = "";
$successmsg = "";

if (isset($_POST['submit'])) {
    if (!empty($_POST['pincode'])) {
        $input_pincode = $_POST['pincode'];
        
        // Prepare the SQL statement to select the hashed pincode from the database
        $query = "SELECT `pincode` FROM `pin_code` WHERE `pincode` = ?";
        $stmt = mysqli_prepare($connection, $query);
        
        // Bind the parameter (pincode) to the SQL statement
        mysqli_stmt_bind_param($stmt, "s", $input_pincode);
        
        // Execute the statement
        mysqli_stmt_execute($stmt);
        
        // Bind the result to a variable
        mysqli_stmt_bind_result($stmt, $db_pincode);
        
        // Fetch the result
        $success = mysqli_stmt_fetch($stmt);

        if ($success) {
            if ($input_pincode === $db_pincode) {
                $successmsg = "Successfully Login";
            } else {
                $errormsg = "Invalid Input";
            }
        } else {
            $errormsg = "Invalid Pincode";
        }

        // Close the statement and connection
        mysqli_stmt_close($stmt);
        mysqli_close($connection);
    } else {
        $errormsg = "Required Pincode!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <script defer src="eye.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="log.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript">
        window.history.forward();
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($errormsg)): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?php echo $errormsg; ?>',
                    confirmButtonText: 'OK'
                });
            <?php elseif (!empty($successmsg)): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '<?php echo $successmsg; ?>',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                        window.location.href = 'dashboard.php';
                });
            <?php endif; ?>
        });
    </script>
</head>
<body>  
     <section>
        <div class="imgbox">
            <img src="clinic.jpg" alt="Nurse Image">
        </div>
        <div class="contentbox">
            <div class="formbx">
               <h2>Login</h2>
               <form method="post">
                <div class="input-box">
                    <span>Pin Code</span>
                    <input type="password" name="pincode" id="password">
                    <img src="hide.png" onclick="pin()" class="pin-icon" id="eyeicon">
                </div>
                <div class="input-box">
                    <input type="submit" value="Login" name="submit">
                </div>
               </form>
            </div>
        </div>
     </section>
</body>
</html>