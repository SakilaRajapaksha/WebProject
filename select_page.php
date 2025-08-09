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
            text-align: center;
            background: url(image/24.jpg)no-repeat;
            background-color: honeydew; /* Light soft green */
        }
        header {
            background-color: #43a047;
            color: black;
            padding: 20px;
        }
        select {
            padding: 10px;
            margin: 20px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .color-display {
            background-color: #66bb6a;
            margin-top: -25px;
            padding: 20px;
            font-size: 18px;
            border-radius: 5px;
            border: 1px solid #ccc;
            display: inline-block;
            width: 100%;
            max-width: 400px;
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
        .color-box {
            width: 60px;
            height: 60px;
            display: inline-block;
            margin: 10px;
            border-radius: 10px;
        }
        #note {
            background-color: yellow; /* Highlight color */
            padding: 10px;
            margin: 20px;
            border: 2px solid #000;
            display: none; /* Initially hide the note */
            position:absolute;
            right: 20px;
            top:465px;
            width: 800px;
            text-align:left;  
        }

        #yesButton {
            padding: 10px 20px;
            background-color: #66bb6a;
            color: black;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }
        #yesButton:hover {
            background-color: #43a047;
        }
        #noButton {
            padding: 10px 20px;
            background-color:red;
            color: black;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }
        #noButton:hover {
            background-color: darkred;
        }
        #DButton{
            padding: 10px 20px;
            background-color: #66bb6a;
            color: black;
            border: none;
            cursor: pointer;
            font-size: 16px; 
            border-radius: 5px;
        }
        #DButton:hover {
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

        <p>Do you need help to choose the skin color?</p>
        
        <!-- Yes and No Buttons -->
        <button id="yesButton" onclick="toggleNote()">Yes</button>
        <button id="noButton" onclick="toggleNote()">No</button>
        
        <!-- Skin Tone Selection -->
         <h2>Select Your Skin Tone</h2>
        <select id="skinTone" onchange="showColors()">
            <option value="">Choose skin color</option>
            <option value="light">Light Skin</option>
            <option value="warm">Warm Skin</option>
            <option value="neutral">Neutral Skin</option>
        </select>

        <!-- Color Display -->
        <div id="colorResult" class="color-display">
            <p>See the most popular matching colors.</p>
        </div>
    

    <!-- Highlighted Note -->
    <div id="note">
        <p><b>This is the highlighted note, always visible when conditions are met:</b> (මෙම කරුණු අනුගමනය කරන්න.)<br>
            1.People with cool undertones I have blue or purple looking veins<br>
            2.People with warm undertones have green-looking veins<br>
            3.People with neutral undertones have purple or light green looking veins</p>
    </div>

    <script>
        // Function to toggle the visibility of the note
        function toggleNote() {
            var note = document.getElementById("note");

            if (note.style.display === "none") {
                note.style.display = "block"; // Show the note if hidden
            } else {
                note.style.display = "none"; // Hide the note if already visible
            }
        }

        // Function to show colors based on selected skin tone
        function showColors() {
            var skinTone = document.getElementById("skinTone").value;
            var colorBox = document.getElementById("colorResult");// Clear any previous content
            colorBox.innerHTML = "";

            if (skinTone === "light") {
        colorBox.innerHTML = "<p>Most Popular Colors for Light Skin:</p>" +
            "<div class='color-box' style='background-color: blue;'></div>" +
            "<div class='color-box' style='background-color: lightblue;'></div>" +
            "<div class='color-box' style='background-color: purple;'></div>" +
            "<div class='color-box' style='background-color: pink;'></div>" +
            "<div class='color-box' style='background-color: lavender;'></div>" +
            "<div class='color-box' style='background-color: teal;'></div>" +
            "<div class='color-box' style='background-color: gray;'></div>" +
            "<div class='color-box' style='background-color: beige;'></div>";
    } 
    else if (skinTone === "warm") {
        colorBox.innerHTML = "<p>Most Popular Colors for Warm Skin:</p>" +
            "<div class='color-box' style='background-color: coral;'></div>" +
            "<div class='color-box' style='background-color: tomato;'></div>" +
            "<div class='color-box' style='background-color: olive;'></div>" +
            "<div class='color-box' style='background-color: gold;'></div>" +
            "<div class='color-box' style='background-color: orange;'></div>" +
            "<div class='color-box' style='background-color: sienna;'></div>" +
            "<div class='color-box' style='background-color: maroon;'></div>" +
            "<div class='color-box' style='background-color: chocolate;'></div>";
    }
    else if (skinTone === "neutral") {
        colorBox.innerHTML = "<p>Most Popular Colors for Neutral Skin:</p>" +
            "<div class='color-box' style='background-color: #e0f7fa;'></div>" +
            "<div class='color-box' style='background-color: white;'></div>" +
            "<div class='color-box' style='background-color: red;'></div>" +
            "<div class='color-box' style='background-color: brown;'></div>" +
            "<div class='color-box' style='background-color: navy;'></div>" +
            "<div class='color-box' style='background-color: tan;'></div>" +
            "<div class='color-box' style='background-color: khaki;'></div>" +
            "<div class='color-box' style='background-color: black;'></div>";
    }
}

         // Function to handle "I need Decorations" button
    function goToDecorations() {
        var skinTone = document.getElementById("skinTone").value;

        if (skinTone === "") {
            alert("Please select your skin tone before proceeding to decorations.");
        } else {
            window.location.href = "WDP_page.php"; // Redirect only if selected
        }
    }
    </script>
    <!-- Show color suggestions here -->
<div id="colorResult"></div>

<!-- Buttons -->
<button id="DButton" onclick="goToDecorations()">I need Decorations</button>

    <footer>
        <p>&copy;CPWPMS800@gmail.com</p>
    </footer>

</body>
</html>