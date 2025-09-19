<?php 



class LogIn 
{  
    public $user = 'root';
    public $pass = '';
    public function __construct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pdo =  new PDO('mysql:host=localhost;dbname=blogus', $this->user, $this->pass);

            $email = $_POST['email'];
            $pass = $_POST['pass'];
            $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
            
            
            $sql = "SELECT id, email, pass FROM users WHERE email = ? AND pass = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email, $pass]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            
            if ($user && password_verify($pass, $hash)) {
                session_start();
                $_SESSION['email'] = $email;
                $_SESSION['pass'] = $pass;
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                header('Location: Admin.php');
                exit();
                echo "✅ Пользователь существует";
            } else {
                echo "❌ Пользователь не найден";
            }
        }   
    }
}


$auth = new LogIn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>Войти</title>
</head>
<body>
    <main class="auth">
    <h1 class="auth__title">
        Войти
    </h1>
    <form action="" method="post" class="auth__form">
        <label for="email" class="auth__email">
            Почта
            <input type="email" name="email" id="" class="auth__email-input">
        </label>
        <label for="pass" class="auth__password">
            Пароль
            <input type="password" name="pass" id="" class="auth__password-input">
        </label>
        
        <button type="submit" class="auth__btn auth__btn-reg">Войти</button>
        <button type="submit" class="auth__btn auth__btn-cancel">Отмена</button>
    </form>
    </main>
</body>
</html>