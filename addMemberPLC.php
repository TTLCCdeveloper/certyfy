<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted name, score, and date attended
    $fname = $_POST['fname'];

    $dateAttended = $_POST['dateAttended'];
     $score = $_POST['score'];

    // Validate the inputs (you can add more validation if needed)
    if (!empty($fname) && !empty($dateAttended)) {
        // Database credentials
        // Database credentials
        $dbHost = 'localhost';
        $dbName = 'certificates';
        $dbUser = 'root';
        $dbPass = '';

        // Create a new database connection
        $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

        // Prepare the SQL statement to insert the information into the "info" table
        $stmt = $conn->prepare('INSERT INTO info (fname, dateAttended, score) VALUES (:fname, :dateAttended, :score)');

        // Bind the parameters
        $stmt->bindParam('fname', $fname);
     
        $stmt->bindParam(':dateAttended', $dateAttended);
        $stmt->bindParam(':score', $score);

        // Execute the query
        if ($stmt->execute()) {
            // Insertion successful
            $success = 'Information added successfully.';
            header('Location:certPLC.php');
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
    <h2>Add Recipient of PLC Certificate</h2>
             <label>Name:</label><br>
        <input type="text" name="fname"required placeholder="enter name of recipient"><br>


        <label>Date Attended:</label><br>
        <input type="text" name="dateAttended" required placeholder="enter date of course"><br>

         <label>Score:</label><br>
        <input type="text" name="score" required placeholder="enter score"><br>

        <input type="submit" value="Generate Certificate" class="form-button">
    </form>
</center>
</body>
</html>