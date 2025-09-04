<?php
// ✅ Login seguro: usa consultas preparadas y hash de contraseñas

$conn = new mysqli("localhost", "root", "", "test");

$stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE username = ?");
$stmt->bind_param("s", $_POST['username']);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    // Verificar hash
    if (password_verify($_POST['password'], $row['password_hash'])) {
        echo "Login exitoso ✅";
    } else {
        echo "Credenciales inválidas ❌";
    }
} else {
    echo "Credenciales inválidas ❌";
}
?>
