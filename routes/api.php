<?php

 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\LineaController;
use App\Http\Controllers\SublineaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\UnidadesMedidaController;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\DetalleordenController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\BarrioController;
use App\Http\Controllers\CiudadController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\CoberturaController;
use App\Http\Controllers\ListaprecioController;
use App\Http\Controllers\ProductoProveedorController;
use App\Http\Controllers\ProductoEController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\ComisionController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ConfiguracionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('productos/{id}',[ProductoController::class,'actualizar']);
Route::post('empresas/{id}', [EmpresaController::class,'actualizar']);

Route::apiResource('lineas', LineaController::class);
Route::apiResource('sublineas', SublineaController::class);
Route::apiResource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor']);
Route::apiResource('productos', ProductoController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('calificaciones',CalificacionController::class)->parameters(['calificaciones' => 'calificacion']);
Route::apiResource('presentaciones', PresentacionController::class)->parameters(['presentaciones' => 'presentacion']);
Route::apiResource('unidades_medidas',UnidadesMedidaController::class);
Route::apiResource('empresas', EmpresaController::class);
Route::apiResource('ordenes', OrdenController::class)->parameters(['ordenes' => 'orden']);
Route::apiResource('detalle-ordenes', DetalleordenController::class)->parameters(['detalle-ordenes' => 'detalleorden']);
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('barrios', BarrioController::class);
Route::apiResource('ciudades', CiudadController::class)->parameters(['ciudades' => 'ciudad']);
Route::apiResource('departamentos', DepartamentoController::class);
Route::apiResource('coberturas', CoberturaController::class);
Route::apiResource('listas_precios', ListaprecioController::class);
Route::apiResource('producto_proveedor', ProductoProveedorController::class);
Route::apiResource('productoe', ProductoEController::class);
Route::apiResource('contratos', ContratoController::class);
Route::apiResource('comisiones', ComisionController::class)->parameters(['comisiones' => 'comision']);
Route::apiResource('configuraciones', ConfiguracionController::class)->parameters(['configuraciones' => 'configuracion']);
/////////////////////////*index con  otros parametros*////////////////////////////////////////////////
 
Route::get('lineas/{estado}/{i}', [LineaController::class,'index']);
Route::get('sublineas/{estado}/{i}',[SublineaController::class,'index']);
Route::get('proveedores/{estado}/{i}',[ProveedorController::class,'index']);
Route::get('productos/{estado}/{i}',[ProductoController::class,'index']);
Route::get('productos_por_linea_o_sublinea/{linea}/{sublinea}/{empresa_id}',[ProductoController::class,'linea_sublinea_filtro']);
Route::get('productos_filter/{estado}/{empresa_id}',[ProductoController::class,'productos_filter']);


Route::get('clientes/{estado}/{i}',[ClienteController::class,'index']);
Route::get('presentaciones/{estado}/{unidad_medida}',[PresentacionController::class,'index']);
Route::get('unidades_medidas/{estado}/{i}',  [UnidadesMedidaController::class,'index']);
Route::get('empresas/{estado}/{i}', [EmpresaController::class,'index']);
Route::get('ordenes/{estado}/{barrio_id}/{fecha_ini}/{fecha_fin}/{empresa_id}',[OrdenController::class,'index']);
Route::get('ordenes_x_cliente/{cliente_id}',[OrdenController::class,'ordenes_x_cliente']);
Route::get('ordenes_x_cliente_app/{cliente_id}',[OrdenController::class,'ordenes_x_cliente_app']);
Route::get('ordenes_reporte/{estado}/{barrio_id}/{fecha_ini}/{fecha_fin}/{empresa_id}',[OrdenController::class,'index2']);
Route::get('detalle-ordenes/{cliente_id}/{i}',[DetalleordenController::class,'index']);
Route::get('coberturas/{empresa_id}/{estado}',[CoberturaController::class,'index']);
Route::get('producto_proveedor/{producto_id}/{i}',[ProductoProveedorController::class,'index']);
Route::get('listas_precios/{producto_id}/{i}', [ListaprecioController::class,'index']);
Route::get('ciudades/{i}/{w}', [CiudadController::class,'ciudades_empresa']);
Route::get('ciudades/{i}/{w}/{ciudad_id}', [CiudadController::class,'empresas_ciudad']);
Route::get('departamentos/{i}/{ciudad_id}', [DepartamentoController::class,'departamentos']);

Route::get('login_usu_temporal_a_usu_logeado/{id_usuario_logeado}/{id_usuario_temporal}', [UsuarioController::class,'actualizar_usu_temporal_por_usuario_logeado']);
Route::get('ordenes_entregadas/{empresa_id}',[OrdenController::class,'ordenes_entregadas']);
Route::get('productos_importardos/{empresa_id}',[ProductoEController::class,'productos_importardos']);
Route::get('calculo_reputacion/{empresa_id}',[CalificacionController::class,'calculo_reputacion']);
Route::get('productos_n/{empresa_id}',[ProductoController::class,'productos_n']);

Route::get('empresa/{empresa_id}/productos',[EmpresaController::class,'productos']);

Route::get('tiendas_por_barrio/{barrio_id}',[EmpresaController::class,'tiendas_por_barrio']);
Route::get('calificacionesXempresa/{empresa_id}',[CalificacionController::class,'calificacionesXempresa']);
Route::get('contratosXempresa/{empresa_id}',[ContratoController::class,'contratosXempresa']);
Route::get('ComisionesXempresa/{empresa_id}',[ComisionController::class,'ComisionesXempresa']);
Route::get('orden_notificacion/{empresa_id}',[OrdenController::class,'orden_notificacion']);
Route::get('finalizar_orden/{orden_id}',[OrdenController::class,'finalizar_orden']);

Route::post('actualizar_token/{usuario}', [UsuarioController::class,'actualizar_token']);
Route::post('actualizar_contrasena/{usuario}', [UsuarioController::class,'actualizar_contrasena']);
Route::post('dar_de_baja', [UsuarioController::class,'dar_de_baja']);
Route::post('login', [UsuarioController::class,'login']);
Route::get('clienteXtelefono/{telefono}', [UsuarioController::class,'clienteXtelefono']);
Route::post('login2', [ClienteController::class,'login']);
Route::get('configuracionXempresa_id/{empresa_id}', [ConfiguracionController::class,'configuracionXempresa_id']);

Route::get('sendp', [TestController::class, 'sendp']);
Route::get('mqtt', [TestController::class, 'mqtt']);
////////////////////////////////******************************//////////////////////////////