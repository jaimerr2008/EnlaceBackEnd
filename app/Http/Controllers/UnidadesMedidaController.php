<?php

namespace App\Http\Controllers;

use App\Models\unidades_medida;
use Illuminate\Http\Request;

class UnidadesMedidaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
        public function index($estado,$i)
    {
        switch ( $estado  ) {
                 case 'true':
                        $unidades_medida =  unidades_medida::where('uni_med_estado','=' ,'true')->get();

                     break;
                  case 'false':
                        $unidades_medida =  unidades_medida::where('uni_med_estado','=' ,'false')->get();
                     # code...
                     break;
                 
                 default:
                      $unidades_medida = unidades_medida::all();
                     break;
             } 
                return response()->json(array(
           'unidades_medida'    => $unidades_medida,
           'status' => 'success',
        ), 200);
       
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
 
    public function store(Request $request)
    {
          $json   = $request->input('json', null);
              $params = json_decode($json);
              $unidades_medida= new unidades_medida;
             
   $unidades_medida->uni_med_nombre = $params->uni_med_nombre;
   $unidades_medida->uni_med_estado = $params->uni_med_estado;
    
         if ($unidades_medida->uni_med_estado=="true") {
            $unidades_medida->uni_med_estado="true";
        }else{
            $unidades_medida->uni_med_estado="false";
        }

            //Guardamos el cambio en nuestro modelo
           $unidades_medida->save();
            $data = array(
                'unidades_medida'    => $unidades_medida,
                'status' => 'success',
                'code'   => 200,
            );
    
        return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\unidades_medida  $unidades_medida
     * @return \Illuminate\Http\Response
     */
    public function show(unidades_medida $unidades_medida)
    {
     
    return response()->json(array(
                'unidades_medida'    => $unidades_medida,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\unidades_medida  $unidades_medida
     * @return \Illuminate\Http\Response
     */
    public function edit(unidades_medida $unidades_medida)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\unidades_medida  $unidades_medida
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, unidades_medida $unidades_medida)
    {
         $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
            
             if ($params_Array['uni_med_estado']=="true") {
                  $params_Array['uni_med_estado']="true";
             }else{
                 $params_Array['uni_med_estado']="false";
             }
         if (!empty($params->uni_med_nombre)) {
            //Guardamos el cambio en nuestro modelo
            //var_dump($unidades_medida->id);
              unidades_medida::where('id', $unidades_medida->id)->update($params_Array);
         //  $usuario = Eps::where('id', $unidades_medida->id)->update($params_Array);
            $data = array(
                'unidades_medida'    => $params,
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
     * @param  \App\unidades_medida  $unidades_medida
     * @return \Illuminate\Http\Response
     */
    public function destroy(unidades_medida $unidades_medida)
    {
        //
    }
}
