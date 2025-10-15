<!DOCTYPE html>
<html>

<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>User Registration</h2>
        <form action="register.php" method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="register" value="Register">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>

    <?php
if (isset($_POST['register'])) {
    include 'db_connect.php';

    // Get form data and sanitize
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Secure password

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!');</script>";
    } else {
        // Check if username already exists
        $checkUser = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $checkUser->bind_param("s", $username);
        $checkUser->execute();
        $result = $checkUser->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Username already exists!');</script>";
        } else {
            // Insert user data
            $stmt = $conn->prepare("INSERT INTO users (name, email, username, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $username, $password);

            if ($stmt->execute()) {
                echo "
                <script>
                    alert('Registration Successful! Redirecting to Login page...');
                    window.location.href = 'login.php';
                </script>
                ";
            } else {
                echo "<script>alert('Error: Unable to register user.');</script>";
            }
        }
    }
}
?>
</body>

</html>