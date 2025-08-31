


<?php

include "db_pm.php";

if(isset($_POST['input'])){

  $input = $_POST['input'];

  $sql = "SELECT 
  id, 
  school_id, 
  full_name, 
  grade_section, 
  age, 
  gender, 
  DATE_FORMAT(date_time, '%Y-%m-%d %h:%i:%s %p') AS formatted_date_time 
FROM `patient_db` 
WHERE school_id LIKE '{$input}%' 
 OR full_name LIKE '{$input}%'  
 OR grade_section LIKE '{$input}%' 
 OR age LIKE '{$input}%' 
 OR gender LIKE '{$input}%'";

  $result = $connection->query($sql);
 
}
  while($row = $result->fetch_assoc()){
                   
    ?>
    
   <tr> 
    <th><?php echo $row['school_id']?></th>
    <td><?php echo $row['full_name']?></td>
    <td><?php echo $row['grade_section']?></td>
    <td><?php echo $row['age']?></td>
    <td><?php echo $row['gender']?></td>
    <td><?php echo $row['formatted_date_time']; ?></td>
   
    <td>
  <a href='viewpm.php?id=<?php echo $row['id']?>'class='view'><i class='bi bi-file-earmark-fill'></i></a>
  <a href='edit.php?id=<?php echo $row['id']?>'class='edit'><i class='bi bi-pencil-square'></i></a>
  <a href='deletepm.php?id=<?php echo $row['id']?>' class='delete'><i class='bi bi-trash-fill'></i></a>
  </td>
 <?php
} 
  ?>
  <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>






