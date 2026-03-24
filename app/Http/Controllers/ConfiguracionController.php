<?php

namespace App\Http\Controllers;

use App\Models\configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
          $json = $request->input('json', null);

        $params = json_decode($json);
        

               $configuracion = configuracion::find($params->id);
                        if (empty($configuracion)) {
                        $configuracion  = new configuracion;
                        }
               // $configuracion  = new Comision;
            $configuracion->empresa_id                 = $params->empresa_id;
            $configuracion->con_estado                 = $params->con_estado;
            $configuracion->con_comision               = $params->con_comision;
            $configuracion->con_lunes_hora_inicio      = $params->con_lunes_hora_inicio;
            $configuracion->con_lunes_hora_fin         = $params->con_lunes_hora_fin;
            $configuracion->con_martes_hora_inicio     = $params->con_martes_hora_inicio;
            $configuracion->con_martes_hora_fin        = $params->con_martes_hora_fin;
            $configuracion->con_miercoles_hora_inicio  = $params->con_miercoles_hora_inicio;
            $configuracion->con_miercoles_hora_fin     = $params->con_miercoles_hora_fin;
            $configuracion->con_jueves_hora_inicio     = $params->con_jueves_hora_inicio;
            $configuracion->con_jueves_hora_fin        = $params->con_jueves_hora_fin;
            $configuracion->con_viernes_hora_inicio    = $params->con_viernes_hora_inicio;
            $configuracion->con_viernes_hora_fin       = $params->con_viernes_hora_fin;
            $configuracion->con_sabado_hora_inicio     = $params->con_sabado_hora_inicio;
            $configuracion->con_sabado_hora_fin        = $params->con_sabado_hora_fin;
            $configuracion->con_domingo_hora_inicio    = $params->con_domingo_hora_inicio;
            $configuracion->con_domingo_hora_fin       = $params->con_domingo_hora_fin;
           
 
           
                 
        
 
               $configuracion->save();
                 

                $data = array(
                    'configuracion'      =>$configuracion,
                    
                    'status'  => 'success',
                    'code'    => 200, 
                    'message' => 'configuracion  registrarda Correctamente');

            

        
        return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\configuracion  $configuracion
     * @return \Illuminate\Http\Response
     */
    public function show(configuracion $configuracion)
    {
     
        return response()->json(array(
           'configuracion'    => $configuracion,
           'status' => 'success',
        ), 200);
    }
 
 public function configuracionXempresa_id($empresa_id)
    {
     $configuracion=configuracion::where('empresa_id','=',$empresa_id)->first();
     if($configuracion!=null){
         $configuracion->load('empresa');
     }
     if ($configuracion) {
         return response()->json(array(
           'configuracion'    => $configuracion,
           'status' => 'success',
        ), 200);
     }else{
         return response()->json(array(
           'configuracion'    => $configuracion,
           'status' => 'error',
        ), 200);
     }
       
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\configuracion  $configuracion
     * @return \Illuminate\Http\Response
     */
    public function edit(configuracion $configuracion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\configuracion  $configuracion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, configuracion $configuracion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\configuracion  $configuracion
     * @return \Illuminate\Http\Response
     */
    public function destroy(configuracion $configuracion)
    {
        //
    }
}
