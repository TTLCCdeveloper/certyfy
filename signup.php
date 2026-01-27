<?php
// Check if the signup form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted email and password
   // $email = $_POST['email'];
   // $password = $_POST['password'];
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Validate the email and password (you can add more validation if needed)
    if (!empty($email) && !empty($password)) {
        // Database credentials
        $dbHost = 'localhost';
        $dbName = 'certificates';
        $dbUser = 'root';
        $dbPass = '';

        // Create a new database connection
        $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

        // Prepare the SQL statement to insert a new user
        $stmt = $conn->prepare('INSERT INTO users (email, password) VALUES (:email, :password)');
        
        // Bind the email and password parameters
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        // Execute the query
        if ($stmt->execute()) {
            // Registration successful
            header('Location: login.php');
            exit;

            // Clear the form inputs
            $email = '';
            $password = '';
        } else {
            // Registration failed
            $error = 'Registration failed. Please try again.';
        }
    } else {
        // Missing email or password
        $error = 'Please enter both email and password';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="form-container">
   <!-- <h1>Signup</h1>-->

    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } elseif (isset($message)) { ?>
        <p><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST" action="">
       <!-- <label>Email:</label>-->
       <input type="email" name="email" required placeholder="enter your  email">
       <!-- <label>Password:</label>-->
       <input type="password" name="password" required placeholder="enter your  password">
        <input type="submit" value="Signup" class="form-button">
    </form>
    </div>
</body>
</html>