<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produto;
class ProdutoController extends Controller
{
      public function index()
    {
    
        $produtos = produto::all();
       
      
        return view('produtos', compact('index'));
    }
}
