<?php
// conexão com o banco de dados 

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

if (!defined('JWT_SECRET')) define('JWT_SECRET', $_ENV['JWT_SECRET']);
if (!defined('API_LOGIN_URL')) define('API_LOGIN_URL', $_ENV['API_LOGIN_URL']);
if (!defined('API_TRANSFER_URL')) define('API_TRANSFER_URL', $_ENV['API_TRANSFER_URL']);




$host = "localhost";
$db ="Nova-bank";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco: " . $e->getMessage());
}
?>

