<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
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
                        $proveedor =  Proveedor::where('pro_estado','=' ,'true')->get();

                     break;
                  case 'false':
                        $proveedor =  Proveedor::where('pro_estado','=' ,'false')->get();
                     # code...
                     break;
                 
                 default:
                      $proveedor = Proveedor::all();
                     break;
             } 
      
        return response()->json(array(
           'proveedor'    => $proveedor,
           'status' => 'success',
        ), 200);
        
    }
    
    
 

 
    public function store(Request $request)
    {
         $json   = $request->input('json', null);
              $params = json_decode($json);
              $proveedor= new proveedor;

         $proveedor->pro_nit=$params->pro_nit;
         $proveedor->pro_nombre=$params->pro_nombre;
         $proveedor->pro_estado=$params->pro_estado;
         $proveedor->pro_direccion=$params->pro_direccion;
         $proveedor->pro_telefono=$params->pro_telefono;
         $proveedor->pro_celular=$params->pro_celular;
         $proveedor->pro_contacto=$params->pro_contacto;
         $proveedor->empresa_id=$params->empresa_id;
         
        if ($proveedor
            ->pro_estado=="true") {
            $proveedor
            ->pro_estado="true";
        }else{
            $proveedor
            ->pro_estado="false";
        }
        if (!empty($params->pro_nit)  ) {
            //Guardamos el cambio en nuestro modelo
           $proveedor->save();
            $data = array(
                'proveedor'    => $proveedor,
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
     * @param  \App\proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function show(proveedor $proveedor)
    {
            return response()->json(array(
                'Proveedor'    => $proveedor,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function edit(proveedor $proveedor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, proveedor $proveedor)
    {
             $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
            
             if ($params_Array['pro_estado']=="true") {
                  $params_Array['pro_estado']="true";
             }else{
                 $params_Array['pro_estado']="false";
             }
         if (!empty($params->pro_nit)  ) {
            //Guardamos el cambio en nuestro modelo
            //var_dump($proveedor->id);
              proveedor::where('id', $proveedor->id)->update($params_Array);
         //  $usuario = Eps::where('id', $proveedor->id)->update($params_Array);
            $data = array(
                'proveedor'    => $params,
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
     * @param  \App\proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function destroy(proveedor $proveedor)
    {
        //
    }
}
