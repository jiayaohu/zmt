<?php

use Illuminate\Support\Facades\Route;
use Modules\Script\Http\Controllers\ZmtScriptController;

Route::prefix('script')->group(function(){
    
	Route::adminResource('zmt/script', ZmtScriptController::class);
	//next
});
