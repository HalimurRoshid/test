<?php

use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Category::factory()->create();
    return view('welcome');
});
