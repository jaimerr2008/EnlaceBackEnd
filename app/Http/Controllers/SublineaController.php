<?php

namespace App\Http\Controllers;

use App\Models\sublinea;
use Illuminate\Http\Request;

class SublineaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
       public function index($estado,$empresa_id)
    {
        switch ( $estado  ) {
                 case 'true':
                        $sublinea =  sublinea::where('estado_sub_lin','=' ,'true')->where('empresa_id','=' ,$empresa_id)->get();

                     break;
                  case 'false':
                        $sublinea =  sublinea::where('estado_sub_lin','=' ,'false')->where('empresa_id','=' ,$empresa_id)->get();
                     # code...
                     break;
                 
                 default:
                      $sublinea = sublinea::where('empresa_id','=' ,$empresa_id)->get();
                     break;
             } 
       $sublinea->load('lineas');
        return response()->json(array(
           'sublinea'    => $sublinea,
           'status' => 'success',
        ), 200);
       
    }
    
  
    
    public function store(Request $request)
    {
              $json   = $request->input('json', null);
              $params = json_decode($json);
              $sublinea= new sublinea;
 
         $sublinea->nom_sub_lin=$params->nom_sub_lin;
         $sublinea->estado_sub_lin=$params->estado_sub_lin;
         $sublinea->linea_id=$params->linea_id;
         $sublinea->empresa_id=$params->empresa_id;
        if ( $sublinea->estado_sub_lin=="true") {
             $sublinea->estado_sub_lin="true";
        }else{
             $sublinea->estado_sub_lin="false";
        }


        if (!empty($params->nom_sub_lin)  ) {
            //Guardamos el cambio en nuestro modelo
           $sublinea->save();
            $data = array(
                'sublinea'    => $sublinea,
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
     * @param  \App\sublinea  $sublinea
     * @return \Illuminate\Http\Response
     */
    public function show(sublinea $sublinea)
    {
           
            return response()->json(array(
                'Sublinea'    => $sublinea,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\sublinea  $sublinea
     * @return \Illuminate\Http\Response
     */
    public function edit(sublinea $sublinea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\sublinea  $sublinea
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, sublinea $sublinea)
    {
                        $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
             unset($params_Array['created_at']);
             unset($params_Array['lineas']);
            
             if ($params_Array['estado_sub_lin']=="true") {
                  $params_Array['estado_sub_lin']="true";
             }else{
                 $params_Array['estado_sub_lin']="false";
             }
         if (!empty($params->nom_sub_lin)  ) {
            //Guardamos el cambio en nuestro modelo
              Sublinea::where('id', $sublinea->id)->update($params_Array);
         //  $usuario = Eps::where('id', $sublinea->id)->update($params_Array);
            $data = array(
                
                'sublinea'    => $sublinea,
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
     * @param  \App\sublinea  $sublinea
     * @return \Illuminate\Http\Response
     */
    public function destroy(sublinea $sublinea)
    {
        //
    }
}
