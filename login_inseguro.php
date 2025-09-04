<?php
// ❌ Login inseguro: vulnerable a SQL Injection y sin hash de contraseñas

$conn = new mysqli("localhost", "root", "", "test");

// Usuario y contraseña desde formulario (ejemplo simple)
$username = $_POST['username'];
$password = $_POST['password'];

// Consulta directa: PELIGROSA
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Login exitoso ✅ (pero inseguro)";
} else {
    echo "Credenciales inválidas ❌";
}
?>
