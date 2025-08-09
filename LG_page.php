<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Page</title>

    <style>
        body {
            background-color: honeydew; /* Light soft green */
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 100px;
        }
        .logout-message {
            background-color: #d0f0c0; /* Tea green */
            padding: 30px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .logout-message h1 {
            color: black;
        }
        .logout-message p {
            color: black;
            font-size: 18px;
        }
        .home-btn {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #66bb6a;
            color:black;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .home-btn:hover {
         background-color: #43a047;
        }
    </style>
</head>
<body>

 <div class="logout-message">
     <h1>You have successfully logged out!</h1>
     <p>Thank you for visiting. See you again soon!</p>
     <a href="home_page.php" class="home-btn">Back to Home</a>
 </div>

 <script>
     // If you want to auto-redirect after few seconds
     setTimeout(function() {
         window.location.href = "home_page.php";
     }, 4000); // Redirect after 4 seconds
 </script>

</body>
</html>
