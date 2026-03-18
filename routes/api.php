<?php

use App\Http\Controllers\PetController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Router;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::get('/',function(){
//     return response()->json([
//         'message'=>'hello api'
//     ]);
// });

// Route::get('/user   ',function(){
//     return response()->json([
//         'data'=>'user data',
//         'message'=>'success',
//         'text'=>'api postman',
//         'image'=>'https://i.pinimg.com/736x/c1/4a/d5/c14ad571918b74917a764a0a5686de07.jpg'
//     ]);
// });



Route::controller(PetController::class)->group(function () {
    Route::get('/pet', 'pet');
    Route::post('/insert', 'insert');
    Route::post('/update/{id}', 'update');
    Route::delete('/delete/{id}', 'delete');
});
