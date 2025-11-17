<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para las consultas SQL
Route::prefix('consultas')->group(function () {
    // Consulta 2: Pedidos del usuario con ID 2
    Route::get('/pedidos-usuario-2', [ConsultasController::class, 'pedidosUsuario2']);
    
    // Consulta 3: Pedidos con información de usuarios
    Route::get('/pedidos-con-usuarios', [ConsultasController::class, 'pedidosConUsuarios']);
    
    // Consulta 4: Pedidos entre $100 y $250
    Route::get('/pedidos-rango', [ConsultasController::class, 'pedidosEntreCienYDoscientosCincuenta']);
    
    // Consulta 5: Usuarios con nombres que empiezan con R
    Route::get('/usuarios-con-r', [ConsultasController::class, 'usuariosConR']);
    
    // Consulta 6: Contar pedidos del usuario 5
    Route::get('/contar-pedidos-usuario-5', [ConsultasController::class, 'contarPedidosUsuario5']);
    
    // Consulta 7: Pedidos ordenados por total descendente
    Route::get('/pedidos-ordenados', [ConsultasController::class, 'pedidosOrdenadosPorTotal']);
    
    // Consulta 8: Suma total de pedidos
    Route::get('/suma-total', [ConsultasController::class, 'sumaTotalPedidos']);
    
    // Consulta 9: Pedido más económico
    Route::get('/pedido-economico', [ConsultasController::class, 'pedidoMasEconomico']);
    
    // Consulta 10: Pedidos agrupados por usuario
    Route::get('/pedidos-agrupados', [ConsultasController::class, 'pedidosAgrupadosPorUsuario']);
    
    // Consulta adicional: Estadísticas por usuario
    Route::get('/estadisticas', [ConsultasController::class, 'estadisticasPorUsuario']);
    
    // Ruta para probar todas las consultas
    Route::get('/todas', [ConsultasController::class, 'todasLasConsultas']);
});
