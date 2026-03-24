<?php

namespace App\Http\Controllers;

use App\Models\departamento;
use App\Models\ciudad;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
        public function departamentos($i, $ciudadId)
    {
     
     $ciudad = ciudad::where('id','=',$ciudadId)->get();
   
 if (count($ciudad)>0) {
     $departamento = departamento::where('id','=',$ciudad[0]->departamento_id)->get();
 }else{
     $departamento=0;
 }
     
              
      
        return response()->json(array(
           'departamento'    =>$departamento,
           'status' => 'success',
        ), 200);
       
    }
    public function index()
    {
         $departamento = departamento::all();
              
      $departamento->load('ciudad');
        return response()->json(array(
           'departamento'    => $departamento,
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\departamento  $departamento
     * @return \Illuminate\Http\Response
     */
    public function show(departamento $departamento)
    {
         $departamento->load('ciudad');
        return response()->json(array(
           'departamento'    => $departamento,
           'status' => 'success',
        ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\departamento  $departamento
     * @return \Illuminate\Http\Response
     */
    public function edit(departamento $departamento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\departamento  $departamento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, departamento $departamento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\departamento  $departamento
     * @return \Illuminate\Http\Response
     */
    public function destroy(departamento $departamento)
    {
        //
    }
}
