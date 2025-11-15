<?php

namespace App\Http\Controllers;

use App\Models\Imagene;
use App\Models\Proyectos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('logout');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $proyectos = Proyectos::all()->sortBy('created_at');
        $proyectosporusuarios = Proyectos::all()->where('user_encargado_id', Auth::user()->id or 'user_administrador_id', Auth::user()->id)->sortByDesc('created_at');
        return view('home', compact('proyectos', 'proyectosporusuarios', 'imagenbaner', 'imagenlogo'));
    }
}
