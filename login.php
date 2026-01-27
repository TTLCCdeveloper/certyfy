<?php
// Check if the login form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted email and password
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

        // Prepare the SQL statement to fetch the user with the given email and password
        $stmt = $conn->prepare('SELECT * FROM users WHERE email = :email AND password = :password LIMIT 1');

        // Bind the email and password parameters
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);

        // Execute the query
        $stmt->execute();

        // Fetch the user
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if a user is found
        if ($user) {
            // Login successful
            // Redirect to the next page
            header('Location:add.php');
            exit;
        } else {
            // Login failed
            $error = 'Invalid email or password';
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
    <title>Login</title>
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
    <h1>Login</h1>

    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Enter your email</label><br>
        <input type="email" name="email" required placeholder="enter your  email"><br>

        <label>Enter your password</label><br>
        <input type="password" name="password" required placeholder="enter your  password">

        <input type="submit" value="Login" class="form-button">
    </form>
</body>
</center>
</html>