<?php

namespace App\Http\Controllers;

use App\Models\Areas;
use App\Models\AreasDeUsuarios;
use App\Models\Imagene;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AreasController extends Controller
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
        $areas = Areas::all();
        return view('areas.areas', compact('areas', 'imagenbaner', 'imagenlogo'));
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
        return view('areas.nuevo', compact('imagenbaner', 'imagenlogo'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $v = Validator::make($request->all(), []);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $areas = Areas::create([
                'name' => $request->name,
            ]);
            $area = Areas::all()->where('name', $request->name)->first();
            return redirect()->route('areas.edit', $area->id);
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
        $area = Areas::all()->where('id', $id)->first();
        $usuarios = User::all();

        $areasdeusuario = AreasDeUsuarios::all()->where('area_id', $area->id);
        return view('areas.edit', compact('area', 'usuarios', 'areasdeusuario', 'imagenbaner', 'imagenlogo'));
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
        $v = Validator::make($request->all(), []);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $areas = Areas::findOrFail($id);
            $areas->name = $request->name;
            $areas->save();

            $area = Areas::all()->where('id', $id)->first();
            return redirect()->route('areas.edit', $area->id);
        }
    }
    public function addusers($ida, $idu)
    {
        $areadeusuario = AreasDeUsuarios::create([
            'user_id' => $idu,
            'area_id' => $ida,
        ]);
        $area = Areas::all()->where('id', $ida)->first();
        return redirect()->route('areas.edit', $area->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $area = Areas::find($id);
        $areadeusuario = AreasDeUsuarios::all()->where('area_id', $area->id);
        foreach ($areadeusuario as $areadeusuario) {
            DB::table('areas_de_usuarios')->where('area_id', $id)->delete();
        }
        $area->delete();
        return redirect()->route('areas.index');
    }
    public function deleteuser($ida, $idu)
    {
        // $user = User::find($idu);
        $area = Areas::find($ida);
        $areadeusuario = AreasDeUsuarios::all()->where('user_id', $idu)->where('area_id', $ida)->first();
        if ($user = User::all()->where('id', $areadeusuario->user_id)) {
            $areadeusuario->delete();
            return redirect()->route('areas.edit', $area->id);
        } else {
        }
    }
}
