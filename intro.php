<?php
if (isset($_POST['login'])){
    $filepath = "db.txt";

    if(file_exists($filepath)){
        $users = file($filepath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $login_success = false;

        $username = $_POST['username'];
        $password = $_POST['password'];

        foreach($users as $user_json){
            $user = json_decode($user_json, true);

            if($user['username'] === $username && $user['password'] === $password){
                $login_success = true;
                break;
            }
        }

        if($login_success){
            $msg = "<p class='success'>Login Successful 🎉</p>";
        } else {
            $msg = "<p class='error'>Invalid Username or Password</p>";
        }

    } else {
        $msg = "<p class='error'>Database file not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1d2b64, #f8cdda);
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
            border-color: #1d2b64;
            box-shadow: 0 0 5px rgba(29,43,100,0.5);
        }

        .btn {
            width: 95%;
            padding: 12px;
            background: #1d2b64;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0f1a40;
        }

        .link-btn {
            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #28a745;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }

        .link-btn:hover {
            background: #218838;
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
    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <input type="submit" class="btn" name="login" value="Login">
    </form>

    <!-- Message -->
    <?php
    if(isset($msg)) echo $msg;
    ?>

    <!-- Register Link -->
    <a href="register.php" class="link-btn">Create Account</a>
</div>

</body>
</html>