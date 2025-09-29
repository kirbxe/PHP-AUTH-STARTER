<?php
include("database.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>

<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center">
    <form style="gap:3px; display: flex; flex-direction: column; " action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <h2>Welcome to Fakebook!</h2>
        <label for="">username:</label><br>
        <input type="text" name="username"><br>
        <label for="">password</label><br>
        <input type="password" name="password"><br>
        <input type="submit" name="submit" value="Log In">
        <span>Don't have an account?<a style="color: blue;" href="regpage.php">Register</a></span>
    </form>
</body>

</html>
<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $usernameInput = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $passwordInput = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);

    if (isset($usernameInput) && isset($passwordInput)) {

        $sql = "SELECT password FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        $stmt->bind_param('s', $usernameInput);

        if ($stmt->execute()) {

            $result = $stmt->get_result();
            if ($result->num_rows > 0) {

                $row = mysqli_fetch_assoc($result);
                if (password_verify($passwordInput, $row['password'])) {
                    echo 'You are logged in!';
                } else {
                    echo 'Password not correct!!';
                }
            } else {
                echo 'User not found';
            }
        }
    } else {

        echo 'You are missing login/password';
    }
}





?>