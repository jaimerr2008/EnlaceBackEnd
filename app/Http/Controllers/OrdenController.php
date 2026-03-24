<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use App\Models\Detalleorden;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\Usuario;
use App\Models\Empresa;
use PDF;
use PhpMqtt\Client\Facades\MQTT;
class OrdenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

 public function finalizar_orden($orden_id){
 $Orden = Orden::find($orden_id);

$Orden->ord_finalizado = 'true';

$Orden->save();
 return response()->json(array(
               'message'    => 'Orden Finalizada',
               'status' => 'success',
            ), 200);

 }
    public function ordenes_entregadas($empresa_id){
        $fecha=date('Y-m-d');
        $sql="SELECT COUNT(`ordenes`.`id`) AS cantidad, SUM(`ordenes`.`ord_total`) total 
        FROM `ordenes` 
        WHERE `ordenes`.`ord_estado` = 'Entregada' 
        AND `ordenes`.`ord_fecha` 
        BETWEEN '".$fecha." 00:00:01' 
        AND '".$fecha." 23:59:59' 
        AND `ordenes`.`empresa_id` = $empresa_id 
        GROUP BY `ordenes`.`empresa_id`";
      $obj1=\DB::select($sql);

        $sql="SELECT COUNT(`ordenes`.`id`) AS cantidad, SUM(`ordenes`.`ord_total`) total 
        FROM `ordenes` 
        WHERE `ordenes`.`ord_estado` = 'Entregada' 
        AND EXTRACT(MONTH FROM ord_fecha) = EXTRACT(MONTH FROM '".$fecha."') 
        AND  EXTRACT(YEAR FROM ord_fecha) = EXTRACT(YEAR FROM '".$fecha."')  
        AND `ordenes`.`empresa_id` = $empresa_id 
        GROUP BY `ordenes`.`empresa_id`";
      $obj2=\DB::select($sql);

      $sql="SELECT COUNT(`ordenes`.`id`) AS cantidad, SUM(`ordenes`.`ord_total`) total 
        FROM `ordenes` 
        WHERE `ordenes`.`ord_estado` = 'Entregada' 
        AND EXTRACT(YEAR FROM ord_fecha) = EXTRACT(YEAR FROM '".$fecha."')  
        AND `ordenes`.`empresa_id` = $empresa_id 
        GROUP BY `ordenes`.`empresa_id`";
      $obj3=\DB::select($sql);

      $sql="SELECT COUNT(`ordenes`.`id`) AS cantidad, SUM(`ordenes`.`ord_total`) total 
        FROM `ordenes` 
        WHERE `ordenes`.`ord_estado` = 'Entregada' 
        AND EXTRACT(WEEK FROM ord_fecha) = EXTRACT(WEEK FROM '".$fecha."') 
        AND  EXTRACT(YEAR FROM ord_fecha) = EXTRACT(YEAR FROM '".$fecha."')  
        AND `ordenes`.`empresa_id` = $empresa_id 
        GROUP BY `ordenes`.`empresa_id`";
      $obj4=\DB::select($sql);

 
      $data = array(
                'diario'   => $obj1,
                'semanal'  => $obj4,
                'mensual'  => $obj2,
                'anual'    => $obj3,
                
                'status' => 'success',
                'code'   => 200,
            );
 return response()->json($data, 200);
    }



    public function generatePDF()
    {
        $data = ['title' => 'RoR'];
        $pdf = PDF::loadView('myPDF', $data);
  
        return $pdf->download('itsolutionstuff.pdf');
    }
