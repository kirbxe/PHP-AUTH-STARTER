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
        <input type="submit" name="submit" value="Register">
        <span>Are you already registered?<a style="color: blue;" href="loginpage.php">Log in</a></span>

    </form>
</body>

</html>



<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $usernameInput = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $passwordInput = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

    if (empty($usernameInput)) {

        echo "Please enter a username!!";
    } elseif (empty($passwordInput)) {

        echo "Please enter a password!!";
    } else {
        $sqlSelect = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sqlSelect);
        if (!$stmt) {
            echo "Request dont prepare: " . mysqli_error($conn);
        }
        $stmt->bind_param("s", $usernameInput);

        if ($stmt->execute()) {

            $result = mysqli_stmt_get_result($stmt);
            if ($result->num_rows > 0) {
                echo "User registered else";
            } else {
                $hashpassword = password_hash($passwordInput, PASSWORD_DEFAULT);
                $sqlInsert = "INSERT INTO users (username, password) 
                    VALUES (?,?)";
                $stmt = mysqli_prepare($conn, $sqlInsert);
                $stmt->bind_param("ss", $usernameInput, $hashpassword);
                if ($stmt->execute()) {
                    echo "User $usernameInput has been registred!";
                    mysqli_stmt_close($stmt);
                } else {

                    echo "User could not register" . mysqli_error($conn);
                    mysqli_stmt_close($stmt);
                }
            }
        } else {

            echo "Error from request: " . mysqli_error($conn);
        }
    }
}



