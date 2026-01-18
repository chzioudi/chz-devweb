<?php
session_start();
$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utente = $_POST['username'];
    $password = $_POST['password'];
    if ($utente === '*****' && $password === '******') { // utente e passsword gli ho tolti
        $_SESSION['loggedin'] = true;
        header("Location: vedi_contact.php");
        exit();
    } else {
        $errore = "Credenziali errate.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Contact</title>
    <style>
        <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: ' Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f8f9fa, #e0eafc);
        color: #333;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login {
        width: 90%;
        max-width: 400px;
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }


    .login h2 {
        text-align: center;
        color: #007b5e;
        font-size: 30px;
        margin-bottom: 30px;
        padding-bottom:10px;
        border-bottom:solid 1px #007b5e;
    }

    .login label {
        display: block;
        margin-bottom: 15px;
        font-weight: 600;
        color: #495057;
    }

    .login input[type="text"],
    .login input[type="password"] {
        width: 95%;
        padding: 12px 15px;
        font-size: 16px;
        border: 1px solid #ced4da;
        border-radius: 5px;
        margin-top: 5px;
        transition: border-color 0.2s;
        box-shadow:inset 1px 0px 1px #000;
    }

    .login input:focus {
        border-color: #007b5e;
        outline: none;
        background-color: #ffffff;
    }

    .btn-login {
        display: block;
        width: 100%;
        padding: 12px;
        font-size: 18px;
        background-color: #007b5e;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-login:hover {
        background-color: #00614a;
        transform: scale(1.03);
    }

    .login p {
        margin-top: 15px;
        text-align: center;
        color: red;
        font-weight: 500;
    }

    @media (max-width: 500px) {
        .login {
            padding: 30px 20px;
        }
    }
</style>

</head>
<body>
    <div class="login">
        <form method="POST">
        <h2>Admin login</h2>
        <label>Username: <input type="text" name="username" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
    

<!-- Diventa: -->
<button type="submit" class="btn-login">Accedi</button>
<?php if ($errore): ?>
    <p><?= htmlspecialchars($errore) ?></p>
<?php endif; ?>

    </div>
</body>
</html>
