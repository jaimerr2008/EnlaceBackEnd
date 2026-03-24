<?php

namespace App\Http\Controllers;

 
use App\Models\Contrato;

use Illuminate\Http\Request;

class ContratoController extends Controller
{

    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function contratosXempresa($empresa_id)
    {
           $Contrato =  Contrato::where('empresa_id','=' ,$empresa_id)->get();
           $data = array(
                    'Contrato'      => $Contrato,                    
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
        

                $Contrato = Contrato::find($params->id);
                        if (empty($Contrato)) {
                         $Contrato  = new Contrato;
                        }
               //  $Contrato  = new Contrato;
             $Contrato->con_numero                      = $params->con_numero;
             $Contrato->con_feet                        = $params->con_feet;
             $Contrato->con_promo                       = $params->con_promo;
             $Contrato->con_fecha_inicio_promo          = $params->con_fecha_inicio_promo;
             $Contrato->con_fecha_fin_promo             = $params->con_fecha_fin_promo;
             $Contrato->empresa_id                      = $params->empresa_id;
                 
        
 
                $Contrato->save();
                 

                $data = array(
                    'Contrato'      => $Contrato,
                    
                    'status'  => 'success',
                    'code'    => 200, 
                    'message' => 'Contrato  registrardo Correctamente');

            

        
        return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Contrato  $Contrato
     * @return \Illuminate\Http\Response
     */
    public function show(Contrato $Contrato)
    {
         
       return response()->json(array(
                'Contrato'    => $Contrato,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Contrato  $Contrato
     * @return \Illuminate\Http\Response
     */
    public function edit(Contrato $Contrato)
    {
        //
    }

   
  
  
    public function update(Request $request, Contrato $Contrato)
    {
        }
  
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Contrato  $Contrato
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contrato $Contrato)
    {
        //
    }
}
