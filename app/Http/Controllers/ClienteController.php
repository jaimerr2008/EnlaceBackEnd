<?php

namespace App\Http\Controllers;
use App\Helpers\JwtAuth;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
         public function login(Request $request)
    {
        $jwtAuth = new JwtAuth();

        //recibir por post
        $json   = $request->input('json', null);
        $params = json_decode($json);

        $usu_login = (!is_null($json) && isset($params->usu_login)) ? $params->usu_login : null;
        $usu_clave  = (!is_null($json) && isset($params->usu_clave)) ? $params->usu_clave : null;
        $getToken  = (!is_null($json) && isset($params->gettoken)) ? $params->gettoken : null;
 
        //cifrar usu_clave
        $pwd = hash('sha256', $usu_clave);

        if (!is_null($usu_login) && !is_null($usu_clave) && ($getToken == null || $getToken == 'false')) {
            $singup = $jwtAuth->signup2($usu_login, $pwd);

        } elseif ($getToken != null) {

            $singup = $jwtAuth->signup2($usu_login, $pwd, $getToken);
        } else {
            $singup = array(
                'status'  => 'error',
                'message' => 'Envia tus datos por post',
            );

        }
        return response()->json($singup, 200);
    }
            public function index($estado,$i)
    {
        switch ( $estado  ) {
                 case 'true':
                        $Cliente =  Cliente::where('estado','=' ,'true')->get();

                     break;
                  case 'false':
                        $Cliente =  Cliente::where('estado','=' ,'false')->get();
                     # code...
                     break;
                 
                 default:
                      $Cliente = Cliente::all();
                     break;
             } 
      $Cliente->load('barrio');
        return response()->json(array(
           'Cliente'    => $Cliente,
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
              $params = json_decode($json);
              $Cliente= new Cliente;

         
           $Cliente->nombres = $params->nombres;
           $Cliente->telefono = $params->telefono;
           $Cliente->direccion = $params->direccion;
           $Cliente->barrio_id = $params->barrio_id;
           $Cliente->estado = $params->estado;
           $Cliente->correo = $params->correo;
           $Cliente->pwd   = hash('sha256', $params->pwd);;
           
   
            if ($Cliente->estado=="true") {
               $Cliente->estado="true";
             }else{
              $Cliente->estado="false";
             }
        if (!empty($params->nombres)  ) {
            //Guardamos el cambio en nuestro modelo
           $Cliente->save();
            $data = array(
                'Cliente'    => $Cliente,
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
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function show(Cliente $cliente)
    {
        $cliente->load('barrio');
       return response()->json(array(
                'cliente'    => $cliente,
                'status' => 'success',
            ), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function edit(Cliente $cliente)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Cliente $cliente)
    {
          $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
            
         
         if (!empty($params->nombres)  ) {
            //Guardamos el cambio en nuestro modelo
             
              cliente::where('id', $cliente->id)->update($params_Array);
         
            $data = array(
                'cliente'    => $params,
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
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cliente $cliente)
    {
        //
    }
}
