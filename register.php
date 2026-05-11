<?php
if (isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    if($username != "" && $password != "" && $email != ""){

        $data = [
            "username" => $username,
            "password" => $password,
            "email" => $email
        ];

        $data_string = json_encode($data) . "\n";

        file_put_contents("db.txt", $data_string, FILE_APPEND);

        $msg = "<p class='success'>Registration Successful 🎉</p>";
    } else {
        $msg = "<p class='error'>All fields are required</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            padding: 35px;
            width: 350px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #ff758c;
            box-shadow: 0 0 5px rgba(255,117,140,0.5);
        }

        .btn {
            width: 95%;
            padding: 12px;
            background: #ff758c;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e8435c;
        }

        .link-btn {
            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #1d2b64;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }

        .link-btn:hover {
            background: #0f1a40;
        }

        .success {
            color: green;
            margin-top: 10px;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

    </style>
</head>
<body>

<div class="card">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <input type="submit" class="btn" name="register" value="Register">
    </form>

    <!-- Message -->
    <?php
    if(isset($msg)) echo $msg;
    ?>

    <!-- Login Link -->
    <a href="intro.php" class="link-btn">Already have an account? Login</a>
</div>

</body>
</html>