public function ordenes_x_cliente_app($cliente_id)
    {
//`ordenes`.`ord_estado` sea diferente de  y 
    $where = array();
         $where[] = ['cliente_id','=',$cliente_id];

        $where[] = ['ord_finalizado','=','false'];
        
        
 $query = \DB::raw(
"CASE
    WHEN ord_estado = 'Entregada' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Entregada.gif'  
    WHEN ord_estado = 'En reparto' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/En_reparto.gif' 
    WHEN ord_estado = 'Pendiente' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Pendiente.gif' 
    WHEN ord_estado = 'Empacando' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Empacando.gif' 
    WHEN ord_estado = 'Aceptado' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Aceptado.gif' 
    ELSE 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/0.png' 
  END AS url_imagen");
          $Orden = Orden::select('id','ord_numero','ord_fecha','ord_total','ord_nota','ord_estado','ord_efectivo','ord_datafono','cliente_id','empresa_id', $query)->where($where)->orderByDesc('ord_fecha')->get(); 

         $Orden->load('clientes','detalle_ordenes2','empresa');
      
            return response()->json(array(
               'Orden'    => $Orden,
               'status' => 'success',
            ), 200);
          
    }
public function ordenes_x_cliente($cliente_id)
    {
//`ordenes`.`ord_estado` sea diferente de  y 
    $where = array();
         $where[] = ['cliente_id','=',$cliente_id];

        $where[] = ['ord_finalizado','=','false'];
         $where[] = ['ord_estado','<>','Cancelado'];
        $where[] = ['ord_estado','<>','Entregada'];
        
 $query = \DB::raw(
"CASE
    WHEN ord_estado = 'Entregada' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Entregada.gif'  
    WHEN ord_estado = 'En reparto' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/En_reparto.gif' 
    WHEN ord_estado = 'Pendiente' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Pendiente.gif' 
    WHEN ord_estado = 'Empacando' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Empacando.gif' 
    WHEN ord_estado = 'Aceptado' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Aceptado.gif' 
    ELSE 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/0.png' 
  END AS url_imagen");
          $Orden = Orden::select('id','ord_numero','ord_fecha','ord_total','ord_nota','ord_estado','ord_efectivo','ord_datafono','cliente_id','empresa_id', $query)->where($where)->get(); 

         $Orden->load('clientes','detalle_ordenes2','empresa');
      
            return response()->json(array(
               'Orden'    => $Orden,
               'status' => 'success',
            ), 200);
          
    }
    public function index($estado,$barrio_id,$fecha_ini,$fecha_fin,$empresa_id)
    {

    $where = array();
         $where[] = ['empresa_id','=',$empresa_id];
         $where[] = ['ord_estado','<>','Cancelado'];
         $where[] = ['ord_estado','<>','Entregada'];

        if (($estado!='0')&&($estado!='Estado...')) {
                
                $where[] = ['ord_estado','=',$estado];
         }
        
       if (($fecha_ini!='0')&&($fecha_fin!='0')) {
               
                $where[] = ['ord_fecha','>=',$fecha_ini];
                $where[] = ['ord_fecha','<=',$fecha_fin.' 23:59:59'];
         }
   if (($barrio_id!='0')&&($barrio_id!='undefined')&&($barrio_id!='Barrio...')) {
                                      
            if ($where ==''){
             $Orden = Orden::whereHas('clientes', function ($query) use ($barrio_id) {
                 $query->where('barrio_id', '=', $barrio_id);
             })->get();
               
            }else{

               $Orden = Orden::where($where)->whereHas('clientes', function ($query) use ($barrio_id) {
                     $query->where('barrio_id', '=', $barrio_id);
                })->get();
                
             }
         } 
        else{
            //$Orden = Orden::all();
          
             $Orden = Orden::where($where)->get(); 
        }
         // print_r($where) ;
 
         $Orden->load('clientes');
         $Orden->load('detalle_ordenes');
         $Orden->load('configuracion');
            return response()->json(array(
               'Orden'    => $Orden,
               'status' => 'success',
            ), 200);
          
    }
     public function index2($estado,$barrio_id,$fecha_ini,$fecha_fin,$empresa_id)
    {

    $where = array();
         $where[] = ['empresa_id','=',$empresa_id];
         
        if (($estado!='0')&&($estado!='Estado...')) {
                
                $where[] = ['ord_estado','=',$estado];
         }
        
       if (($fecha_ini!='0')&&($fecha_fin!='0')&&($fecha_fin!='undefined')&&($fecha_ini!='undefined')) {
               
                $where[] = ['ord_fecha','>=',$fecha_ini];
                $where[] = ['ord_fecha','<=',$fecha_fin.' 23:59:59'];
         }
   if (($barrio_id!='0')&&($barrio_id!='undefined')&&($barrio_id!='Barrio...')) {
                                      
            if ($where ==''){
             $Orden = Orden::whereHas('clientes', function ($query) use ($barrio_id) {
                 $query->where('barrio_id', '=', $barrio_id);
             })->get();
               
            }else{

               $Orden = Orden::where($where)->whereHas('clientes', function ($query) use ($barrio_id) {
                     $query->where('barrio_id', '=', $barrio_id);
                })->get();
                
             }
         } 
        else{
            //$Orden = Orden::all();
          
             $Orden = Orden::where($where)->get(); 

        }
         // print_r($where) ;
 
         $Orden->load('clientes');
         $Orden->load('detalle_ordenes');
            return response()->json(array(
               'Orden'    => $Orden,
               'status' => 'success',
            ), 200);
          
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $json   = $request->input('json');
              $params = json_decode($json);
              $Orden= new Orden;


   $Orden->ord_numero = $params->ord_numero;
   $Orden->ord_fecha  = $params->ord_fecha;
   $Orden->ord_total  = $params->ord_total;
   $Orden->ord_nota   = $params->ord_nota;
   $Orden->ord_estado = $params->ord_estado;
   $Orden->cliente_id = $params->cliente_id;
   $Orden->empresa_id = $params->empresa_id;

   $Orden->ord_efectivo = $params->ord_efectivo;
   if ( $params->ord_efectivo=='') {
        $Orden->ord_efectivo='false';
   }

   $Orden->ord_datafono = $params->ord_datafono;
   if ( $params->ord_datafono=='') {
       $Orden->ord_datafono ='false';
   }
   
    
     
         if (!empty($params->ord_numero)  ) {
            //Guardamos el cambio en nuestro modelo

           $Orden->save();
/*$orden2= Orden::where('id','=',$Orden->id)->get();
$orden2->load('detalle_ordenes','clientes');*/
      

 
   Detalleorden::where('cliente_id','=' ,$Orden->cliente_id)->where('det_ord_estado','=' ,'true')->where('orden_id','=' ,'0')->update(["orden_id"=>$Orden->id,"orden_numero"=>$Orden->ord_numero]);
   //$Orden->load('detalle_ordenes2','empresa');
          
         $Orden2 = Orden::where('id','=',$Orden->id)->first(); 
         $Orden2->load('clientes');
         $Orden2->load('detalle_ordenes');
         $Orden2->load('configuracion');

         $data = array(
                'orden' => $Orden2,
                'type'  => 'add',
                
            );    
MQTT::publish('/tuenlace/emp/'.$Orden->empresa_id.'/ordenes', json_encode($data));  
MQTT::publish('/tuenlace/emp/'.$Orden->empresa_id.'/notifications', json_encode($data));  
            $data = array(
                'Orden'    => $Orden,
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
     * @param  \App\Orden  $Orden
     * @return \Illuminate\Http\Response
     */
    public function show(Orden $Orden)
    { 

        $id=$Orden->id;
 $query = \DB::raw(
"CASE
    WHEN ord_estado = 'Entregada' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Entregada.gif'  
    WHEN ord_estado = 'En reparto' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/En_reparto.gif' 
    WHEN ord_estado = 'Pendiente' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Pendiente.gif' 
    WHEN ord_estado = 'Empacando' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Empacando.gif' 
    WHEN ord_estado = 'Aceptado' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Aceptado.gif' 
    ELSE 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/0.png' 
  END AS url_imagen");

          $Orden = Orden::select('id','ord_numero','ord_fecha','ord_total','ord_nota','ord_estado','ord_efectivo','ord_datafono','cliente_id','empresa_id', $query)->find($id); 
     $Orden->load('clientes','detalle_ordenes','empresa');
  
 

         //$Orden->load('unidades_medida');
        return response()->json(array(
                'Orden'    => $Orden,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Orden  $Orden
     * @return \Illuminate\Http\Response
     */
    public function edit(Orden $Orden)
    {
        //
    }
     public function orden_notificacion($empresa_id)
    {
$Orden = Orden::where('empresa_id','=',$empresa_id)->where('ord_estado','=',"Pendiente")->get(); 
$data =[];

foreach ($Orden  as $clave => $valor){
$data[] = array('type'    => 'add',
                'id'    => $valor->id,
                'icono'    => 'fa fa-envelope fa-fw',
                'text'    => 'Nueva orden',
                'url'    => 'ecommerce_ordenes',
                'date'    => $valor->ord_fecha,
);

}
$ordenarr=array('notificaciones'    => $data,'status' => 'success');
  

/*{
    "type": "add",
    "id": 2,
    "icono": "",
    "text": "hola",
    "url": "ecommerce_ordenes",
    "date": "2021-12-28 11:45:00"
}*/

        return response()->json($ordenarr , 200);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Orden  $Orden
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Orden $Orden)
    {
        $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
            
             
           
         if (!empty($params->ord_numero)) {
            //Guardamos el cambio en nuestro modelo
            //var_dump($Orden->id);
              Orden::where('id', $Orden->id)->update($params_Array);
              $usuario= Usuario::where('id','=',$params_Array['cliente_id'])->first();
            $numero_orden=$Orden->id;
            $titulo='Tu Enlace';
            $mensaje='';
            $nombre_tienda='';
            $empresa=Empresa::where('id', $Orden->empresa_id)->first();
            $nombre_tienda=$empresa->emp_nombre;
            $token_usuario=$usuario->usu_token;
            switch ($params_Array['ord_estado']) {
                case 'Entregada':
                    $mensaje='Su orden ha sido entregada,N° '.$params_Array['ord_numero'];
                    break;
                case 'Pendiente':
                    $mensaje='Su orden N° '.$params_Array['ord_numero'] . ', estamos esperando que la tienda acepte supedido ';
                    break;
                case 'Cancelado':
                   $mensaje='Su orden N° '.$params_Array['ord_numero'] . 'ha sido Cancelada ';
                    break;
                case 'En reparto':
                   $mensaje='Su orden  se encuentra en Reparto N° '.$params_Array['ord_numero'] . '';
                    break;
                case 'Empacando':
                   $mensaje='El establecimiento esta preparando su pedido con orden N° '.$params_Array['ord_numero'];
                    break;
                }
               // dd($mensaje);
              Helper::SendPus($token_usuario,$nombre_tienda,$mensaje, 'push', 'Push', 'ORDEN', $numero_orden);
               $query = \DB::raw(
 "CASE
    WHEN ord_estado = 'Entregada' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Entregada.gif'  
    WHEN ord_estado = 'En reparto' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/En_reparto.gif' 
    WHEN ord_estado = 'Pendiente' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Pendiente.gif' 
    WHEN ord_estado = 'Empacando' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Empacando.gif' 
    WHEN ord_estado = 'Aceptado' THEN 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/Aceptado.gif' 
    ELSE 'https://www.enlace.invsystemcloud.com/EnlaceBackEnd/imagenes/app/0.png' 
  END AS url_imagen");

          $OrdenX = Orden::select('id','ord_numero','ord_fecha','ord_total','ord_nota','ord_estado','ord_efectivo','ord_datafono','cliente_id','empresa_id', $query)->find($Orden->id);

        $data = array(
                'id' => $Orden->id,
                 "url_imagen"=> $OrdenX->url_imagen,
                 "ord_estado"=> "Empacando",
                 "type"=> "upd"
                
            );   
     

    MQTT::publish('/tuenlace/cli/'.$Orden->cliente_id.'/ordenes', json_encode($data)); 

         //  $usuario = Eps::where('id', $Orden->id)->update($params_Array);
            $data = array(
                'Orden'    => $params,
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


}
