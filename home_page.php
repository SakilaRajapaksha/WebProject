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
            background-color: honeydew; /* Light soft green */;
        }
        header {
            background-color: #43a047;
            color: black;
            text-align: center;
            padding: 10px;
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
        footer {
            background-color: #43a047;
            color: black;
            text-align: center;
            padding: 3px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        .slideshow {
            width: 600px;
            height: 400px;
            margin: 50px auto;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .slideshow img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
            animation: fade 1s ease-in-out;
        }
        @keyframes fade {
            from { opacity: 0.4; }
            to { opacity: 1; }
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

    <div class="slideshow">
        <img id="slideshowImage" src="image/1.jpg" alt="Decoration Image">
      </div>
      <script>
       images = [
      "image/30.jpg",
      "image/25.jpg",
      "image/17.jpg",
      "image/19.jpg",
      "image/22.jpg"
    ];
    
    let index = 0;
    const slideshowImage = document.getElementById("slideshowImage");
    
    setInterval(() => {
      index = (index + 1) % images.length;
      slideshowImage.src = images[index];
        }, 2000); // Every 2 seconds


        // Auto-redirect after 4 minutes (240,000 milliseconds)
        setTimeout(function() {
            window.location.href = "Reg_page.php"; // replace with actual ragister page
        }, 15000); // 15 minutes
      </script>

    <footer>
        <p>&copy;CPWPMS800@gmail.com</p>
    </footer>

</body>
</html>
