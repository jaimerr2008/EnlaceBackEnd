<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use File;
class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function productos_n($empresa_id)
    {
   
       $sql="SELECT `producto_e`.`producto_id` AS id, 
       `productos`.`pro_sku` AS pro_sku,
       `productos`.`pro_codigo_barras` AS pro_codigo_barras, 
       `productos`.`pro_referencia` AS pro_referencia,
       `productos`.`pro_nombre` AS pro_nombre,
       `productos`.`pro_estado` AS pro_estado,
       `productos`.`pro_ruta_imagen1` AS pro_ruta_imagen1,
       `productos`.`pro_ruta_imagen2` AS pro_ruta_imagen2, 
       `productos`.`pro_ruta_imagen3` AS pro_ruta_imagen3, 
       `producto_e`.`empresa_id` AS empresa_id,
       `productos`.`pro_descripcion` AS pro_descripcion, 
       `producto_e`.`valor` AS pro_costo, 
       `producto_e`.`sub_linea_id` AS sub_linea_id,
       CONCAT(`productos`.`pro_nombre`, ' | ', `productos`.`pro_descripcion`) AS filter
FROM `productos`, `producto_e` 
WHERE `productos`.`empresa_id` = '6' AND `producto_e`.`empresa_id` = $empresa_id AND 
      `producto_e`.`estado` = 'true' AND `producto_e`.`producto_id` = `productos`.`id` ";

        $obj=\DB::select($sql);
             return response()->json(array(
                               'productos'    => $obj,
                                                  'status' => 'success',
                            ), 200); 
    }
      public function linea_sublinea_filtro($linea,$sublinea,$empresa_id)
            {
$sql="SELECT `producto_e`.`producto_id` AS id, 
       `productos`.`pro_sku` AS pro_sku,
       `productos`.`pro_codigo_barras` AS pro_codigo_barras, 
       `productos`.`pro_referencia` AS pro_referencia,
       `productos`.`pro_nombre` AS pro_nombre,
       `productos`.`pro_estado` AS pro_estado,
       `productos`.`pro_ruta_imagen1` AS pro_ruta_imagen1,
       `productos`.`pro_ruta_imagen2` AS pro_ruta_imagen2, 
       `productos`.`pro_ruta_imagen3` AS pro_ruta_imagen3, 
       `producto_e`.`empresa_id` AS empresa_id,
       `productos`.`pro_descripcion` AS pro_descripcion, 
       `producto_e`.`valor` AS pro_costo, 
       `producto_e`.`sub_linea_id` AS sub_linea_id
FROM `productos`, `producto_e` 
WHERE `productos`.`empresa_id` = '6' AND `producto_e`.`empresa_id` = $empresa_id AND 
      `producto_e`.`estado` = 'true' AND `producto_e`.`producto_id` = `productos`.`id`
      AND `producto_e`.`sub_linea_id` =  $sublinea";
         // $Producto =  Producto::where('sub_linea_id','=' ,$sublinea)->where('empresa_id','=' ,$empresa_id)->get();

//              $Producto->load('listas_precio');

       $obj=\DB::select($sql);
                return response()->json(array(
                   'Producto'    => $obj,
                   'status' => 'success',
                ), 200);
               
            }
  public function index($estado,$empresa_id)
    {
        switch ( $estado  ) {
                 case 'true':
                        $Producto =  Producto::where('pro_estado','=' ,'true')->where('empresa_id','=' ,$empresa_id)->get();

                     break;
                  case 'false':
                        $Producto =  Producto::where('pro_estado','=' ,'false')->where('empresa_id','=' ,$empresa_id)->get();
                     # code...
                     break;
                 
                 default:
                      $Producto = Producto::where('empresa_id','=' ,$empresa_id)->get();
                     break;
             } 
      $Producto->load('listas_precio');
        return response()->json(array(
           'Producto'    => $Producto,
           'status' => 'success',
        ), 200);
       
    }
     public function productos_filter($estado,$empresa_id)
    {
        switch ( $estado  ) {
                 case 'true':
                        $Producto =  Producto::select('*',\DB::raw("CONCAT(`productos`.`pro_nombre`, ' | ', `productos`.`pro_descripcion`) AS FILTER"))->where('pro_estado','=' ,'true')->where('empresa_id','=' ,$empresa_id)->get();

                     break;
                  case 'false':
                        $Producto =  Producto::select('*',\DB::raw("CONCAT(`productos`.`pro_nombre`, ' | ', `productos`.`pro_descripcion`) AS FILTER"))->where('pro_estado','=' ,'false')->where('empresa_id','=' ,$empresa_id)->get();
                     # code...
                     break;
                 
                 default:
                      $Producto = Producto::select('*',\DB::raw("CONCAT(`productos`.`pro_nombre`, ' | ', `productos`.`pro_descripcion`) AS FILTER"))->where('empresa_id','=' ,$empresa_id)->get();
                     break;
             } 
      $Producto->load('sublineas');
        return response()->json(array(
           'Producto'    => $Producto,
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
   $imagen1   = $request->file('file1', null);
   $imagen2   =$request->file('file2', null);
   $imagen3   =$request->file('file3', null);
   $productos=json_decode($json);
 



              $Producto= new Producto;
           
           $Producto->pro_sku = $productos->pro_sku;
           $Producto->pro_codigo_barras = $productos->pro_codigo_barras;
           $Producto->pro_costo = $productos->pro_costo;
           $Producto->pro_referencia = $productos->pro_referencia;
           $Producto->pro_nombre = $productos->pro_nombre;
           $Producto->pro_estado = $productos->pro_estado;
           $Producto->pro_ruta_imagen1 = '';
           $Producto->pro_ruta_imagen2 = '';
           $Producto->pro_ruta_imagen3 = '';
           $Producto->pro_descripcion = $productos->pro_descripcion;
           $Producto->sub_linea_id = $productos->sub_linea_id;
           $Producto->empresa_id = $productos->empresa_id;
 
        if ($Producto->pro_estado=="true") {
            $Producto->pro_estado="true";
        }else{
            $Producto->pro_estado="false";
        }
        if (!empty($productos->pro_sku)  ) {
            //Guardamos el cambio en nuestro modelo
           $Producto->save();
     //subida de imagenes////////////////////////////////////////////////////////////////imagenes
           $urlCarpeta="imagenes";
         if ( !is_null($imagen1)) {
            //File::delete(File::glob('imagenes/49-1.*'));
            $extencion1=$imagen1->getClientOriginalExtension();
            $imageName1 = $Producto->id.'-1.'. $extencion1;
            
             $imagen1->move($urlCarpeta, $imageName1);
            Producto::where('id', $Producto->id)->update(["pro_ruta_imagen1"=>$urlCarpeta.'/'.$imageName1]);  
         }else{
          Producto::where('id', $Producto->id)->update(["pro_ruta_imagen1"=>$urlCarpeta.'/defecto.png']);
         }

        if ( !is_null($imagen2)) {
            $extencion2=$imagen2->getClientOriginalExtension();
            $imageName2 = $Producto->id.'-2.'. $extencion2;
            $imagen2->move($urlCarpeta, $imageName2);
            Producto::where('id', $Producto->id)->update(["pro_ruta_imagen2"=>$urlCarpeta.'/'.$imageName2]);
         }else{
          Producto::where('id', $Producto->id)->update(["pro_ruta_imagen2"=>$urlCarpeta.'/defecto.png']);
         }

        if (!is_null($imagen3)) {
            $extencion3=$imagen3->getClientOriginalExtension();
            $imageName3 = $Producto->id.'-3.'. $extencion3;
            $imagen3->move($urlCarpeta, $imageName3);
            Producto::where('id', $Producto->id)->update(["pro_ruta_imagen3"=>$urlCarpeta.'/'.$imageName3]);
        }else{
          Producto::where('id', $Producto->id)->update(["pro_ruta_imagen3"=>$urlCarpeta.'/defecto.png']);
         }


              $data = array(
                'Producto'    => $Producto,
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
     * @param  \App\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function show(Producto $producto)
    {
        $producto->load('listas_precio','proveedores');
    return response()->json(array(
                'producto'    => $producto,
                'status' => 'success',
            ), 200);
    }

 

     
    public function actualizar(Request $request, producto $producto)
    {
     
   $json   = $request->input('json', null);
 
   $imagen1   = $request->file('file1', null);
   $imagen2   =$request->file('file2', null);
   $imagen3   =$request->file('file3', null);
   $productos=json_decode($json);
  
    
   // $json   = $request->input('json', null);
            $params = json_decode($json);
            $imagen1   = $request->file('file1', null);
            $imagen2   =$request->file('file2', null);
            $imagen3   =$request->file('file3', null);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
         
          
            unset($params_Array['pro_ruta_imagen1']);
            unset($params_Array['pro_ruta_imagen2']);
            unset($params_Array['pro_ruta_imagen3']);
           
             if ($params_Array['pro_estado']=="true") {
                  $params_Array['pro_estado']="true";
             }else{
                 $params_Array['pro_estado']="false";
             }
         if (!empty($params->pro_sku)) {
            //Guardamos el cambio en nuestro modelo
            
              Producto::where('id', $productos->id)->update($params_Array);
                //subida de imagenes////////////////////////////////////////////////////////////////imagenes
           $urlCarpeta="imagenes";
         if ( !is_null($imagen1)) {
            File::delete(File::glob('imagenes/'.$productos->id.'-1.*'));
            $extencion1=$imagen1->getClientOriginalExtension();
            $imageName1 = $productos->id.'-1.'. $extencion1;
            
             $imagen1->move($urlCarpeta, $imageName1);
             Producto::where('id', $productos->id)->update(["pro_ruta_imagen1"=>$urlCarpeta.'/'.$imageName1]);  
         }
        if ( !is_null($imagen2)) {
              File::delete(File::glob('imagenes/'.$productos->id.'-2.*'));
            $extencion2=$imagen2->getClientOriginalExtension();
            $imageName2 = $productos->id.'-2.'. $extencion2;
            
             $imagen2->move($urlCarpeta, $imageName2);
            Producto::where('id', $productos->id)->update(["pro_ruta_imagen2"=>$urlCarpeta.'/'.$imageName2]);
         }

        if (!is_null($imagen3)) {
          File::delete(File::glob('imagenes/'.$productos->id.'-3.*'));
            $extencion3=$imagen3->getClientOriginalExtension();
            $imageName3 = $productos->id.'-3.'. $extencion3;
            
           $imagen3->move($urlCarpeta, $imageName3);
           Producto::where('id', $productos->id)->update(["pro_ruta_imagen3"=>$urlCarpeta.'/'.$imageName3]);
        }
   
   
   
   if (!empty($file1)) {
     $extension = $file1->getClientOriginalExtension();  
        $file1->move('imagenes', $productos->id.'-1.'.$extension);
    }
      if (!empty($file2)) {
     $extension = $file2->getClientOriginalExtension();  
        $file2->move('imagenes', $productos->id.'-2.'.$extension);
    }
      if (!empty($file3)) {
     $extension = $file3->getClientOriginalExtension();  
        $file3->move('imagenes', $productos->id.'-3.'.$extension);
    }
         //  $usuario = Eps::where('id', $producto->id)->update($params_Array);
            $data = array(
                'producto'    => $params,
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
     * @param  \App\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function destroy(Producto $producto)
    {

    }
}
