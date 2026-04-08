<?php
header('Content-Type: application/json');
session_start();

$conn = new mysqli("localhost", "root", "", "archivo_creativo");

function registrarLog($accion, $detalle) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO auditoria (accion, detalle) VALUES (?, ?)");
    $stmt->bind_param("ss", $accion, $detalle);
    $stmt->execute();
}

$accion = $_GET['accion'] ?? '';

// --- LOGIN ---
if ($accion == 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    $hash = $data['hash'];
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE password_hash = ?");
    $stmt->bind_param("s", $hash);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['autenticado'] = true;
        registrarLog("LOGIN", "Acceso exitoso al sistema");
        echo json_encode(["success" => true]);
    } else {
        registrarLog("LOGIN_FALLIDO", "Intento de acceso con hash incorrecto");
        echo json_encode(["success" => false]);
    }
}

// --- LISTAR (Público) ---
if ($accion == 'listar') {
    $sql = isset($_SESSION['autenticado']) ? "SELECT * FROM proyectos" : "SELECT * FROM proyectos WHERE visible = 1";
    $res = $conn->query($sql . " ORDER BY fecha DESC");
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
}

// --- GUARDAR (Protegido) ---
if ($accion == 'guardar' && isset($_SESSION['autenticado'])) {
    $p = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("INSERT INTO proyectos (titulo, fecha, img, repo, live, descripcion) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $p['titulo'], $p['fecha'], $p['img'], $p['repo'], $p['live'], $p['desc']);
    $stmt->execute();
    registrarLog("AGREGAR", "Se añadió el proyecto: " . $p['titulo']);
    echo json_encode(["success" => true]);
}

// --- ELIMINAR (Protegido) ---
if ($accion == 'eliminar' && isset($_SESSION['autenticado'])) {
    $id = $_GET['id'];
    registrarLog("BORRAR", "Se eliminó el proyecto con ID: " . $id);
    $conn->query("DELETE FROM proyectos WHERE id = $id");
    echo json_encode(["success" => true]);
}
?>
