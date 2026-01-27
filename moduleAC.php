<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get submitted modules
    $module1 = $_POST['module1'];
    $module2 = $_POST['module2'];
    $module3 = $_POST['module3'];
    $module4 = $_POST['module4'];
    $module5 = $_POST['module5'];
    $module6 = $_POST['module6'];

    // Validate: ensure all fields are filled
    if (!empty($module1) && !empty($module2) && !empty($module3) &&
        !empty($module4) && !empty($module5) && !empty($module6)) {

        // Database credentials
        $dbHost = 'localhost';
        $dbName = 'certificates';
        $dbUser = 'root';
        $dbPass = '';

        try {
            // Create DB connection
            $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Insert into ac table
            $stmt = $conn->prepare('INSERT INTO ac 
                (module1, module2, module3, module4, module5, module6)
                VALUES (:module1, :module2, :module3, :module4, :module5, :module6)'
            );

            // Bind parameters
            $stmt->bindParam(':module1', $module1);
            $stmt->bindParam(':module2', $module2);
            $stmt->bindParam(':module3', $module3);
            $stmt->bindParam(':module4', $module4);
            $stmt->bindParam(':module5', $module5);
            $stmt->bindParam(':module6', $module6);

            // Execute query
            if ($stmt->execute()) {
                header('Location: cert.php');
                exit; // VERY IMPORTANT
            } else {
                $error = 'Failed to add information.';
            }

        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }

    } else {
        $error = 'Please fill in all the fields.';
    }
}
?>
✅ HTML FORM (Cleaned but unchanged functionality)
html
Copy code
<!DOCTYPE html>
<html>
<head>
    <title>Add Information</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<?php if (isset($error)) { ?>
    <p><?php echo $error; ?></p>
<?php } ?>

<style>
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
    <form method="POST" action="">
        <h1>Add Modules</h1>

        <label>Module 1:</label><br>
        <input type="text" name="module1" required><br>

        <label>Module 2:</label><br>
        <input type="text" name="module2" required><br>

        <label>Module 3:</label><br>
        <input type="text" name="module3" required><br>

        <label>Module 4:</label><br>
        <input type="text" name="module4" required><br>

        <label>Module 5:</label><br>
        <input type="text" name="module5" required><br>

        <label>Module 6:</label><br>
        <input type="text" name="module6" required><br><br>

        <input type="submit" value="Add Information" class="form-button">
    </form>
</center>

</body>
</html>