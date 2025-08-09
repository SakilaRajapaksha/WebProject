<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: dashboard.php"); // Redirect to dashboard
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }
    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
          body { 
	        font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url(image/41.jpg)no-repeat;
            background-color: honeydew; /* Light soft green */;
        }
        .form {
            padding: 60px 30px;
            border-radius: 10px;
            width: 300px;
            margin: 75px 0 30px 900px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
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
            margin-bottom: 15px;
        }
        .form-group label {
            font-size: 16px;
            color: black;
            margin-bottom: 5px;
            display: block;
        }
        .form-group input,
        .form-group textarea {
            width: 300px;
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
            padding: 10px 100px;
            border: none;
            border-radius: 5px;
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

    <div class="form" id="form">
        <h2>Login</h2>

        <form action="flogin.php" method="POST">
            <div class="form-group">
                <label for="email"><b>Email</b></label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>   
            </div><div class="form-group">
                <label for="Password"><b>Password</b></label>
                <input type="Password" id="password" name="password" placeholder="Enter your Password" required>
            </div>
           <div class="form-group button-group">
             <button type="submit"><a href ="select_page.php">Login</button></a>
            </div>

         <div id="errorMessages"></div>
         </form>
    </div>


<footer>
        <p>&copy;CPWPMS800@gmail.com</p>
    </footer>

</body>
<?php $conn->close(); ?>
</html>