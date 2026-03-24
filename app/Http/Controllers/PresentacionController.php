<?php

namespace App\Http\Controllers;

use App\Models\presentacion;
use Illuminate\Http\Request;

class PresentacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($estado,$unidad_medida_id)
    {
        if (($unidad_medida_id=='no')&&($estado=='todos')) {
            $presentacion = presentacion::all();
        }else{
            if ($estado=='todos') {
             $presentacion =  presentacion::where('unidad_medida_id','=' ,$unidad_medida_id)->get();
            }elseif($unidad_medida_id=='no'){

             $presentacion =  presentacion::where('pre_estado','=' ,$estado)->get();
            }
            else{
             $presentacion =  presentacion::where('pre_estado','=' ,$estado)->where('unidad_medida_id','=' ,$unidad_medida_id)->get();   
            }
    }

     //$presentacion->load('unidades_medida');
        return response()->json(array(
           'presentacion'    => $presentacion,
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
       $json   = $request->input('json', null);
              $params = json_decode($json);
              $presentacion= new presentacion;
            
   $presentacion->pre_nombre = $params->pre_nombre;
   $presentacion->pre_alias = $params->pre_alias;
   $presentacion->pre_conversion = $params->pre_conversion;
   $presentacion->pre_tipo = $params->pre_tipo;
   $presentacion->pre_estado = $params->pre_estado;
   $presentacion->unidad_medida_id = $params->unidad_medida_id;
      if ($presentacion->pre_estado=="true") {
            $presentacion->pre_estado="true";
        }else{
            $presentacion->pre_estado="false";
        }

         if (!empty($params->pre_nombre)  ) {
            //Guardamos el cambio en nuestro modelo
           $presentacion->save();
            $data = array(
                'presentacion'    => $presentacion,
                'status' => 'success',
                'code'   => 200,
            );
        } else {
            $data = array(
                'message' => 'Error Datos obligatorios',
                'status'  => 'error',
                'code'    => 400,
            );

        }
        return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\presentacion  $presentacion
     * @return \Illuminate\Http\Response
     */
    public function show(presentacion $presentacion)
    {
       //  $presentacion->load('unidades_medida');
        return response()->json(array(
                'presentacion'    => $presentacion,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\presentacion  $presentacion
     * @return \Illuminate\Http\Response
     */
    public function edit(presentacion $presentacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\presentacion  $presentacion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, presentacion $presentacion)
    {
        $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
            
             if ($params_Array['pre_estado']=="true") {
                  $params_Array['pre_estado']="true";
             }else{
                 $params_Array['pre_estado']="false";
              }
       
         if (!empty($params->pre_nombre)) {
            //Guardamos el cambio en nuestro modelo
            //var_dump($presentacion->id);
              presentacion::where('id', $presentacion->id)->update($params_Array);
         //  $usuario = Eps::where('id', $presentacion->id)->update($params_Array);
            $data = array(
                'presentacion'    => $params,
                'status' => 'success',
                'code'   => 200,
            );

        } else {
            $data = array(
                'message' => 'Error Datos obligatorios',
                'status'  => 'error',
                'code'    => 400,
            );

        }
        return response()->json($data, 200);  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\presentacion  $presentacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(presentacion $presentacion)
    {
        //
    }
}
