<?php

namespace App\Http\Controllers;

use App\Models\linea;
use Illuminate\Http\Request;

class LineaController extends Controller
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
            $Lineas =  Linea::where('estado_lin','=' ,'true')->where('empresa_id','=' ,$empresa_id)->get();
         break;
      case 'false':
            $Lineas =  Linea::where('estado_lin','=' ,'false')->where('empresa_id','=' ,$empresa_id)->get();
         # code...
         break;
     
     default:
          $Lineas = Linea::where('empresa_id','=' ,$empresa_id)->get();
         break;
 }
  $Lineas->load('sublineas');
        return response()->json(array(
           'Lineas'    => $Lineas,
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
         $Linea= new Linea;


          
         $Linea->nom_lin=$params->nom_lin;
         $Linea->estado_lin=$params->estado_lin;
         $Linea->empresa_id=$params->empresa_id;

        if ($Linea->estado_lin=="true") {
            $Linea->estado_lin="true";
        }else{
            $Linea->estado_lin="false";
        }

        if (!empty($params->nom_lin)  ) {
            //Guardamos el cambio en nuestro modelo
           $Linea->save();
            $data = array(
                'Linea'    => $Linea,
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
     * @param  \App\linea  $linea
     * @return \Illuminate\Http\Response
     */
    public function show(linea $linea)
    {
 //var
       
            
            return response()->json(array(
                'Linea'    => $linea,
                'status' => 'success',
            ), 200);
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\linea  $linea
     * @return \Illuminate\Http\Response
     */
    public function edit(linea $linea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\linea  $linea
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, linea $linea)
    {
        $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
         $Linea= new Linea;
 
        unset($params_Array['id']);
        unset($params_Array['created_at']);
        unset($params_Array['sublineas']);
           
       if ($params_Array['estado_lin']=="true") {
            $params_Array['estado_lin']="true";
        }else{
           $params_Array['estado_lin']="false";
        }
         
 
        if (!empty($params->nom_lin)  ) {
            //Guardamos el cambio en nuestro modelo
          Linea::where('id', $linea->id)->update($params_Array);
         
            $data = array(
                
                'Linea'    => $Linea,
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
     * @param  \App\linea  $linea
     * @return \Illuminate\Http\Response
     */
    public function destroy(linea $linea)
    {
        //
    }
}
