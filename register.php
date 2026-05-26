<?php 
include "base.php";  

if (isset($_POST['submit'])) {    
    $full_name = $_POST['fullname'];    
    $email = $_POST['email'];    
    $password = $_POST['password'];
    $position = $_POST['position'];  
      
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO `business`(`full_name`, `email`, `password`, `position`) 
            VALUES ('$full_name','$email','$password_hashed','$position')";    

    $result = $conn->query($sql);    

    if ($result == TRUE) {      
        echo "New record created successfully.";    
    } else {      
        echo "Error: " . $sql . "<br>" . $conn->error;    
    }     

    $conn->close();   
}
?>
<!DOCTYPE html>
<html >
<head>
    
</head>
<body>
    <div class="container">
        <div class="marquee">
            <marquee behavior="scroll" direction="">Signup Form</marquee>
        </div>

        <form action="" method="POST">
            <!-- Full Name Field -->
            <div class="form-group">
                <label for="fullname">Fullname</label>
                <input 
                type="text" 
                name="fullname" 
                id="fullname" 
                class="form-control" 
                placeholder="Enter your full name" required>   
            </div>
            <!-- Email Field -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" 
                name="email" 
                id="email" 
                class="form-control" 
                placeholder="Enter your email" required>
            </div>
            <!-- Password Field -->
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                type="password" 
                name="password" 
                id="password" 
                class="form-control" 
                placeholder="Enter your password" required>
            </div>

        <label for="position">Position</label>

        <select name="position" class="form-control" required>
            <option value="">Select Position</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
            <option value="Cashier">Cashier</option>
        </select placeholder="Enter your password" required>

  <input type="submit" value="submit" name="submit">
</body>
</html>
 <?php
   
?>