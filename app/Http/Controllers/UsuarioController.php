<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class UsuarioController extends Controller
{
    public function index(){
        $users = User::all();
        return response()->json([
            'status' => true,
            'data' => $users
        ]);
    }

}
