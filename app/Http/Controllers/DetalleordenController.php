<?php

namespace App\Http\Controllers;

use App\Models\Detalleorden;
use Illuminate\Http\Request;

class DetalleordenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($cliente_id,$empresa)
    {
      $Detalleorden =  Detalleorden::where('cliente_id','=' ,$cliente_id)->where('det_ord_estado','=' ,'true')->where('orden_id','=' ,0)->where('empresa_id','=' ,$empresa)->get();
       $Detalleorden->load('producto','cliente');
 return response()->json(array(
           'Detalleorden'    => $Detalleorden,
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
      $params = json_decode($json);
      $dataEnivar = json_decode($json,true);
      
 
           $dataEnivar["created_at"]=date("Y-m-d H:i:s");
           $dataEnivar["updated_at"]=date("Y-m-d H:i:s");
       
            if ( $dataEnivar["det_ord_estado"]==1) {
                $dataEnivar["det_ord_estado"]='true';
            }else{
                $dataEnivar["det_ord_estado"]='false';
            }
     
 
       Detalleorden::insert($dataEnivar);
        $data = array(
                'message'    => "Datos Guardados",
                'status' => 'success',
                'code'   => 200,
            );
     return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Detalleorden  $detalleorden
     * @return \Illuminate\Http\Response
     */
    public function show(Detalleorden $detalleorden)
    {
            return response()->json(array(
                'detalleorden'    => $detalleorden,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Detalleorden  $detalleorden
     * @return \Illuminate\Http\Response
     */
    public function edit(Detalleorden $detalleorden)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Detalleorden  $detalleorden
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Detalleorden $detalleorden)
    {
     
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Detalleorden  $detalleorden
     * @return \Illuminate\Http\Response
     */
    public function destroy(Detalleorden $detalleorden)
    {
        $id=$detalleorden->id;
       $res = Detalleorden::destroy($id);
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
