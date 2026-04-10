<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "aku" && $password == "1234567") {
        header("Location: formulir.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pendaftaran Ekstrakurikuler</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background-color: white;
            padding: 30px 40px;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 340px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 18px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .form-group label {
            width: 90px;
            font-size: 14px;
            color: #333;
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
            flex: 1;
            padding: 5px 8px;
            border: 1px solid #aaa;
            font-size: 14px;
            background-color: #ffffcc;
        }

        .btn-kirim {
            display: block;
            margin-top: 15px;
            padding: 6px 18px;
            background-color: #e0e0e0;
            border: 1px solid #aaa;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-kirim:hover {
            background-color: #c8c8c8;
        }

        .error-msg {
            color: red;
            font-size: 13px;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Halaman Login</h2>

    <form method="POST" action="">

        <div class="form-group">
            <label for="username">Username :</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="password">Password :</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn-kirim">KIRIM</button>

    </form>

    <?php
    if (isset($error)) {
        echo "<p class='error-msg'>$error</p>";
    }
    ?>
</div>

</body>
</html>