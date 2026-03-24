<?php

namespace App\Http\Controllers;

use App\listas_precio;
use Illuminate\Http\Request;

class ListaprecioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($producto_id,$i)
    {
    
              
        $listas_precio = listas_precio::where('productos_id','=' ,$producto_id)->get();
      $listas_precio->load('presentacion');
        return response()->json(array(
           'listas_precio'    => $listas_precio,
           'status' => 'success',
        ), 200);
       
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
              $params = json_decode('['.$json.']',true);
             
  
            var_dump($params);
            for ($i=0; $i < count($params); $i++) { 
				$params[$i]["created_at"]=date("Y-m-d H:i:s");
				$params[$i]["updated_at"]=date("Y-m-d H:i:s");
            }
           
         if (!empty($params)) {
            listas_precio::insert($params); 
          
            //Guardamos el cambio en nuestro modelo
          
            $data = array(
                'message' => 'Datos Insertados',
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
     * @param  \App\listas_precio  $listas_precio
     * @return \Illuminate\Http\Response
     */
    public function show(listas_precio $listas_precio)
    {
      
        return response()->json(array(
           'listas_precio'    => $listas_precio,
           'status' => 'success',
        ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\listas_precio  $listas_precio
     * @return \Illuminate\Http\Response
     */
    public function edit(listas_precio $listas_precio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\listas_precio  $listas_precio
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, listas_precio $listas_precio)
    {
        $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
         $listas_precio= new listas_precio;
 
        unset($params_Array['id']);
        unset($params_Array['created_at']);
           
       if ($params_Array['lis_pre_estado']=="true") {
            $params_Array['lis_pre_estado']="true";
        }else{
           $params_Array['lis_pre_estado']="false";
        }
         

        if (!empty($params->lis_pre_estado)) {
            //Guardamos el cambio en nuestro modelo
          listas_precio::where('id', $listas_precio->id)->update($params_Array);
         //  $usuario = Eps::where('id', $listas_precio->id)->update($params_Array);
            $data = array(
                
                'listas_precio'    => $listas_precio,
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
     * @param  \App\listas_precio  $listas_precio
     * @return \Illuminate\Http\Response
     */
    public function destroy(listas_precio $listas_precio)
    {
          $id=$listas_precio->id;
       $res = listas_precio::destroy($id);
        if ($res) {
            return response()->json([
                'status' => 'success',
                'msg' => '200'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'msg' => 'fail'
            ]);
        }
    }
}
