
<?php
 
 
function conectarbanco(){
$host = "localhost";
$user = "root";
$password = "Marcos@1905";
$database = "vitoria_lanche";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
 
return $conn;
}
 
?>