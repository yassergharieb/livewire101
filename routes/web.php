<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/livewire', \App\Livewire\HelloWorld::class );
Route::get('/student', \App\Livewire\StudentForm::class );
