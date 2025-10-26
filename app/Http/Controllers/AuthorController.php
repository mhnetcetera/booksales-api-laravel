<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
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

    $authors = Author::create([
      'name'=>$request->name,
      'photo'=>$image->hashName(),
      'bio'=>$request->bio,
    ]);

    return response()->json([
      'success'=>true,
      'message'=>'Resource added succesfully!',
      'data'=>$authors
    ], 201);
}
}
