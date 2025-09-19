<?php 
class Admin 
{
    
    public $user = 'root';
    public $pass = '';
    public function __construct() {
        session_start();
        $user_id = $_SESSION['user_id'];
        if (!isset($_SESSION['user_id'])) {
            header('Location: LogIn.php');
            exit();
        }
        $pdo =  new PDO('mysql:host=localhost;dbname=blogus', $this->user, $this->pass);

        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

    }
    
}

$admin = new Admin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>Admin</title>
</head>
<body>
    <header class="header">
        <div class="header__wrapper">
            <div class="header__menu">
                <a href="#" class="header__link">
                    <img class="header__logo" src="img/logo.svg" alt="">
                </a>
                <ul class="header__ul">
                    <li class="header__li">
                        <a href="http://localhost/blogus/Auth.php">Регистрация</a>
                    </li>
                    <li class="header__li">
                        <a href="http://localhost/blogus/Auth.php">Войти</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <main class="main">
        <!-- <form action="" class="post__form">
            <label for="">
                Название статьи
                <input type="text" name="name_post" id="">
            </label>
            <label for="">
                Текст статьи
                <input type="text" name="content_post" id="">
            </label>
        </form> -->
        <h1>Имя <?php echo htmlspecialchars($_SESSION['user']['name']); ?></h1>
    </main>
</body>
</html>