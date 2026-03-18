<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $response= Http::get("https://dummyjson.com/products");
    $data = $response->json();
    $products = $data['products'];
    return view("home",compact("products"));
});
