<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use File;
use App\Models\Productoe;
use App\Models\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Http; 
class EmpresaController extends Controller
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
            $Empresas =  Empresa::where('emp_estado','=' ,'true')->get();
         break;
      case 'false':
            $Empresas =  Empresa::where('emp_estado','=' ,'false')->get();
         # code...
         break;
     
     default:
          $Empresas = Empresa::all();
         break;
 }
  $Empresas->load('barrio');
        return response()->json(array(
           'Empresas'    => $Empresas,
           'status' => 'success',
        ), 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function tiendas_por_barrio($barrio_id){
        $sql="SELECT `empresas`.`barrio_id`, 
       `empresas`.`ciudad_id`,
       `empresas`.`created_at`,
       `empresas`.`emp_celular`,
       `empresas`.`emp_contacto`,
       `empresas`.`emp_direccion`,
       `empresas`.`emp_estado`,
       `empresas`.`emp_img_ruta`,
       `empresas`.`emp_nit`,
       `empresas`.`emp_nombre`,
       `empresas`.`emp_telefono`,
       `empresas`.`id`,
       `empresas`.`updated_at`
        FROM `empresas`, `coberturas` 
        WHERE `coberturas`.`cob_estado` = 'true' AND 
      `coberturas`.`barrio_id` = $barrio_id AND 
      `coberturas`.`empresa_id` = `empresas`.`id` AND 
      `empresas`.`emp_estado` = 'true'";

      // $obj=\DB::select($sql);
 $Empresas = Empresa::whereHas('cobertura', function ($query) use ($barrio_id) {
                 $query->where('barrio_id', '=', $barrio_id);
             })->get();
 $Empresas->load('barrio','lineas');
 

foreach ($Empresas as $clave=>$valor)
        {
           $reputacion=app('App\Http\Controllers\CalificacionController')->calculo_reputacion($valor->id)->original['reputacion']->reputacion;
           
           $valor->reputacion=$reputacion;
             
        }

       return response()->json(array(
               'tiendas'    => $Empresas,
               'status' => 'success',
                                     ), 200); 
    }
     public function calculo_reputacion($empresa_id)
    {
   
       $sql="SELECT 
ROUND(IFNULL(SUM(((((llego_todo+llego_rapido+buen_estado+cambio_completo)/4)*5)/cantregistros)),0),2) reputacion
FROM
  (SELECT 
    SUM(llego_todo) llego_todo,
     SUM(llego_rapido) llego_rapido,
    SUM(buen_estado) buen_estado,
    SUM(cambio_completo) cambio_completo,
    COUNT(*) cantregistros
  FROM
    calificacion 
  WHERE empresa_id = $empresa_id 
  GROUP BY empresa_id) AS tab ";
        $obj=collect(\DB::select($sql))->first();
             return response()->json(array(
                               'reputacion'    => $obj,
                                                  'status' => 'success',
                            ), 200); 
    }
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
              $imagen   = $request->file('file1', null);
            $params = json_decode($json);
        $Empresa= new Empresa;
        $Empresa->emp_nit=$params->emp_nit;
        $Empresa->emp_nombre=$params->emp_nombre;
        $Empresa->emp_telefono=$params->emp_telefono;
        $Empresa->emp_celular=$params->emp_celular;
        $Empresa->emp_direccion=$params->emp_direccion;
        $Empresa->emp_contacto  =$params->emp_contacto;
        $Empresa->ciudad_id  =$params->ciudad_id;
        $Empresa->emp_estado  =$params->emp_estado;
        $Empresa->barrio_id  =$params->barrio_id;
        
        if ($Empresa->emp_estado=="true") {
            $Empresa->emp_estado="true";
        }else{
            $Empresa->emp_estado="false";
        }

        if (!empty($params->emp_nombre)  ) {
            //Guardamos el cambio en nuestro modelo
           $Empresa->save();

            //subida de imagenes////////////////////////////////////////////////////////////////imagenes
           $urlCarpeta="imagenes/empresas";
         if ( !is_null($imagen)) {
            
            $extencion=$imagen->getClientOriginalExtension();
            $imageName1 = $Empresa->id. $extencion;
            
             $imagen->move($urlCarpeta, $imageName1);
            Empresa::where('id', $Empresa->id)->update(["emp_img_ruta"=>$urlCarpeta.'/'.$imageName1]);  
         }
            $data = array(
                'Empresa'    => $Empresa,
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
     * @param  \App\Empresa  $Empresa
     * @return \Illuminate\Http\Response
     */
    public function show(Empresa $Empresa)
    {
 //var
       
            
            return response()->json(array(
                'Empresa'    => $Empresa,
                'status' => 'success',
            ), 200);
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Empresa  $Empresa
     * @return \Illuminate\Http\Response
     */
    public function edit(Empresa $Empresa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Empresa  $Empresa
     * @return \Illuminate\Http\Response
     */
    public function actualizar(Request $request, Empresa $Empresa)
    {
            $json   = $request->input('json', null);
            $imagen1   = $request->file('file1', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
          $Empresa=json_decode($json);
 
            unset($params_Array['id']);
            unset($params_Array['created_at']);
            unset($params_Array['emp_img_ruta']);
            unset($params_Array['barrio']);
       if ($params_Array['emp_estado']=="true") {
            $params_Array['emp_estado']="true";
        }else{
           $params_Array['emp_estado']="false";
        }
                  

        if (!empty($params_Array['emp_nombre'])) {
            //Guardamos el cambio en nuestro modelo
 
          Empresa::where('id', $Empresa->id)->update($params_Array);
         //  $usuario = Eps::where('id', $Empresa->id)->update($params_Array);
            $urlCarpeta="imagenes/empresas";
         if ( !is_null($imagen1)) {
            File::delete(File::glob($urlCarpeta.'/'.$Empresa->id.'-1.*'));
            $extencion1=$imagen1->getClientOriginalExtension();
            $imageName1 = $Empresa->id.'-1.'. $extencion1;
            
             $imagen1->move($urlCarpeta, $imageName1);
             Empresa::where('id', $Empresa->id)->update(["emp_img_ruta"=>$urlCarpeta.'/'.$imageName1]);  
         }
            $data = array(






                'Empresa'    => $Empresa,
                'status' => 'success',
                'code'   => 200,
            );

        } else {
            $data = array(
                'message' => 'Error Datos obligatoriosx',
                'status'  => 'error',
                'code'    => 400,
            );

        }
        return response()->json($data, 200);  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Empresa  $Empresa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Empresa $Empresa)
    {
        //
    }
    
    public function productos($empresa_id)
    {
        $productos = Productoe::where('empresa_id', $empresa_id)->with('producto', 'sublineas')->get();
        return response()->json([
            'status' => 'success',
            'message' => 'OK',
            'data' => ProductResource::collection($productos),
        ], 200, [],JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
