<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index()
    {
        $posts = Posts::all();
        $info = ['state' => 'Ok', 'data' => $posts];
        return response()->json($info, 200);
    }
    public function show(string $id)
    {
        $post = Posts::find($id);
        if ($post != null) {
            $info = ['state' => 'Ok', 'data' => $post];
            return response()->json($info, 200);
        } else {
            $info = ['state' => 'No Ok'];
            return response()->json($info, 404);
        }
    }
    public function edit(Request $request, string $id)
    {
        $post = Posts::find($id);
        if ($post != null) {
            $info = ['state' => 'No Ok'];
            return response()->json($info, 404);
        }
        $validator = Validator::make(
            $request->all(),
            [
                'titulo' => 'required|string|max:255',
                'contenido' => 'required|string',
                'autor' => 'required|string@max:100'
            ]
        );
        if ($validator->fails()) {
            return response()->json([
                'state' => 'No Ok',
                'errors' => $validator->errors()
            ], 400);
        }
        $post->contenido = $request->contenido;
        $post->save();
        $info = ['state' => 'Ok', 'data' => $post];
        return response()->json($info, 200);
    }

    public function destroy(string $id)
    {
        $post = Posts::find($id);
        if ($post != null) {
            $post->delete();
            $info = ['state' => 'Ok', 'data' => $post];
            return response()->json($info, 200);
        } else {
            $info = ['state' => 'No Ok', 'data' => $post];
            return response()->json($info, 404);
        }
    }
}
