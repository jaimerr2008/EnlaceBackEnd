<?php

namespace App\Http\Controllers;

 
use App\Models\Comision;

use Illuminate\Http\Request;

class ComisionController extends Controller
{

    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function ComisionesXempresa($empresa_id)
    {
           $Comision =  Comision::where('empresa_id','=' ,$empresa_id)->get();
           $data = array(
                    'Comision'      => $Comision,                    
                    'status'  => 'success',
                    'code'    => 200 );

            

        
        return response()->json($data, 200);  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
   
    public function store(Request $request)
    {
       $json = $request->input('json', null);

        $params                 = json_decode($json);
        

                $Comision = Comision::find($params->id);
                        if (empty($Comision)) {
                         $Comision  = new Comision;
                        }
               //  $Comision  = new Comision;

             $Comision->orden_id        = $params->orden_id;
             $Comision->com_valor       = $params->com_valor;
             $Comision->com_estado      = $params->com_estado;
             $Comision->com_pagado      = $params->com_pagado;
             $Comision->com_fecha_pago  = $params->com_fecha_pago;
             $Comision->contrato_id     = $params->contrato_id;
             $Comision->empresa_id      = $params->empresa_id;
                 
        
 
                $Comision->save();
                 

                $data = array(
                    'Comision'      => $Comision,
                    
                    'status'  => 'success',
                    'code'    => 200, 
                    'message' => 'Comision  registrardo Correctamente');

            

        
        return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Comision  $Comision
     * @return \Illuminate\Http\Response
     */
    public function show(Comision $Comision)
    {
         
       return response()->json(array(
                'cliente'    => $Comision,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Comision  $Comision
     * @return \Illuminate\Http\Response
     */
    public function edit(Comision $Comision)
    {
        //
    }

   
  
  
    public function update(Request $request, Comision $Comision)
    {
        }
  
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Comision  $Comision
     * @return \Illuminate\Http\Response
     */
    public function destroy(Comision $Comision)
    {
        //
    }
}
