<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPWPMS</title>
    <link rel="icon" type="image/10.jpg" href="image/10.jpg">
    <style>
        /* Basic styles for the page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url(image/25_4_17.jpg)no-repeat;
            background-size: 500px 700px;
            background-color:honeydew; /* Light soft green */
        }

        header {
            background-color: #43a047;
            color: black;
            text-align: center;
            padding: 20px;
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
        /* Style for the feedback form */
        .feedback-form {
            max-width: 500px;
            margin: 15px 0 30px 750px;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .feedback-form h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 16px;
            color:black;
            margin-bottom: 5px;
            display: block;
        }

        .form-group input,
        .form-group textarea {
            width: 475px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group textarea {
            .form-container {
                max-width: 500px;
                margin: 0 auto;
                padding: 30px;
                text-align: center;
            }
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
            color: black;
            padding: 15px;
            text-align: center;
            border-radius: 4px;
            margin-top: 20px;
            display: none;
        }/* Style for error message */
        .error-message {
            background-color: #e57373;
            color: black;
            padding: 15px;
            text-align: center;
            border-radius: 4px;
            margin-top: 20px;
            display: none;
        }
        footer {
            background-color:#43a047;
            color: black;
            text-align: center;
            padding: 3px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>

    <header>
        <h1>Welcome to ColorPick & Wedding Planning</h1>
    </header>

    <nav>
        <a href="home_page.php">Home</a>
        <a href="Reg_page.php">Register</a>
        <a href="select_page.php">Select Skin Color</a>
        <a href="WDP_page.php">Wedding Decoration Planning</a>
        <a href="FB_page.php">FeedBack</a> 
        <a href="LG_page.php">Logout</a>
    </nav>

    <!-- Feedback Form -->
    <div class="feedback-form">
        <h2>We value your feedback!</h2>
        <form id="feedbackForm">
            <div class="form-group">
                <label for="name"><b>Full Name</b></label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label for="email"><b>Email</b></label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="feedback"><b>Your Feedback</b></label>
                <textarea id="feedback" name="feedback" placeholder="Enter your feedback" required></textarea>
            </div>

            <div class="form-group button-group">
                <button type="submit">Submit Feedback</button>
            </div>
        </form><!-- Success or Error Message -->
        <div class="success-message" id="successMessage">Thank you for your feedback!</div>
        <div class="error-message" id="errorMessage">Something went wrong. Please try again.</div>
    </div>

    <script>
        // Handle the form submission
        document.getElementById("feedbackForm").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent the form from submitting normally

            // Get the values from the form
            var name = document.getElementById("name").value;
            var email = document.getElementById("email").value;
            var feedback = document.getElementById("feedback").value;

            // Validate the form fields
            if (name && email && feedback) {
                // Show success message
                document.getElementById("successMessage").style.display = "block";
                document.getElementById("errorMessage").style.display = "none";
                
                // Clear the form
                document.getElementById("feedbackForm").reset();
            } else {
                // Show error message
                document.getElementById("errorMessage").style.display = "block";
                document.getElementById("successMessage").style.display = "none";
            }
        });
    </script>
<footer>
    <p>&copy;CPWPMS800@gmail.com</p>
</footer>
</body>
</html>