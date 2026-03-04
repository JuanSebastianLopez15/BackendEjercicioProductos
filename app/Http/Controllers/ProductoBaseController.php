<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoBaseController extends BaseController
{
    public function index(){//cuando me pidan un get

        $productos = Producto::all();

        return response()->json(['message' => 'Listado de todos los productos', 'data'=> $productos],200);//productos es el nombre de la tabla
    }
    public function store(Request $request){ //cuando me pidan un post

        $productos = Producto::create([
            'nombre' => $request->input('nombre','producto sin nombre'), //en un campo nombre me mostrara el nombre que me devuelva, sino un mensaje por defecto "producto sin nombre"
            'precio' => $request->input('precio',0)
        ]);

        return response()->json(['message' => 'producto creado correctamente','data'=>$productos], 200);
    }
    public function show(String $id){//mostrar producto en especifico

        $producto = Producto:: find($id);
        if (!$producto){
            return response()-> json(['message' => "No se encontro el producto solicitado con id ($id)"]);
        }

        return response()->json(['message' => "producto encontrado con id ($id)", 'data'=>$producto]);//para concatenar es "", para algo normal es  ''
    }
    public function update(Request $request, String $id){

        $producto= Producto::find($id);
        if (!$producto){
            return responde()-> json(['message' => "No se encontro el producto solicitado con id ($id)"]);
        }

        $producto->update([
            'nombre' => $request -> input('nombre', $producto->nombre),
            'precio' => $request -> input('precio', $producto->precio),
        ]);


        return response()->json(['message' => "Producto con id ($id) actualizado correctamente", 'data' => $producto]);
    }
    public function destroy(String $id){

        $producto = Producto::find($id);
        if (!$producto){
            return response()-> json(['message' => "No se encontro el producto solicitado con id ($id)"]);
        }
        $producto->delete();
        return response()->json(['message' => "Producto con id ($id) eliminado"]);
    }

}

