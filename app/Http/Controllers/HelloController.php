<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function sayHelloWorld(){
        return response()->json([
            'message' => 'Hello World!'
        ]);
    }
}
