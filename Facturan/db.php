<php
$host = 'localhost';
$db = 'simple_login';
$user = 'root';
$pass = '';

try{
    $pdo = new PDO("mysql:host;dbname=$db;charset=utf8mb4",
    $user, $pass)
}catch (PDOExcemption $e){
    die("Connection failed: ". $e->get_Message())
}
?>