<?php

use App\Http\Controllers\DataController;
use App\Http\Controllers\DataTamu;


Route::get('/form',[DataController::class,'form']);
Route::post('/Proses',[DataController::class,'Proses']);

Route::get('/Datatamu',[DataTamu::class,'Datatamu']);
Route::get('/tambahtamu',[DataTamu::class,'tambahtamu']);
Route::post('/ProsesTambah',[Datatamu::class,'ProsesTambah']);

