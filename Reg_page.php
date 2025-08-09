<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate inputs
    if ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already registered";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $full_name, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: flogin.php");
                exit();
            } else {
                $error = "Registration failed";
            }
        }
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPWPMS</title>
    <link rel="icon" type="image/10.jpg" href="image/10.jpg">
    <style>
	    body { 
	        font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: honeydew;
        }
        .form {
            padding: 60px 30px;
            border-radius: 10px;
            width: 400px;
            height: 375px;
            margin: 5px 0 30px 500px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        .form h2 {
            text-align: center;
            margin-top: 0px;
        }
        header {
            background-color: #43a047;
            color: black;
            text-align: center;
            padding: 10px;
        }
        h2{
            text-align: center
        }
	    nav {
            background-color: #66bb6a;
            overflow: hidden;
        }
        nav a {
            float: left;
            color: black;
            padding: 14px 20px;
            text-decoration: none;
            text-align: center;
        }
        nav a:hover {
            background-color:#43a047;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .form-group label {
            font-size: 16px;
            color: black;
            margin-bottom: 5px;
            display: block;
        }
        .form-group input,
        .form-group textarea {
            width: 400px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        /* Style for the submit button */
        .form-group button {
            background-color:#66bb6a;
            color: black;
            padding: 10px 150px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .form-group.button-group {
        text-align: center;
        }

        .form-group button:hover {
            background-color: #43a047;
        }

        /* Style for success message */
        .success-message {
            background-color: #81c784;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 4px;
            margin-top: 20px;
            display: none;
        }/* Style for error message */
        .error-message {
            background-color: #e57373;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 4px;
            margin-top: 20px;
            display: none;
        }
        footer {
            background-color: #43a047;
            color: black;
            text-align: center;
            padding: 3px;
            position: fixed;
            left: 0;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>

    <header>
        <h1>Welcome to ColorPick & Wedding Planning Management System</h1>
    </header>

    <nav>
        <a href="home_page.php">Home</a>
        <a href="Reg_page.php">Register</a>
        <a href="select_page.php">Select Skin Color</a>
        <a href="WDP_page.php">Wedding Decoration Planning</a>
        <a href="FB_page.php">FeedBack</a>
        <a href="LG_page.php">Logout</a>        
    </nav>

    <div class="form">
        <h2>Sing Up</h2>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form action = "reg.php" method="post" id="form">
            <div class="form-group">
                <label for="name"><b>Full Name</b></label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label for="email"><b>Email</b></label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="Password"><b>Password</b></label>
                <input type="Password" id="Password" name="password" placeholder="Enter your Password" required>
            </div>
            <div class="form-group">
                <label for="Password"><b>Conform Password</b></label>
                <input type="Password" id="Password" name="cpassword" placeholder="Enter your conform Password" required>
            </div>
            <div class="form-group button-group">
                <button type="submit">Login</button>
            </div>
</form>
            <p style="text-align: center; margin-top: 15px;">
                Already have an account? 
                <a href="flogin.php" style="color: blue; text-decoration: underline;">Login</a>
            </p>   

    

</div>
<footer>
        <p>&copy;CPWPMS800@gmail.com</p>
    </footer>

</body>
<?php $conn->close(); ?>
</html>