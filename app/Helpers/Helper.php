<?php

namespace App\Helpers;


class Helper
{
    static function SendPus($registrationIds, $title, $body, $sound, $channel_id, $tipo, $msj) {
    	$notification = [
    		'title' => $title,
    		'vibrate' => true,
    		'body' => $body,
    		'sound' => $sound,
    		'android_channel_id' => $channel_id,
    		'data' => [
    			'tipo' => $tipo,
    			'msj' => $msj
    		]
    	];
    	$android = [
    		'notification' => [
    			'sound' => $sound,
    		]
    	];
    	/*$fields = [
    		'registration_ids' => $registrationIds,
    		'notification' => $notification,
    		'android' => $android
    	];*/
    	$fields = [
    		'to' => $registrationIds,
    		'data' => $notification,
    		'android' => $android,
    	];
    	$headers = [
    		'Authorization: key=' . env('GFB_TOKEN'),
    		'Content-Type: application/json'
    	];
    	$ch = curl_init();
    	curl_setopt($ch, CURLOPT_URL, env('GFB_URL'));
    	curl_setopt($ch, CURLOPT_POST, true);
    	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    	$result = curl_exec($ch);
    	curl_close($ch);
    	return $result;
    }
}