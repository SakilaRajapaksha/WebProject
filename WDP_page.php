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
            text-align: center;
            background-color: honeydew; /* Light soft green */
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
        select {
            padding: 8px;
            margin: 10px;
        }
        .image-container {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        .image-container img {
            width: 350px;
            height: 300px;
            margin: 10px;
            border: 2px solid #444;
            border-radius: 10px;
        }
        h2 {
            color: black;
        }
        button {
            padding: 10px 20px;
            background-color: #66bb6a;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #43a047;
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

    <h2>Select Skin Color & Decoration Type</h2>

    <!-- Skin Color Dropdown --><select id="skinColor">
        <option value="">Select Skin Color</option>
        <option value="light">Light</option>
        <option value="warm">Warm</option>
        <option value="neutral">Neutral</option>
    </select>

    <!-- Decoration Type Dropdown -->
    <select id="decorType">
        <option value="">Select Decoration Type</option>
        <option value="indoor">Indoor</option>
        <option value="outdoor">Outdoor</option>
    </select>

    <!-- Button to Show Images -->
    <button onclick="showDecorations()">Show Decorations</button>

    <!--goto feedback interface-->
    <button onclick="goToNextPage()">Next</button>

    <!-- Container to Display Images -->
    <div id="decorations" class="image-container"></div>

    <script>
        function showDecorations() {
            const skinColor = document.getElementById("skinColor").value;
            const decorType = document.getElementById("decorType").value;
            const display = document.getElementById("decorations");

            display.innerHTML = ""; // Clear any previous content

            if (!skinColor || !decorType) {
                display.innerHTML = "<p style='color:red;'>Please select both skin color and decoration type.</p>";
                return;
            }

            let imagePaths = [];// Define the image paths based on skin color and decoration type
            if (skinColor === "light" && decorType === "indoor") {
                imagePaths = ["image/7.jpg", "image/8.jpg", "image/3.jpg","image/20.jpg","image/55.jpg","image/53.jpg"];
            } else if (skinColor === "light" && decorType === "outdoor") {
                imagePaths = ["image/2.jpg", "image/4.jpg", "image/5.jpg","image/45.jpg","image/56.jpg","image/54.jpg","image/52.jpg"];
            } else if (skinColor === "warm" && decorType === "indoor") {
                imagePaths = ["image/34.jpg", "image/12.jpg", "image/50.jpg","image/40.jpg","image/14.jpg","image/33.jpg","image/15.jpg","image/49.jpg"];
            } else if (skinColor === "warm" && decorType === "outdoor") {
                imagePaths = ["image/16.jpg", "image/43.jpg", "image/27.jpg","image/37.jpg","image/58.jpg","image/59.jpg","image/47.jpg"];
            } else if (skinColor === "neutral" && decorType === "indoor") {
                imagePaths = ["image/26.jpg", "image/28.jpg", "image/32.jpg","image/36.jpg","image/57.jpg","image/48.jpg","image/21.jpg","image/35.jpg"];
            } else if (skinColor === "neutral" && decorType === "outdoor") {
                imagePaths = ["image/23.jpg", "image/31.jpg", "image/64.jpg","image/11.jpg","image/63.jpeg","image/62.jpeg","image/46.jpg"];
            }
            // Create and append 3 images to the display container
            imagePaths.forEach(function(imagePath) {
                const img = document.createElement("img");
                img.src = imagePath;
                img.alt = "Decoration Image";
                display.appendChild(img);
            });
        }
        function goToNextPage() {
            window.location.href = "FB_page.php"; 
        }
    </script>
<footer>
    <p>&copy;CPWPMS800@gmail.com</p>
</footer>
</body>
</html>
