<?php

namespace App\Http\Controllers;

use App\Models\cobertura;
use Illuminate\Http\Request;

class CoberturaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($empresa_id,$estado)
    {   // $Cobertura = cobertura::all();    
        $Cobertura =  cobertura::where('cob_estado','=' ,$estado)->where('empresa_id','=' ,$empresa_id)->get();
        $Cobertura->load('empresa','barrio');
     return response()->json(array(
           'Cobertura'    => $Cobertura,
           'status' => 'success',
        ), 200);
   
      //   var_dump($Cobertura);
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
              $cobertura= new cobertura;

         
           $cobertura->empresa_id = $params->empresa_id;
           $cobertura->barrio_id = $params->barrio_id;
           $cobertura->barrio_id = $params->barrio_id;
           $cobertura->cob_estado = $params->cob_estado;
            if ($cobertura->cob_estado=="true") {
               $cobertura->cob_estado="true";
             }else{
              $cobertura->cob_estado="false";
             }
        if (!empty($params->empresa_id)) {
            //Guardamos el cambio en nuestro modelo
           $cobertura->save();
            $data = array(
                'cobertura'    => $cobertura,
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
     * @param  \App\cobertura  $cobertura
     * @return \Illuminate\Http\Response
     */
    public function show(cobertura $cobertura)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\cobertura  $cobertura
     * @return \Illuminate\Http\Response
     */
    public function edit(cobertura $cobertura)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\cobertura  $cobertura
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, cobertura $cobertura)
    {
           $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
             if ($params_Array['cob_estado']=="true") {
                 $params_Array['cob_estado']="true";
            }else{
                 $params_Array['cob_estado']="false";
            }
         
         if (!empty($params->empresa_id)) {
            //Guardamos el cambio en nuestro modelo
            
              cobertura::where('id', $cobertura->id)->update($params_Array);
         
            $data = array(
                'cobertura'    => $params,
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
     * @param  \App\cobertura  $cobertura
     * @return \Illuminate\Http\Response
     */
    public function destroy(cobertura $cobertura)
    {
        //
    }
}
