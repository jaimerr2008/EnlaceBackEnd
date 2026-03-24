<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\TerceroController;
use App\Http\Controllers\ConceptoController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\TipoMovilController;
use App\Http\Controllers\TipoServicioController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\ModuloPerfilController;
use App\Http\Controllers\EmpresaTransporteController;
use App\Http\Controllers\AseguradoraController;
use App\Http\Controllers\CarteraController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\CajaPagoController;
use App\Http\Controllers\CanalController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculoDocumentoController;
use App\Http\Controllers\VehiculoSeguroController;
use App\Http\Controllers\TerceroVehiculoController;
use App\Http\Controllers\TipoQuejaController;
use App\Http\Controllers\QuejaController;
use App\Http\Controllers\TerceroDocumentoController;
use App\Http\Controllers\TerceroSeguroController;
use App\Http\Controllers\SeguimientoQuejaController;
use App\Http\Controllers\AdminController;
 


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
 Route::Apiresource('vehiculos', VehiculoController::class);
 Route::Apiresource('empresas', EmpresaController::class);
 Route::Apiresource('terceros', TerceroController::class);
 Route::Apiresource('conceptos', ConceptoController::class);
 Route::Apiresource('colores', ColorController::class)->parameters(['colores' => 'color']);
 Route::Apiresource('marcas', MarcaController::class);
 Route::Apiresource('modulos', ModuloController::class);
 Route::Apiresource('empresa_transporte', EmpresaTransporteController::class);
 Route::Apiresource('aseguradora', AseguradoraController::class);
 Route::Apiresource('perfiles', PerfilController::class)->parameters(['perfiles' => 'perfil']);
 Route::Apiresource('modulo_perfil', ModuloPerfilController::class);
 Route::Apiresource('carteras', CarteraController::class);
 Route::Apiresource('caja_pagos', CajaPagoController::class);
 Route::Apiresource('usuarios', UsuarioController::class);
 Route::Apiresource('vehiculo_documentos', VehiculoDocumentoController::class);
 Route::Apiresource('vehiculo_seguros', VehiculoSeguroController::class);
 Route::Apiresource('tercero_vehiculos', TerceroVehiculoController::class);
 Route::Apiresource('tercero_documentos', TerceroDocumentoController::class);
 Route::Apiresource('tercero_seguros', TerceroSeguroController::class);
 Route::Apiresource('quejas', QuejaController::class);
 Route::Apiresource('tipo_quejas', TipoQuejaController::class);
 Route::Apiresource('seguimiento_quejas', SeguimientoQuejaController::class);
 
 ///////*********//////////////////////ACCESOS AL GHOST////////****///////////////////******************
 Route::get('llenar_vehiculos_de_ghost/{empresa}/{usuario_id}', [VehiculoController::class,'llenar_vehiculos_de_ghost']);
 Route::get('llenar_tercero_de_ghost/{empresa}', [TerceroController::class,'llenar_tercero_de_ghost']);
 ///////*********************//////////////////********************///////////////////******************
 
 Route::Apiresource('pagos', PagoController::class);
 Route::prefix('pago')->group(function () {
     Route::get('/{placa}/{fini}/{ffin}', [PagoController::class,'find']);
 });
 
 
 Route::get('conceptos_por_empresa/{empresa_id}', [ConceptoController::class,'conceptos_por_empresa']);
 Route::get('tipo_movil_por_empresa/{empresa_id}', [TipoMovilController::class,'tipo_movil_por_empresa']);
 Route::get('tipo_servicio_por_empresa/{empresa_id}', [TipoServicioController::class,'tipo_servicio_por_empresa']);
 
 Route::get('vehiculos_por_empresa_id/{empresa_id}', [VehiculoController::class,'vehiculos_por_empresa_id']);
 Route::get('vehiculos_por_placa/{placa}', [VehiculoController::class,'vehiculos_por_placa']);
 Route::get('vehiculos_por_movil/{movil}', [VehiculoController::class,'vehiculos_por_movil']);

 Route::get('terceros_por_empresa_id/{empresa_id}', [TerceroController::class,'terceros_por_empresa_id']);
 Route::get('perfil_por_empresa/{empresa_id}/{estado}', [PerfilController::class,'perfil_por_empresa']);
 Route::get('modulos_por_empresa/{empresa_id}', [ModuloController::class,'modulo_por_empresa']);
 Route::get('modulo_perfil_por_perfil_id/{perfil_id}', [ModuloPerfilController::class,'modulo_perfil_por_perfil_id']);
 Route::get('encabezado_cartera/{placa}/{empresa_id}', [CarteraController::class,'encabezado_cartera']);
 Route::get('encabezado_cartera2/{placa}/{empresa_id}/{movil}', [CarteraController::class,'encabezado_cartera2']);
 Route::get('detalle_cartera/{placa}/{empresa_id}/{concepto}/{movil}', [CarteraController::class,'detalle_cartera']);
 Route::get('caja_pagos_por_empresa_id/{empresa_id}', [CajaPagoController::class,'caja_pagos_por_empresa_id']);
 Route::get('listar_pagos/{empresa_id}/{caja_id}/{fini}/{ffin}/{usuario_id}', [PagoController::class,'listar_pagos']);
 Route::get('canal_por_empresa_id/{empresa_id}', [CanalController::class,'canal_por_empresa_id']);
 Route::post('login',  [UsuarioController::class,'login']);
 Route::get('usuarios_por_empresa_id/{empresa_id}',  [UsuarioController::class,'usuarios_por_empresa_id']);
 Route::get('validando_conceptos/{fecha_ini}/{fecha_fin}/{empresa_id}/{concepto}/{placa}/{valor}/{movil}',  [CarteraController::class,'validando_conceptos']); 
 Route::get('quejas_por_empresa_id/{empresa_id}', [QuejaController::class,'quejas_por_empresa_id']);
 Route::get('tipo_quejas_por_empresa_id/{empresa_id}', [TipoQuejaController::class,'tipo_quejas_por_empresa_id']);

 Route::get('terceros_por_cedula/{cedula}/{empresa_id}', [TerceroController::class,'terceros_por_cedula']);
 
Route::prefix('admin')->group(function () {
    Route::get('/token/version', [AdminController::class, 'version']);
    Route::prefix('/app')->group(function () {
        Route::get('/verificar', [AdminController::class, 'verificar']);
        Route::get('/update', [AdminController::class, 'update']);
    });
});
