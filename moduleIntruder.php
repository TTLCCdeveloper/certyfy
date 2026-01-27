<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted name, course, and date attended
    $module1 = $_POST['module1'];
    $module2 = $_POST['module2'];
    $module3 = $_POST['module3'];
    $module4 =  $_POST['module4'];
    $module5 =  $_POST['module5'];
    $module6 =  $_POST['module6'];
    $module7 =  $_POST['module7'];
    $module8 =  $_POST['module8'];
    $module9 =  $_POST['module9'];
    // Validate the inputs (you can add more validation if needed)
    if (!empty( $module1) && !empty( $module2) && !empty( $module3) && !empty( $module4) && !empty( $module5)  && !empty( $module6) && !empty( $module7) && !empty( $module8) && !empty( $module9)) {
        // Database credentials
        // Database credentials
        $dbHost = 'localhost';
        $dbName = 'certificates';
        $dbUser = 'root';
        $dbPass = '';

        // Create a new database connection
        $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

        // Prepare the SQL statement to insert the information into the "info" table
        $stmt = $conn->prepare('INSERT INTO intruderalarm (module1,module2,module3,module4,module5,module6,module7,module8,module9) VALUES ( :module1,:module2,:module3,:module4,:module5,:module6,:module7,:module8,:module9)');
        // Bind the parameters
        $stmt->bindParam(':module1', $module1);
        $stmt->bindParam(':module2', $module2);
        $stmt->bindParam(':module3', $module3);
        $stmt->bindParam(':module4', $module4);
        $stmt->bindParam(':module5', $module5);
        $stmt->bindParam(':module6', $module6);
        $stmt->bindParam(':module7', $module7);
        $stmt->bindParam(':module8', $module8);
        $stmt->bindParam(':module9', $module9);
        // Execute the query
        if ($stmt->execute()) {
            // Insertion successful
            $success = 'Information added successfully.';
            header('Location:cert.php');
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
    <title>Add Information</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>


    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } ?>

    <?php if (isset($success)) { ?>
        <p><?php echo $success; ?></p>
    <?php } ?>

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
<h2> Add Information</h2>
    <form method="POST" action="" >
   
        <label>module1:</label><br>
        <input type="text" name="module1"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;" w-100><br>

        <label>module2:</label><br>
        <input type="text" name="module2"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>

        <label>module3:</label><br>
        <input type="text" name="module3"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>

        <label> module4:</label><br>
        <input type="text" name="module4"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>
        <label> module5:</label><br>
        <input type="text" name="module5"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>
        <label> module6:</label><br>
        <input type="text" name="module6"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>
<label> module7:</label><br>
        <input type="text" name="module7"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>

        <label> module8:</label><br>
        <input type="text" name="module8"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>

        <label> module9:</label><br>
        <input type="text" name="module9"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>
<style type="text/css">.form-button{background: transparent; color: black;} .form-button:hover{background: rosybrown; transition: 0.5s; color: white;}</style>
        <input type="submit" value="Add Information" class="form-button" style="border: 2px solid rosybrown;">

    </form> </center>
</body>
</html>
                    <div class="row">
                        <div class="col-md-12">
                            <!---<button type="submit" class="btn bg-gradient-dark w-100">Save Record</button>--->
                        </div>
                    </div>
                </form>

</body>
</html>