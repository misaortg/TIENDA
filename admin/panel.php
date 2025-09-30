<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f1f4f9;
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .panel-card {
      border: none;
      border-radius: 15px;
      padding: 20px;
      background: #ffffff;
      box-shadow: 0 10px 20px rgba(0,0,0,0.06);
      transition: transform 0.2s ease;
    }

    .panel-card:hover {
      transform: translateY(-5px);
    }

    .panel-card i {
      font-size: 2rem;
      color: #0d6efd;
    }

    .btn {
      border-radius: 30px;
    }

    h3 {
      font-weight: 600;
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fs-4">🛠️ Panel de Administración</span>
    <div class="d-flex align-items-center">
      <span class="text-white me-3"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($admin) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </nav>

  <div class="container mt-5">
    <h3 class="mb-4 text-primary">Hola <strong><?= htmlspecialchars($admin) ?></strong>, ¿qué deseas hacer hoy?</h3>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="panel-card text-center">
          <i class="bi bi-box"></i>
          <h5 class="mt-2">Ver productos</h5>
          <p class="text-muted">Consulta y administra todos los productos disponibles.</p>
          <a href="ver_producto.php" class="btn btn-primary w-100">Ver</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="panel-card text-center">
          <i class="bi bi-plus-circle"></i>
          <h5 class="mt-2">Agregar productos</h5>
          <p class="text-muted">Añade nuevos productos al catálogo.</p>
          <a href="agregar_producto.php" class="btn btn-success w-100">Agregar</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="panel-card text-center">
          <i class="bi bi-trash3"></i>
          <h5 class="mt-2">Eliminar productos</h5>
          <p class="text-muted">Quita productos que ya no estén disponibles.</p>
          <a href="Eliminar.php" class="btn btn-danger w-100">Eliminar</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="panel-card text-center">
         <i class="bi bi-pencil-square"></i>
          <h5 class="mt-2">Actualizar productos</h5>
          <p class="text-muted">Actualiza la informacion del producto.</p>
          <a href="actualizar.php" class="btn btn-warning w-100">Actualizar</a>

        </div>
      </div>
    
<div class="col-md-6 col-lg-4">
  <div class="panel-card text-center">
    <i class="bi bi-receipt"></i>
    <h5 class="mt-2">Ver pagos realizados</h5>
    <p class="text-muted">Consulta la información de los pagos efectuados por los usuarios.</p>
    <a href="admin_pagos.php" class="btn btn-success w-100">Ver Pagos</a>
  </div>
</div>


      <div class="col-md-6 col-lg-4">
        <div class="panel-card text-center">
          <i class="bi bi-door-open"></i>
          <h5 class="mt-2">Salir del panel</h5>
          <p class="text-muted">Finaliza tu sesión de administración.</p>
          <a href="logout.php" class="btn btn-outline-danger w-100">Cerrar sesión</a>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
