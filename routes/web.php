<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index',["name"=>"bhagyesh"]);
});

Route::get('/teas',function(){
   $teas=[
    ["name"=>"black tea","price"=>100,"id"=>101],
    ["name"=>"Masala Chai","price"=>300,"id"=>102],
    ["name"=>"Simple tea","price"=>100,"id"=>103]
    ];
    return view('teas.index',["teas"=>$teas]);
}); 
Route::get('/teas/{id}',function($id){
   $teas=[
    ["name"=>"black tea","price"=>100,"id"=>101],
    ["name"=>"Masala Chai","price"=>300,"id"=>102],
    ["name"=>"Simple tea","price"=>100,"id"=>103]
    ];
    return view('teas.teadetails',["tea"=>$teas[$id-101]]);
}); 