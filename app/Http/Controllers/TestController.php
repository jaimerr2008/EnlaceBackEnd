<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\Helper;
use PhpMqtt\Client\Facades\MQTT;

class TestController extends Controller
{
	public function sendp()
	{
		return response()->json([
            'status' => 'success',
            'message' => 'OK',
            'data' => json_decode(Helper::SendPus('c4ZRQi4AQu22BG_2XNcOsU:APA91bEqsGKzX1zyMFqVM_FBSreCzuvyJ976fuikQqeUmoIIQQipJhiDabhfYGrXqb1xn5nyKtBsnJgTix61JFxKzr4zM3b7QrqfXbWqejrBdcUAULex8YHnSaDUuCYXKUJqe9dAA9H0', 'test', 'mccdccd', 'push', 'Push', 'ORDEN', '8')),
        ], 200, [],JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	}
	
	public function mqtt()
	{
	    $message = [
            "notificacion_id" => 90,
            "fecha_notificacion" => "2021-06-05 11:41:27",
            "notIcono" => "fas fa-box",
            "notAnotacion" => "Hay una ruta para tu oferta de carga ",
            "notRuta" => "mis-conversaciones",
            "notCodigo" => "6",
            "notDato" => "ABC123",
            "type" => "add"
        ];
        return response()->json([
            'status' => 'success',
            'message' => 'OK',
            'data' => MQTT::publish('/tuenlace/140/notification', json_encode($message)),
        ], 200, [],JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	}
}