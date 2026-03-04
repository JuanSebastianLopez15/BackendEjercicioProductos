<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class ProductoController extends BaseController
{
    public function index(){//cuando me pidan un get
        return response()->json(['message' => 'Listado de todos los productos'],200);
    }
    public function store(Request $request){ //cuando me pidan un post
        return response()->json(['message' => 'producto creado'], 200);
    }
    public function show(String $id){
        return response()->json(['message' => "Mostrando el producto con id ($id)"]);//para concatenar es "", para algo normal es  ''
    }
    public function update(Request $request, String $id){
        return response()->json(['message' => "Producto con id ($id) actualizado"]);
    }
    public function destroy(String $id){
        return response()->json(['message' => "Producto con id ($id) eliminado"]);
    }

}

