<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
                public function index() {
                $authors = Author::all();
                
                if ($authors->isEmpty()) {
                  return response()->json([
                    "success" => true,
                    "message" => "Resource data not found!"
                  ], 200);
                }
                
                return response()->json([
                    "success"=>true,
                    "message"=>"Get all resources",
                    "data"=>$authors
                ], 200);
              }

    public function store(Request $request) {
    //1. validator
    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max: 100',
      'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
      'bio' => 'required|string'
    ]);

    if($validator->fails()) {
      return response()->json([
        'success'=>false,
        'message'=>$validator->errors()
      ],422);
    }

    $image = $request->file('photo');
    $image->store('authors', 'public');

    $author = Author::create([
      'name'=>$request->name,
      'bio'=>$request->bio,
    ]);

    return response()->json([
      'success'=>true,
      'message'=>'Resource added succesfully!',
      'data'=>$author
    ], 201);
}


  public function show(string $id){
    $author = Author::find($id);

    if(!$author) {
      return response()->json([
        'success'=>false,
        'message'=>'Resource not found!'
      ], 404);
    }

    return response()->json([
      'success'=>true,
      'message'=>'Get detail resouce',
      'data'=>$author
    ], 200);
}

 public function update(string $id, Request $request) {
        $author = Author::find($id);

    if(!$author) {
      return response()->json([
        'success'=>false,
        'message'=>'Resource not found!'
      ], 404);
    }

    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max: 100',
      'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
      'bio' => 'required|string'
    ]);

      if($validator->fails()) {
      return response()->json([
        'success'=>false,
        'message'=>$validator->errors()
      ],422);
    }

      $data = [
      'title'=>$request->title,
      'description'=>$request->description,
      'price'=>$request->price,
      'stock'=>$request->stock,
      'genre_id'=>$request->genre_id,
      'author_id'=>$request->author_id,
    ];

    if($request->hasFile('cover_photo')) {
    $image = $request->file('cover_photo');
    $image->store('books', 'public');

    if($author->photo) {
      Storage::disk('public')->delete('authors/'  .  $author->photo);

      $data['cover_photo'] = $image->hashName();
    }

        return response()->json([
      'success'=>true,
      'message'=>'Resource updated succesfully!',
      'data'=>$author
    ], 201);
  }

    $author->update($data);

  }

public function destroy(string $id){
    $author = Author::find($id);

    
    if(!$author) {
      return response()->json([
        'success'=>false,
        'message'=>'Resource not found!'
      ], 404);
    }

    $author->delete();

    return response()->json([
      'success'=>true,
      'message'=>'Delete Resources Successfully!'
    ]);
  }
}
