<?php
session_start();

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/**
 * Agregar producto al carrito
 */
function agregarAlCarrito($id, $nombre, $precio, $imagen, $cantidad = 1) {
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] += $cantidad;
    } else {
        $_SESSION['carrito'][$id] = [
            'id' => $id,
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => $imagen,
            'cantidad' => $cantidad
        ];
    }
}

/**
 * Actualizar cantidad de un producto
 */
function actualizarCantidad($id, $cantidad) {
    if (isset($_SESSION['carrito'][$id])) {
        if ($cantidad <= 0) {
            unset($_SESSION['carrito'][$id]);
        } else {
            $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
        }
    }
}

/**
 * Eliminar producto del carrito
 */
function eliminarDelCarrito($id) {
    if (isset($_SESSION['carrito'][$id])) {
        unset($_SESSION['carrito'][$id]);
    }
}

/**
 * Vaciar carrito
 */
function vaciarCarrito() {
    $_SESSION['carrito'] = [];
}

/**
 * Obtener total del carrito
 */
function obtenerTotal() {
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    return $total;
}

/**
 * Obtener cantidad total de items
 */
function obtenerCantidadTotal() {
    $cantidad = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $cantidad += $item['cantidad'];
    }
    return $cantidad;
}

/**
 * Obtener productos del carrito
 */
function obtenerProductosCarrito() {
    return $_SESSION['carrito'];
}

/**
 * Verificar si el carrito está vacío
 */
function carritoVacio() {
    return empty($_SESSION['carrito']);
}

// Procesar acciones del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                if (isset($_POST['id'], $_POST['nombre'], $_POST['precio'], $_POST['imagen'])) {
                    agregarAlCarrito(
                        $_POST['id'],
                        $_POST['nombre'],
                        $_POST['precio'],
                        $_POST['imagen'],
                        isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1
                    );
                }
                break;
                
            case 'actualizar':
                if (isset($_POST['id'], $_POST['cantidad'])) {
                    actualizarCantidad($_POST['id'], (int)$_POST['cantidad']);
                }
                break;
                
            case 'eliminar':
                if (isset($_POST['id'])) {
                    eliminarDelCarrito($_POST['id']);
                }
                break;
                
            case 'vaciar':
                vaciarCarrito();
                break;
        }
        
        // Redirigir para evitar reenvío del formulario
        if (isset($_POST['redirect'])) {
            header('Location: ' . $_POST['redirect']);
            exit;
        }
    }
}
?> 