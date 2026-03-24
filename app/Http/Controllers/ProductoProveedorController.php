<?php

namespace App\Http\Controllers;

use App\Models\ProductoProveedor;
use Illuminate\Http\Request;

class ProductoProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($producto_id)
    {
        $ProductoProveedor = ProductoProveedor::where('producto_id','=' ,$producto_id)->get();
        $ProductoProveedor->load('proveedores');
   
        
       if (count($ProductoProveedor)>0) {

        for ($i=0; $i <= count($ProductoProveedor) -1 ; $i++) { 
         
 $ProductoProveedor[$i]->proveedores['produto_proveedor_id']=$ProductoProveedor[$i]->id; 
 $prove["proveedores"][] = $ProductoProveedor[$i]->proveedores;
          
        }
        $prove["status"]="success";
           return response()->json($prove, 200); 
        }else{
             return response()->json(array(
                     'message' => 'No se encontro datos',
                     'status' => 'error',
                    ), 200);
        }
              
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
              $params = json_decode('['.$json.']',true);
             
  
            //var_dump($params);
            for ($i=0; $i < count($params); $i++) { 
           $params[$i]["created_at"]=date("Y-m-d H:i:s");
           $params[$i]["updated_at"]=date("Y-m-d H:i:s");
            }
           
         if (!empty($params)) {
            ProductoProveedor::insert($params); 
          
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
     * @param  \App\ProductoProveedor  $productoProveedor
     * @return \Illuminate\Http\Response
     */
    public function show(ProductoProveedor $producto_proveedor)
    {
       
       return response()->json(array(
                'ProductoProveedor'    => $producto_proveedor,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProductoProveedor  $productoProveedor
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductoProveedor $producto_proveedor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProductoProveedor  $productoProveedor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProductoProveedor $producto_proveedor)
    {
            $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
             unset($params_Array['id']);
             unset($params_Array['created_at']);
            
                               
             if ($params_Array['pro_pro_estado']=="true") {
                  $params_Array['pro_pro_estado']="true";
             }else{
                 $params_Array['pro_pro_estado']="false";
             }
         if (!empty($params->producto_id)  ) {
            //Guardamos el cambio en nuestro modelo
              ProductoProveedor::where('id', $producto_proveedor->id)->update($params_Array);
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
     * @param  \App\ProductoProveedor  $productoProveedor
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductoProveedor $producto_proveedor)
    {
               
          $id=$producto_proveedor->id;
       $res = ProductoProveedor::destroy($id);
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
