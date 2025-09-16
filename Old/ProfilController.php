<?php

namespace Old;

use App\Http\Controllers\Controller;

class ProfilController extends Controller
{
    public function index($name="Max")
    {
        return view('profil',['name'=>$name]);
    }
}
