<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted name, course, and date attended
    $fname = $_POST['fname'];
    $course = $_POST['course'];
    $dateAttended = $_POST['dateAttended'];

    // Validate the inputs (you can add more validation if needed)
    if (!empty($fname) && !empty($course) && !empty($dateAttended)) {
        // Database credentials
        // Database credentials
        $dbHost = 'localhost';
        $dbName = 'certificates';
        $dbUser = 'root';
        $dbPass = '';

        // Create a new database connection
        $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

        // Prepare the SQL statement to insert the information into the "info" table
        $stmt = $conn->prepare('INSERT INTO info (fname, course, dateAttended) VALUES (:fname, :course, :dateAttended)');

        // Bind the parameters
        $stmt->bindParam('fname', $fname);
        $stmt->bindParam(':course', $course);
        $stmt->bindParam(':dateAttended', $dateAttended);

        // Execute the query
        if ($stmt->execute()) {
            // Insertion successful
            $success = 'Information added successfully.';
            header('Location:certSolar.php');
        } else {
            // Insertion failed
            $error = 'Failed to add information.';
        }
    } else {
        // Missing input
        $error = 'Please fill in all the fields.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
     <style type="text/css">
        button{
            height: 50px;
            padding: 5px;
            border: 1px solid rosybrown;
           border-radius: 20px;
            color: black;
            text-align: center;
          
        }
        button:hover{
            background: rosybrown;
            color: white;
            transition: 0.5s;

        }
        a{
            color: black;
        }
        a:hover{
color: white;
        }
        input{
            border-top: transparent;
            border-right: transparent;
            border-left: transparent;
            border-bottom: 2px solid rosybrown;
        }
        .form-button{
            border: 2px solid rosybrown;
            background: transparent;
            color: black;
        }
        .form-button:hover{
            color: white;
            background: rosybrown;
            transition: 0.5s;
        }
    </style>
    <center> 
    <h1></h1>

    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } ?>

    <?php if (isset($success)) { ?>
        <p><?php echo $success; ?></p>
    <?php } ?>

    <form method="POST" action="">
    <h1>Add Recipient of Advanced Excel Certificate</h1>
        <label>Name:</label><br>
        <input type="text" name="fname"required placeholder="enter name of recipient"><br>

        <label>Course:</label><br>
        <input type="text" name="course"required placeholder="enter name of course"><br>

        <label>Date Attended:</label><br>
        <input type="text" name="dateAttended" required placeholder="enter date of course"><br>

        <input type="submit" value="Generate Certificate" class="form-button">
    </form>
</center>
</body>
</html>