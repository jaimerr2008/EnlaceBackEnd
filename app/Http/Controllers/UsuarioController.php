<?php

namespace App\Http\Controllers;

use App\Helpers\JwtAuth;
use App\Models\EspecialidadUsuario;
use App\Models\Usuario;
use App\Models\Detalleorden;
use Illuminate\Http\Request;
use App\Models\baja_usuario;

class UsuarioController extends Controller
{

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
            $singup = $jwtAuth->signup($usu_login, $pwd);

        } elseif ($getToken != null) {

            $singup = $jwtAuth->signup($usu_login, $pwd, $getToken);
        } else {
            $singup = array(
                'status'  => 'error',
                'message' => 'Envia tus datos por post',
            );

        }
        return response()->json($singup, 200);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       return 89;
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
      
        $usu_nombre             = $params->usu_nombre;
        $usu_login              = $params->usu_login;
        $usu_clave              = $params->usu_clave;
        $usu_ultimo_cc          = date("Y-m-d");
        $usu_estado             = isset($params->usu_estado) ? $params->usu_estado : '1';
        $empresa_id             = $params->empresa_id;
        $perfiles_id            = $params->perfiles_id;

        $telefono=$params->telefono;
        $direccion=$params->direccion;
        $referencia=$params->referencia;
        $barrio_id=$params->barrio_id;
        $ciudad_id=$params->ciudad_id;
         //crear el usuario////////////////////////////////////////////////
          
                $user= new Usuario;
             
             $user->usu_nombre              = $usu_nombre;
             $user->usu_login               = $usu_login;
             $user->usu_clave               = $usu_clave;
             $user->usu_ultimo_cc           = $usu_ultimo_cc;
             $user->usu_estado              = $usu_estado;
             $user->empresa_id              = $empresa_id;
             $user->perfiles_id             = $perfiles_id;
           
             $user->telefono             = $telefono;
             $user->direccion             = $direccion;
             $user->referencia             = $referencia;
             $user->barrio_id             = $barrio_id;
             $user->ciudad_id             = $ciudad_id;
        

            $pwd            = hash('sha256', $usu_clave);
            $user->usu_clave = $pwd;
            //Comprobar usuario duplicado/////////////////////////
            $isset_user = Usuario::where('usu_login', $usu_login)->first();

            if (!isset($isset_user) && !count((array)$isset_user)) {
                $user->save();
                $jwtAuth = new JwtAuth();
                $singup = $jwtAuth->signup($usu_login, $pwd);     

                $data = array(
                    'id'      => $user->id,
                    'token'   => $singup,
                    'status'  => 'success',
                    'code'    => 200,
                    'message' => 'Usuario  registrardo Correctamente');

            } else {
                $data = array(
                    'status'  => 'error',
                    'code'    => 400,
                    'message' => 'Usuario ya se encuentra registrado(correo ya se encuentra en el sistema)',
                );
            }

        
        return response()->json($data, 200);  
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function show(Usuario $usuario)
    {
         $usuario->load('barrio');
       return response()->json(array(
                'cliente'    => $usuario,
                'status' => 'success',
            ), 200);
    }
    
    public function clienteXtelefono($telefono,$empresa_id)
    {
        $usuario=Usuario::where('telefono','=',$telefono)->first();
        $usuario->load('barrio');
        //sub json de empresa  relacionde cobertura cuenta
        
       return response()->json(array(
                'cliente'    => $usuario,
                'tienda'    => $tienda,
                'status' => 'success',
            ), 200);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function edit(Usuario $usuario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function actualizar_token( Request $request,Usuario $usuario)
    {
        $json   = $request->input('json', null);
            $params = json_decode($json);
            $token=$params->token;
           $usuario->usu_token=$token;
            $usuario->save();
             return response()->json(array(
                'ok'    => 'ok',
                'status' => 'success',
            ), 200);

    }
    public function actualizar_contrasena( Request $request,Usuario $usuario)
    {
        $json   = $request->input('json', null);
            $params = json_decode($json);
           $pwd            = hash('sha256', $params->usu_clave);
            $clave_actual=hash('sha256',$params->clave_actual);
           
            if($usuario->usu_clave==$clave_actual){
             $usuario->usu_clave = $pwd;
             $usuario->save();
             return response()->json(array(
                'ok'    => 'ok',
                'status' => 'success',
            ), 200);
            }else{
                return response()->json(array(
                'message'    => 'error,datos incorrectos',
                'status' => 'error',
            ), 200);

            }
            

    }
        public function dar_de_baja(Request $request)
    {
            $json   = $request->input('json', null);
            $params = json_decode($json);
             $params_Array = json_decode($json, true); 
        $baja_usuario=new baja_usuario;
             $baja_usuario->usuario_id          = $params->usuario_id;
             $baja_usuario->motivo_baja         = $params->motivo_baja;
             $baja_usuario->anotacion           = $params->anotacion;
        $baja_usuario->save();

     
          $usuario = Usuario::where('id','=',$params->usuario_id)->first(); 
            if($usuario){
             $usuario->usu_estado = '0';
             $usuario->save();
             return response()->json(array(
                'ok'    => 'ok',
                'status' => 'success',
            ), 200);
            }else{
                return response()->json(array(
                'message'    => 'error,datos incorrectos',
                'status' => 'error',
            ), 200);

            }
            

    }
    public function update(Request $request, Usuario $usuario)
    {
            $json   = $request->input('json', null);
            $params = json_decode($json);
            $params_Array = json_decode($json, true); //combierte el json en array
 
           unset($params_Array['id']);
            unset($params_Array['created_at']);
            if(isset($params_Array['usu_clave'])){
              $params_Array['usu_clave']=hash('sha256',$params_Array['usu_clave']);
             }
     
            //Guardamos el cambio en nuestro modelo
            //var_dump($unidades_medida->id);
            /*$jwtAuth = new JwtAuth();
              Usuario::where('id', $usuario->id)->update($params_Array);
            $usu_login=$params_Array['usu_login'];
            $pwd=$params_Array['usu_clave'];
              $singup = $jwtAuth->signup($usu_login, $pwd,true);*/
                

      
      return response()->json($singup, 200);
    }
    public function actualizar_usu_temporal_por_usuario_logeado($id_usuario_logeado,$id_usuario_temporal)
    {
          
 
    Detalleorden::where('cliente_id', $id_usuario_temporal)->update(['cliente_id' => $id_usuario_logeado]);

    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function destroy(Usuario $usuario)
    {
        //
    }
}
