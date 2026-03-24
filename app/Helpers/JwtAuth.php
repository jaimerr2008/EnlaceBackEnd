<?php
namespace App\Helpers;

use App\Models\Grupo;
use App\Models\Usuario;
use App\Models\Cliente;
use Firebase\JWT\JWT;

class JwtAuth
{
    public $key;

    public function __construct()
    {
        $this->key = '@sta-es-mi-clave-2001212364'; //reemplazr
    }

    public function signup2($email, $password, $getToken=null)
    {

        $user = Cliente::where(
            array(
                'correo' => $email,
                'pwd'  => $password))->first();
  
        $grupo_id = '';
        $singup   = false;
 
       if (is_object($user)) {
            $singup = true;
           
 
        }

        if ($singup) {
            //Genera token y se devuelve/////////////////////////////
                                                                  
            $token = array(
                'id'               => $user->id,
                'nombres'         => $user->nombres,
                'telefono'         => $user->telefono,
                'direccion'         => $user->direccion,
                'referencia'   => $user->referencia,
                'barrio_id'          => $user->barrio_id,
                'ciudad_id'          => $user->ciudad_id,
                'estado'          => $user->estado,
                'perfiles_id'          => $user->perfiles_id,
                'usu_ultimo_cc'          => $user->usu_ultimo_cc,
                'barrio'          => $user->barrio,
                'iat'               => time(),
                'exp'               => time() + (7 * 20 * 60 * 60), //<-- esta operacion suma una semana al tiempo actual
            );
            $jwt    = JWT::encode($token, $this->key, 'HS256');
            $decode = JWT::decode($jwt, $this->key, array('HS256'));

            if (is_null($getToken)) {

                return array('status' => 'success', 'message' => 'ok','token'=>$jwt);

            } else {
                return $decode;
            }
        } else {
            return array('status' => 'error', 'message' => 'Login ha fallado !!'.$user);
        }
    }
    public function signup($email, $password, $getToken=null)
    {

        $user = Usuario::where(
            array(
                'usu_login' => $email,
                'usu_clave'  => $password))->first();
  
        $grupo_id = '';
        $singup   = false;
 
       if (is_object($user)) {
            $singup = true;
           
$user->perfiles->load('modulos');
$user->load('empresa','barrio');
$user->perfiles->modulos->load('grupos');
        }

        if ($singup) {
            //Genera token y se devuelve/////////////////////////////
            $token = array(
                'id'                => $user->id,
                'telefono'          => $user->telefono,
                'direccion'         => $user->direccion,
                'referencia'        => $user->referencia,
                'barrio_id'         => $user->barrio_id,
                'ciudad_id'         => $user->ciudad_id,
                'estado'            => $user->estado,
                'perfiles_id'       => $user->perfiles_id,
                'usu_ultimo_cc'     => $user->usu_ultimo_cc,
                'empresa_id'        => $user->empresa_id,
                'empresa'           => $user->empresa,
                'usu_nombre'        => $user->usu_nombre,
                'barrio'            => $user->barrio,
                'perfiles'          => $user->perfiles,
                'iat'               => time(),
                'exp'               => time() + (7 * 20 * 60 * 60), //<-- esta operacion suma una semana al tiempo actual
            );
            $jwt    = JWT::encode($token, $this->key, 'HS256');
            $decode = JWT::decode($jwt, $this->key, array('HS256'));

            if (is_null($getToken)) {

                return array('status' => 'success', 'message' => 'ok','token'=>$jwt);

            } else {
                return $decode;
            }
        } else {
            return array('status' => 'error', 'message' => 'Login ha fallado !!'.$user);
        }
    }
    public function checkToken($jwt, $getIdentity = false)
    {
        $auth = false;
        try {
            $decoded = JWT::decode($jwt, $this->key, array('HS256'));

        } catch (\UnexpectedValueException $e) {
            $auth = false;
        } catch (\DomainException $e) {
            $auth = false;
        }
        if (isset($decoded) && is_object($decoded) && isset($decoded->sub)) {
            $auth = true;
        } else {
            $auth = false;
        }
        if ($getIdentity) {
            return $decoded;
        }

        return $auth;
    }

}
