<?php 

require 'authForm.php';


class Auth 
{  
    public $user = 'root';
    public $pass = '';
    public function __construct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pdo =  new PDO('mysql:host=localhost;dbname=blogus', $this->user, $this->pass);

            $name = $_POST['name'];
            $surname = $_POST['surname'];
            $email = $_POST['email'];
            $pass = $_POST['pass'];
            $name = htmlspecialchars(trim($name));
            $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);


            $sql = "INSERT INTO users (name, surname, email, pass)
                    VALUES (:name, :surname, :email, :pass)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':surname' => $surname,
                ':email' => $email,
                ':pass' => $pass,
            ]);


            header('Location: index.php'); // Или 'form.html?status=success'
            exit();
        }   
    }
}


$auth = new Auth();