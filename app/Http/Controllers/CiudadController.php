<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\ciudad;
use App\Models\Empresa;
use Illuminate\Http\Request;

class CiudadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function empresas_ciudad($i,$w,$ciudad_id)
    {

        $Empresa=Empresa::where('emp_estado','=' ,'true')->where('ciudad_id','=' ,$ciudad_id)->get();
        $Empresa->load('barrio', 'lineas');
         return response()->json(array(
               'Empresas'    => $Empresa,
               'status' => 'success',
            ), 200);
    }
    public function ciudades_empresa($i,$w)
    {

    $result=DB::table('ciudades')->join('empresas', 'ciudades.id', '=', 'empresas.ciudad_id')
    ->select( 'ciudades.id','ciudades.ciuCodigo','ciudades.ciuNombre','ciudades.ciuEstado','ciudades.departamento_id')
    ->where('empresas.emp_estado', '=', 'true')
    ->where('ciudades.ciuEstado', '=', 'true')
    ->groupBy('ciudades.id','ciudades.ciuCodigo','ciudades.ciuNombre','ciudades.ciuEstado','ciudades.departamento_id')
    ->get();
     return response()->json(array(
           'ciudad'    => $result,
           'status' => 'success',
        ), 200);
    }

    
    public function index()
    {
        $ciudad = ciudad::all();
              
      $ciudad->load('departamento');
      $ciudad->load('barrio');
        return response()->json(array(
           'ciudad'    => $ciudad,
           'status' => 'success',
        ), 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function show(ciudad $ciudad)
    {
        $ciudad->load('departamento','barrio');
        return response()->json(array(
           'ciudad'    => $ciudad,
           'status' => 'success',
        ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function edit(ciudad $ciudad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ciudad $ciudad)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function destroy(ciudad $ciudad)
    {
        //
    }
}
