<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasController extends Controller
{
    /**
     * Consulta 2: Recupera todos los pedidos asociados al usuario con ID 2
     * Usa Query Builder para obtener los pedidos del usuario con id_usuario = 2
     */
    public function pedidosUsuario2()
    {
        $pedidos = DB::table('pedidos')
            ->where('id_usuario', 2)
            ->get();
        
        return response()->json([
            'mensaje' => 'Pedidos del usuario con ID 2',
            'datos' => $pedidos
        ]);
    }

    /**
     * Consulta 3: Obtén la información detallada de los pedidos, 
     * incluyendo el nombre y correo electrónico de los usuarios
     * Usa JOIN para combinar las tablas pedidos y usuarios
     */
    public function pedidosConUsuarios()
    {
        $pedidos = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('pedidos.*', 'usuarios.nombre', 'usuarios.correo')
            ->get();
        
        return response()->json([
            'mensaje' => 'Pedidos con información de usuarios',
            'datos' => $pedidos
        ]);
    }

    /**
     * Consulta 4: Recupera todos los pedidos cuyo total esté en el rango de $100 a $250
     * Usa whereBetween para filtrar por rango de valores
     */
    public function pedidosEntreCienYDoscientosCincuenta()
    {
        $pedidos = DB::table('pedidos')
            ->whereBetween('total', [100, 250])
            ->get();
        
        return response()->json([
            'mensaje' => 'Pedidos con total entre $100 y $250',
            'datos' => $pedidos
        ]);
    }

    /**
     * Consulta 5: Encuentra todos los usuarios cuyos nombres comiencen con la letra "R"
     * Usa LIKE con el patrón 'R%' para buscar nombres que empiecen con R
     */
    public function usuariosConR()
    {
        $usuarios = DB::table('usuarios')
            ->where('nombre', 'LIKE', 'R%')
            ->get();
        
        return response()->json([
            'mensaje' => 'Usuarios cuyos nombres comienzan con "R"',
            'datos' => $usuarios
        ]);
    }

    /**
     * Consulta 6: Calcula el total de registros en la tabla de pedidos para el usuario con ID 5
     * Usa count() para contar los registros
     */
    public function contarPedidosUsuario5()
    {
        $total = DB::table('pedidos')
            ->where('id_usuario', 5)
            ->count();
        
        return response()->json([
            'mensaje' => 'Total de pedidos del usuario con ID 5',
            'total_pedidos' => $total
        ]);
    }

    /**
     * Consulta 7: Recupera todos los pedidos junto con la información de los usuarios,
     * ordenándolos de forma descendente según el total del pedido
     * Usa JOIN y orderBy para ordenar descendentemente
     */
    public function pedidosOrdenadosPorTotal()
    {
        $pedidos = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('pedidos.*', 'usuarios.nombre', 'usuarios.correo', 'usuarios.telefono')
            ->orderBy('pedidos.total', 'DESC')
            ->get();
        
        return response()->json([
            'mensaje' => 'Pedidos ordenados por total (descendente)',
            'datos' => $pedidos
        ]);
    }

    /**
     * Consulta 8: Obtén la suma total del campo "total" en la tabla de pedidos
     * Usa sum() para sumar todos los valores de la columna total
     */
    public function sumaTotalPedidos()
    {
        $suma = DB::table('pedidos')
            ->sum('total');
        
        return response()->json([
            'mensaje' => 'Suma total de todos los pedidos',
            'suma_total' => $suma
        ]);
    }

    /**
     * Consulta 9: Encuentra el pedido más económico, junto con el nombre del usuario asociado
     * Usa JOIN, orderBy y first() para obtener el pedido con menor total
     */
    public function pedidoMasEconomico()
    {
        $pedido = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('pedidos.*', 'usuarios.nombre', 'usuarios.correo')
            ->orderBy('pedidos.total', 'ASC')
            ->first();
        
        return response()->json([
            'mensaje' => 'Pedido más económico',
            'datos' => $pedido
        ]);
    }

    /**
     * Consulta 10: Obtén el producto, la cantidad y el total de cada pedido, 
     * agrupándolos por usuario
     * Usa JOIN y groupBy para agrupar los resultados por usuario
     */
    public function pedidosAgrupadosPorUsuario()
    {
        $pedidos = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select(
                'usuarios.id as usuario_id',
                'usuarios.nombre',
                'usuarios.correo',
                'pedidos.producto',
                'pedidos.cantidad',
                'pedidos.total'
            )
            ->orderBy('usuarios.id')
            ->get()
            ->groupBy('usuario_id');
        
        return response()->json([
            'mensaje' => 'Pedidos agrupados por usuario',
            'datos' => $pedidos
        ]);
    }

    /**
     * Método adicional: Obtener estadísticas por usuario
     * Agrupa y suma totales por cada usuario usando agregaciones
     */
    public function estadisticasPorUsuario()
    {
        $estadisticas = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select(
                'usuarios.id',
                'usuarios.nombre',
                'usuarios.correo',
                DB::raw('COUNT(pedidos.id) as total_pedidos'),
                DB::raw('SUM(pedidos.total) as suma_total'),
                DB::raw('AVG(pedidos.total) as promedio_total')
            )
            ->groupBy('usuarios.id', 'usuarios.nombre', 'usuarios.correo')
            ->get();
        
        return response()->json([
            'mensaje' => 'Estadísticas de pedidos por usuario',
            'datos' => $estadisticas
        ]);
    }

    /**
     * Método para probar todas las consultas de una vez
     * Ejecuta todas las consultas y devuelve un resumen
     */
    public function todasLasConsultas()
    {
        return response()->json([
            'consulta_2' => $this->pedidosUsuario2()->getData(),
            'consulta_3' => $this->pedidosConUsuarios()->getData(),
            'consulta_4' => $this->pedidosEntreCienYDoscientosCincuenta()->getData(),
            'consulta_5' => $this->usuariosConR()->getData(),
            'consulta_6' => $this->contarPedidosUsuario5()->getData(),
            'consulta_7' => $this->pedidosOrdenadosPorTotal()->getData(),
            'consulta_8' => $this->sumaTotalPedidos()->getData(),
            'consulta_9' => $this->pedidoMasEconomico()->getData(),
            'consulta_10' => $this->pedidosAgrupadosPorUsuario()->getData(),
            'estadisticas' => $this->estadisticasPorUsuario()->getData(),
        ]);
    }
}
