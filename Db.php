
<?php 

require 'From.php';

class Db {

    public $user = 'root';
    public $pass = '';  
    public function __construct() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $pdo =  new PDO('mysql:host=localhost;dbname=blogus', $this->user, $this->pass);
        $name = htmlspecialchars($_POST['name']);
        $surname = htmlspecialchars($_POST['surname']);
        $age = htmlspecialchars($_POST['age']);


        $sql = "INSERT INTO user (name, surname, age) VALUES (:name, :surname, :age)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':surname' => $surname,
            ':age' => $age,
        ]);
        header('Location: Db.php'); // Или 'form.html?status=success'
        exit();
    }
    } 
    
}

$db = new Db();