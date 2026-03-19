<?php

use Illuminate\Support\Facades\Route;
use Modules\Character\Http\Controllers\ZmtCharacterController;

Route::prefix('character')->group(function(){
	Route::get('zmt/character/list-as-text', [ZmtCharacterController::class, 'listAsText'])
		->withoutMiddleware(\Catch\Middleware\AuthMiddleware::class);
	Route::post('zmt/character/{id}/generate-image', [ZmtCharacterController::class, 'generateImage']);
	Route::adminResource('zmt/character', ZmtCharacterController::class);
	//next
});
