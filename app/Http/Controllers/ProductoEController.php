<?php

namespace App\Http\Controllers;

use App\Models\Productoe;
use Illuminate\Http\Request;
use File;
class ProductoEController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   
  public function index( )
    {
        
       
    }
 
 
  public function productos_importardos($empresa_id)
    {

        $emp_id=6; //empresa de enlace (de nosotros)
        $sql="SELECT
              `productos`.`id`,
              `productos`.`pro_sku`,
              `productos`.`pro_codigo_barras`,
              `productos`.`pro_referencia`,
              `productos`.`pro_nombre`,
              `productos`.`pro_estado`,
              `productos`.`pro_ruta_imagen1`,
              `productos`.`pro_ruta_imagen2`,
              `productos`.`pro_ruta_imagen3`,
              `productos`.`empresa_id`,
              `productos`.`pro_descripcion`,
              `productos`.`pro_costo`,
              `productos`.`sub_linea_id`,
              `productos`.`created_at`,
              `productos`.`updated_at`,
              `producto_e`.`producto_id`,
              `producto_e`.`valor`,`producto_e`.`id` idPE ,
              IFNULL(`producto_e`.`estado`, 'false') estado,
              IFNULL(`producto_e`.sub_linea_id,0) sub_linea_idPE,
             IFNULL( (SELECT CONCAT(`lineas`.`nom_lin`, ' - ', `sublineas`.`nom_sub_lin`) FROM `sublineas`, `lineas` WHERE 
               `lineas`.`empresa_id` = $empresa_id AND `sublineas`.`empresa_id` = $empresa_id AND `sublineas`.`linea_id` = `lineas`.`id` AND 
               `producto_e`.`producto_id` = `productos`.`id`  AND `producto_e`.`sub_linea_id` = `sublineas`.`id`),0) linea_sublinea
            FROM `productos` 
                   LEFT JOIN `producto_e`
                 ON (producto_e.`empresa_id` = $empresa_id AND producto_e.`producto_id` = `productos`.`id`)
                 WHERE `productos`.`empresa_id` = '6'";
       $obj=\DB::select($sql);
             return response()->json(array(
                               'productos'    => $obj,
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
   //$imagen1   = $request->file('file1', null);
 
   $productos=json_decode($json);
 
            $Productoe = Productoe::find($productos->id);
            if (empty($Productoe)) {
                $Productoe= new Productoe; 
             }
             
             
           $Productoe->producto_id = $productos->producto_id;
           $Productoe->empresa_id = $productos->empresa_id;
           $Productoe->valor = $productos->valor;
           $Productoe->sub_linea_id = $productos->sub_linea_id;
           $Productoe->estado = $productos->estado;
            
 
        if ($Productoe->estado=="true") {
            $Productoe->estado="true";
        }else{
            $Productoe->estado="false";
        }
        if (!empty($productos->producto_id)  ) {
            //Guardamos el cambio en nuestro modelo
           $Productoe->save();
      
  


              $data = array(
                'Productoe'    => $Productoe,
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
    public function show(Productoe $productoe)
    {
      //  $producto->load('listas_precio','proveedores');
    return response()->json(array(
                'productoe'    => $productoe,
                'status' => 'success',
            ), 200);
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
