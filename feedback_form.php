<?php
session_start();
if ($_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Feedback</title>
    <style>
        body { font-family: Arial; background-color: #f5f5f5; margin: 40px; }
        form {
            background: white; padding: 20px; border-radius: 10px;
            width: 400px; margin: auto; box-shadow: 0 0 10px gray;
        }
        input, select, textarea {
            width: 100%; padding: 8px; margin: 8px 0;
        }
        input[type="submit"], input[type="reset"] {
            padding: 8px 15px; border: none; color: white; cursor: pointer;
        }
        input[type="submit"] { background: #4CAF50; }
        input[type="reset"] { background: #f44336; }
    </style>
    <script>
        function validateForm() {
            let name = document.forms["feedbackForm"]["name"].value;
            let email = document.forms["feedbackForm"]["email"].value;
            if (name == "" || email == "") {
                alert("Please fill out Name and Email");
                return false;
            }
        }
    </script>
</head>
<body>
    <h2 align="center">Student Feedback Form</h2>
    <form name="feedbackForm" method="post" action="submit_feedback.php" onsubmit="return validateForm()">
        <label>Name:</label>
        <input type="text" name="name">

        <label>Email:</label>
        <input type="email" name="email">

        <label>Teaching Quality:</label>
        <select name="teaching">
            <option value="5">Excellent</option>
            <option value="4">Good</option>
            <option value="3">Average</option>
            <option value="2">Poor</option>
            <option value="1">Very Poor</option>
        </select>

        <label>Infrastructure:</label>
        <select name="infrastructure">
            <option value="5">Excellent</option>
            <option value="4">Good</option>
            <option value="3">Average</option>
            <option value="2">Poor</option>
            <option value="1">Very Poor</option>
        </select>

        <label>Additional Comments:</label>
        <textarea name="comments" rows="3"></textarea>

        <input type="submit" value="Submit Feedback">
        <input type="reset" value="Clear Form">
    </form>
</body>
</html>
