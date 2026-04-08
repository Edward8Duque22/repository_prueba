<?php
// Protección de seguridad: Si no hay sesión, regresa al login
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración — Archivo Creativo</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300&family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="header-brand">
        <div class="logo-mark">🛠</div>
        <div>
            <h1>Panel de Administración</h1>
            <p>GESTIÓN DE BASE DE DATOS</p>
        </div>
    </div>
    <div class="header-right">
        <a href="index.html" class="btn btn-ghost">← Ver repositorio</a>
        <a href="logout.php" class="btn btn-danger">Cerrar Sesión 🔓</a>
    </div>
</header>

<div class="container admin-layout">
    <aside class="admin-sidebar">
        <div class="sticky-form">
            <h3>Nuevo Registro</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label>Título del proyecto</label>
                    <input type="text" id="titulo" placeholder="Ej: App Web v1">
                </div>
                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" id="fecha">
                </div>
                <div class="form-group">
                    <label>Imagen (Archivo)</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="foto" accept="image/*" onchange="document.getElementById('file-name').textContent = this.files[0].name">
                        <span id="file-name">Seleccionar imagen...</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Repositorio (URL)</label>
                    <input type="text" id="repo" placeholder="https://github.com/...">
                </div>
                <div class="form-group">
                    <label>Live Demo (URL)</label>
                    <input type="text" id="live" placeholder="https://demo.com/...">
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea id="desc" rows="3" placeholder="Breve descripción..."></textarea>
                </div>
                <button class="btn btn-accent btn-full" onclick="agregarProyecto()">Guardar y Registrar</button>
            </div>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-header-list">
            <h3>Proyectos en Base de Datos</h3>
        </div>
        
        <div id="admin-lista" class="admin-list-container">
            </div>
    </main>
</div>

<div id="toast" class="toast"></div>

<script src="script.js"></script>
<script>
    // Al cargar la página, traemos los datos de la API
    document.addEventListener('DOMContentLoaded', cargarAdmin);

    async function cargarAdmin() {
        const lista = document.getElementById('admin-lista');
        const res = await fetch('api.php?accion=listar');
        const proyectos = await res.json();

        if (proyectos.length === 0) {
            lista.innerHTML = '<div class="empty-state"><p>No hay proyectos registrados.</p></div>';
            return;
        }

        lista.innerHTML = proyectos.map(p => `
            <div class="admin-card">
                <div class="admin-card-thumb">
                    <img src="${p.img}" alt="miniatura">
                </div>
                <div class="admin-card-info">
                    <h4>${p.titulo}</h4>
                    <span class="meta">${p.fecha}</span>
                </div>
                <div class="admin-card-actions">
                    <button class="btn btn-danger" onclick="eliminarProyecto(${p.id})">
                        Eliminar 🗑️
                    </button>
                </div>
            </div>
        `).join('');
    }
</script>
</body>
</html>
