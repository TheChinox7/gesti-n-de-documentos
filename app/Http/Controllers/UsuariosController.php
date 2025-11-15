<?php

namespace App\Http\Controllers;

use App\Models\Imagene;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Psy\Readline\HoaConsole;

class UsuariosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('logout');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $usuarios = User::all()->where('estado', 'Activo');
        return view('usuarios.usuarios', compact('usuarios', 'imagenbaner', 'imagenlogo'));
    }
    public function administradores()
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $usuarios = User::all()->where('estado', 'Activo');
        return view('usuarios.usuarios', compact('usuarios', 'imagenbaner', 'imagenlogo'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        return view('usuarios.nuevo', compact('imagenbaner', 'imagenlogo'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'min:10', 'max:10', 'unique:users'],
            'telefono' => ['required', 'min:10', 'max:10'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $usuario = User::create([
                'name' => $request->name,
                'lastname' => $request->lastname,
                'cedula' => $request->cedula,
                'telefono' => $request->telefono,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'estado' => 'Activo',
            ])->assignRole('Usuario');
            return redirect()->route('usuarios.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $usuarios = User::all()->where('id', $id);
        return view('usuarios.edit', compact('usuarios', 'imagenbaner', 'imagenlogo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $usuario = User::all()->where('id', $id)->first();
        if (isset($_POST['perfil'])) {
            if ($request->password == null) {
                if ($request->cedula == $usuario->cedula) {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->save();

                        return redirect()->route('usuarios.perfil', $usuario->id);
                    }
                } else {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10', 'unique:users'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->save();
                        return redirect()->route('usuarios.perfil', $usuario->id);
                    }
                }
            } else {
                if ($request->cedula == $usuario->cedula) {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                        'password' => ['required', 'string', 'min:8', 'confirmed'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->password = Hash::make($request->password);
                        $user->save();

                        return redirect()->route('usuarios.perfil', $usuario->id);
                    }
                } else {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10', 'unique:users'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                        'password' => ['required', 'string', 'min:8', 'confirmed'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->password = Hash::make($request->password);
                        $user->save();
                        return redirect()->route('usuarios.perfil', $usuario->id);
                    }
                }
            }
        } elseif (isset($_POST['admin'])) {
            if ($request->password == null) {
                if ($request->cedula == $usuario->cedula) {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->save();

                        return redirect()->route('usuarios.edit', $usuario->id);
                    }
                } else {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10', 'unique:users'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->save();
                        return redirect()->route('usuarios.edit', $usuario->id);
                    }
                }
            } else {
                if ($request->cedula == $usuario->cedula) {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                        'password' => ['required', 'string', 'min:8', 'confirmed'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->password = Hash::make($request->password);
                        $user->save();

                        return redirect()->route('usuarios.edit', $usuario->id);
                    }
                } else {
                    $v = Validator::make($request->all(), [
                        'name' => ['required', 'string', 'max:255'],
                        'lastname' => ['required', 'string', 'max:255'],
                        'cedula' => ['required', 'string', 'min:10', 'max:10', 'unique:users'],
                        'telefono' => ['required', 'min:10', 'max:10'],
                        'email' => ['required', 'email', 'max:255'],
                        'password' => ['required', 'string', 'min:8', 'confirmed'],
                    ]);
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $user = User::findOrFail($id);
                        $user->name = $request->name;
                        $user->lastname = $request->lastname;
                        $user->cedula = $request->cedula;
                        $user->telefono = $request->telefono;
                        $user->email = $request->email;
                        $user->password = Hash::make($request->password);
                        $user->save();
                        return redirect()->route('usuarios.edit', $usuario->id);
                    }
                }
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->estado = 'Inactivo';
        $user->save();
        return redirect()->route('usuarios.index');
    }

    public function perfil($id)
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $usuario = User::all()->where('id', $id)->first();
        return view('usuarios.perfil', compact('usuario', 'imagenbaner', 'imagenlogo'));
    }
}
