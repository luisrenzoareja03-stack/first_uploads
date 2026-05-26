<?php
session_start();
include "base.php";

if (isset($_POST['email']) && isset($_POST['password'])) {

    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        echo "All fields are required";

    } else {

        $sql = "SELECT * FROM business 
                WHERE email='$email' 
                AND password='$password'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            $_SESSION['email'] = $row['email'];
            $_SESSION['position'] = $row['position'];

            // CHECK POSITION
            if ($row['position'] == "Admin") {

                header("Location: admin.php");

            } 
            else if ($row['position'] == "Staff") {

                header("Location: staffhome.php");

            } 
            

        } else {

            echo "Incorrect email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-body: #050505;
            --bg-card: #0d0d0d;
            --accent: #e63946;
            --input-bg: #1a1a1a;
            --text-main: #ffffff;
            --text-muted: #888888;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 400px;
            background-color: var(--bg-card);
            padding: 40px;
            border-radius: 16px;
            border: 1px solid #1a1a1a;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }

        /* Scaleup Logo Look */
        .brand-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-header i {
            color: var(--accent);
            font-size: 32px;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 0;
            text-transform: uppercase;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            background-color: var(--input-bg);
            border: 1px solid #252525;
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box; /* Ensures padding doesn't break width */
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
        }

        /* Submit Button Styling */
        input[type="submit"] {
            width: 100%;
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s ease, opacity 0.2s ease;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        /* Error message styling if you pass it via URL */
        .error-msg {
            background: rgba(230, 57, 70, 0.1);
            color: var(--accent);
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid var(--accent);
        }
        /* Signup Button */
button[type="button"] {
    width: 100%;
    background-color: transparent;
    color: white;
    border: 1px solid var(--accent);
    padding: 14px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 12px;
}

button[type="button"]:hover {
    background-color: var(--accent);
    transform: translateY(-2px);
}

button[type="button"]:active {
    transform: translateY(0);
}
    </style>
</head>
<body>
    <div class="container">
        <div class="brand-header">
            <i class="fas fa-bolt"></i>
            <h2>🔐 Login</h2>
        </div>

        <?php if (isset($_GET['error'])) { ?>
            <div class="error-msg"><?php echo $_GET['error']; ?></div>
        <?php } ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">📧 Email</label>
                <input 
                    type="text" 
                    name="email" 
                    id="email" 
                    class="form-control" 
                    placeholder="Enter your email" required>   
            </div>
           
            <div class="form-group">
                <label for="password">🔑 Password</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="form-control" 
                    placeholder="Enter your password" required>
            </div>

            <input type="submit" value="Login to Account" name="submit">

            <button type="button" onclick="window.location.href='register.php'">Signup</button>
        </form>
    </div>
</body>
</html>