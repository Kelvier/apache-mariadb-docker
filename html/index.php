<?php
$host = "mariadb";
$port = "3306";
$db   = "prueba";
$user = "user";
$pass = "user123";

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$db",
        $user,
        $pass
    );

    $stmt = $conn->query("SELECT nombre FROM personas");
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h1>Datos en la base de datos</h1>";
    foreach ($resultado as $fila) {
        echo "<p>Nombre: " . $fila['nombre'] . "</p>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
