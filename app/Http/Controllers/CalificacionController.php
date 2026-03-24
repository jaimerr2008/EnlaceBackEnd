<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Orden;
use Illuminate\Http\Request;

class CalificacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
  public function index()
    {

    }
    public function calificacionesXempresa($empresa_id)
    {
            $sql="SELECT `calificacion`.`id`, `calificacion`.`empresa_id`, `calificacion`.`llego_todo`, `calificacion`.`llego_rapido`, `calificacion`.`buen_estado`, 
`calificacion`.`cambio_completo`, `calificacion`.`comentario`, `calificacion`.`estado`, `calificacion`.`orden_id`, `calificacion`.`created_at`, 
`calificacion`.`updated_at`, 
ROUND((((`calificacion`.`llego_todo` + `calificacion`.`llego_rapido` + `calificacion`.`buen_estado` + `calificacion`.`cambio_completo`)/4)*5), 2) AS reputacion, 
`ordenes`.`ord_numero` 
FROM `calificacion`, `ordenes` WHERE `calificacion`.`estado` = 'true' AND `calificacion`.`empresa_id` = $empresa_id AND 
`ordenes`.`id` = `calificacion`.`orden_id`";
        $obj=collect(\DB::select($sql));
             return response()->json(array(
                               'calificacion'    => $obj,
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
   
 
   $calificaciones=json_decode($json);
 
        
           
           $calificacion= new Calificacion;
           
           $calificacion->llego_todo = $calificaciones->llego_todo;
           $calificacion->empresa_id = $calificaciones->empresa_id;
           $calificacion->llego_rapido = $calificaciones->llego_rapido;
           $calificacion->buen_estado = $calificaciones->buen_estado;
           $calificacion->cambio_completo = $calificaciones->cambio_completo;
           $calificacion->comentario = $calificaciones->comentario;
           $calificacion->estado = $calificaciones->estado;
           $calificacion->orden_id = $calificaciones->orden_id;
            
 
        if ($calificacion->estado=="true") {
            $calificacion->estado="true";
        }else{
            $calificacion->estado="false";
        }
        if (!empty($calificaciones->orden_id)  ) {
            //Guardamos el cambio en nuestro modelo
           $calificacion->save();
      
  $Orden = Orden::find($calificaciones->orden_id);

$Orden->ord_finalizado = 'true';

$Orden->save();


              $data = array(
                'calificacion'    => $calificacion,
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
     * @param  \App\Calificacion  $Calificacion
     * @return \Illuminate\Http\Response
     */
    public function show(Calificacion $Calificacion)
    {
   
        return response()->json(array(
           'Calificacion'    => $Calificacion,
           'status' => 'success',
        ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Calificacion  $Calificacion
     * @return \Illuminate\Http\Response
     */
    public function edit(Calificacion $Calificacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Calificacion  $Calificacion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Calificacion $Calificacion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Calificacion  $Calificacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Calificacion $Calificacion)
    {
        //
    }
}
