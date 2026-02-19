<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        dispatch(function () {
            dump('Hello World');
        });

        return response()->json(['message' => 'Job dispatched']);
    }



}
