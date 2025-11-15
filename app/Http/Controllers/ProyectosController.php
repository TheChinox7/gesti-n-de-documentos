<?php

namespace App\Http\Controllers;

use App\Models\Areas;
use App\Models\Imagene;
use App\Models\Proyectos;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PDF;

class ProyectosController extends Controller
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
        $proyectos = Proyectos::all()->where('estado', 'Activo')->sortByDesc('created_at');
        $usuarios = User::all();
        return view('proyectos.proyectos', compact('proyectos', 'usuarios', 'imagenbaner', 'imagenlogo'));
    }
    public function misproyectos()
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $proyectos = Proyectos::all()->where('user_encargado_id', Auth::user()->id or 'user_administrador_id', Auth::user()->id)->sortByDesc('created_at');
        $usuarios = User::all();
        return view('proyectos.misproyectos', compact('proyectos', 'usuarios', 'imagenbaner', 'imagenlogo'));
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
        $usuarios = User::all()->where('estado', 'Activo');
        $areas = Areas::all();
        return view('proyectos.nuevo', compact('usuarios', 'areas', 'imagenbaner', 'imagenlogo'));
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
            'user_encargado_id' => ['required'],
            'nombreproyecto' => ['required', 'string', 'unique:proyectos'],
            'areaproyecto_id' => ['required'],
            'requerimientoproyecto' => ['required'],
            'fechainicioproyecto' => ['required'],
            'fechafinalproyecto' => ['required'],
            'certificadoproyecto' => ['required'],
            'certificadopoa' => ['required'],
            'cetificadobodega' => ['required'],
            'estudiodemercado' => ['required'],
            'tdrespecificaciones' => ['required'],
            'registrodecompras' => ['required'],
            'ordendecompra' => ['required'],
            'user_administrador_id' => ['required'],
            'registrodebodega' => ['required'],
            'informedepago' => ['required'],
            'costototalproyecto' => ['required'],
            
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $proyecto = Proyectos::create([
                'user_encargado_id' => $request->user_encargado_id,
                'nombreproyecto' => $request->nombreproyecto,
                'areaproyecto_id' => $request->areaproyecto_id,
                'requerimientoproyecto' => $request->requerimientoproyecto,
                'fechainicioproyecto' => $request->fechainicioproyecto,
                'fechafinalproyecto' => $request->fechafinalproyecto,
                'certificadoproyecto' => $request->certificadoproyecto,
                'certificadopoa' => $request->certificadopoa,
                'cetificadobodega' => $request->cetificadobodega,
                'estudiodemercado' => $request->estudiodemercado,
                'tdrespecificaciones' => $request->tdrespecificaciones,
                'registrodecompras' => $request->registrodecompras,
                'ordendecompra' => $request->ordendecompra,
                'user_administrador_id' => $request->user_administrador_id,
                'registrodebodega' => $request->registrodebodega,
                'informedepago' => $request->informedepago,
                'estadodepago' => $request->estadodepago,
                'avanceproyecto' => $request->avanceproyecto,
                'costototalproyecto' => $request->costototalproyecto,
                'estado' => 'Activo',
                'estadoavance' => 0,
            ]);
            $proyecto = Proyectos::all()->where('nombreproyecto', $request->nombreproyecto)->first();
            return redirect()->route('proyectos.edit', $proyecto->id);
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
        $proyecto = Proyectos::all()->where('id', $id)->first();
        $usuarios = User::all();
        $areas = Areas::all();
        return view('proyectos.edit', compact('proyecto', 'usuarios', 'areas', 'imagenbaner', 'imagenlogo'));
    }
    public function edit2($id)
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $proyecto = Proyectos::all()->where('id', $id)->first();
        $usuarios = User::all();
        $areas = Areas::all();
        return view('proyectos.edit2', compact('proyecto', 'usuarios', 'areas', 'imagenbaner', 'imagenlogo'));
    }

    public function archivos(Request $request, $id)
    {
        $proyecto = Proyectos::findOrFail($id);

        if (isset($_POST['subirarchivoestudiodemercado'])) {
            $subirarchivoestudiodemercado = $request->file('archivoestudiodemercado');
            $nombre = Str::slug(time() . " " . $subirarchivoestudiodemercado->getClientOriginalName()) . '.' . $subirarchivoestudiodemercado->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivoestudiodemercado->move($ruta, $nombre);

            $proyecto->archivoestudiodemercado = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivocertificadoproyecto'])) {
            $subirarchivocertificadoproyecto = $request->file('archivocertificadoproyecto');
            $nombre = Str::slug(time() . " " . $subirarchivocertificadoproyecto->getClientOriginalName()) . '.' . $subirarchivocertificadoproyecto->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivocertificadoproyecto->move($ruta, $nombre);

            $proyecto->archivocertificadoproyecto = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivocertificadopoa'])) {
            $subirarchivocertificadopoa = $request->file('archivocertificadopoa');
            $nombre = Str::slug(time() . " " . $subirarchivocertificadopoa->getClientOriginalName()) . '.' . $subirarchivocertificadopoa->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivocertificadopoa->move($ruta, $nombre);

            $proyecto->archivocertificadopoa = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivocetificadobodega'])) {
            $subirarchivocetificadobodega = $request->file('archivocetificadobodega');
            $nombre = Str::slug(time() . " " . $subirarchivocetificadobodega->getClientOriginalName()) . '.' . $subirarchivocetificadobodega->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivocetificadobodega->move($ruta, $nombre);

            $proyecto->archivocetificadobodega = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivotdrespecificaciones'])) {
            $subirarchivotdrespecificaciones = $request->file('archivotdrespecificaciones');
            $nombre = Str::slug(time() . " " . $subirarchivotdrespecificaciones->getClientOriginalName()) . '.' . $subirarchivotdrespecificaciones->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivotdrespecificaciones->move($ruta, $nombre);

            $proyecto->archivotdrespecificaciones = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivoregistrodecompras'])) {
            $subirarchivoregistrodecompras = $request->file('archivoregistrodecompras');
            $nombre = Str::slug(time() . " " . $subirarchivoregistrodecompras->getClientOriginalName()) . '.' . $subirarchivoregistrodecompras->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivoregistrodecompras->move($ruta, $nombre);

            $proyecto->archivoregistrodecompras = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivoordendecompra'])) {
            $subirarchivoordendecompra = $request->file('archivoordendecompra');
            $nombre = Str::slug(time() . " " . $subirarchivoordendecompra->getClientOriginalName()) . '.' . $subirarchivoordendecompra->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivoordendecompra->move($ruta, $nombre);

            $proyecto->archivoordendecompra = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivoregistrodebodega'])) {
            $subirarchivoregistrodebodega = $request->file('archivoregistrodebodega');
            $nombre = Str::slug(time() . " " . $subirarchivoregistrodebodega->getClientOriginalName()) . '.' . $subirarchivoregistrodebodega->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivoregistrodebodega->move($ruta, $nombre);

            $proyecto->archivoregistrodebodega = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
        if (isset($_POST['subirarchivoinformedepago'])) {
            $subirarchivoinformedepago = $request->file('archivoinformedepago');
            $nombre = Str::slug(time() . " " . $subirarchivoinformedepago->getClientOriginalName()) . '.' . $subirarchivoinformedepago->getClientOriginalExtension();
            $ruta = public_path() . '/Documentos/Proyectos/' . $proyecto->id . '/';
            $subirarchivoinformedepago->move($ruta, $nombre);

            $proyecto->archivoinformedepago = '/Documentos/Proyectos/' . $proyecto->id . '/' . $nombre;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id)->with('editado', 'ok');
        }
    }
    public function exportPDF($id)
    {
        $proyecto = Proyectos::findOrFail($id);
        $area = Areas::all()->where('id', $proyecto->areaproyecto_id)->first();
        $tecencargado = User::all()->where('id', $proyecto->user_encargado_id)->first();
        $admencargado = User::all()->where('id', $proyecto->user_administrador_id)->first();
        return PDF::loadView('proyectos.export', compact('proyecto', 'area', 'tecencargado', 'admencargado'))
            ->stream('Proyecto-' . $proyecto->id . '.pdf');
    }
    public function printPDF()
    {
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $proyectos = Proyectos::all()->where('estado', 'Activo');
        $areas = Areas::all();
        $usuarios = User::all();
        return PDF::setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])->loadView('proyectos.print', compact('proyectos', 'usuarios', 'areas'))
            ->stream('Proyectos.pdf');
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
        if (isset($_POST['user'])) {
            $proyecto = Proyectos::findOrFail($id);
            $proyecto->nombreproyecto = $request->nombreproyecto;
            $proyecto->requerimientoproyecto = $request->requerimientoproyecto;
            $proyecto->certificadoproyecto = $request->certificadoproyecto;
            $proyecto->certificadopoa = $request->certificadopoa;
            $proyecto->cetificadobodega = $request->cetificadobodega;
            $proyecto->estudiodemercado = $request->estudiodemercado;
            $proyecto->tdrespecificaciones = $request->tdrespecificaciones;
            $proyecto->registrodecompras = $request->registrodecompras;
            $proyecto->ordendecompra = $request->ordendecompra;
            $proyecto->registrodebodega = $request->registrodebodega;
            $proyecto->informedepago = $request->informedepago;
            $proyecto->estadodepago = $request->estadodepago;
            $proyecto->costototalproyecto = $request->costototalproyecto;
            $proyecto->save();
            return redirect()->route('proyecto.edit', $proyecto->id);
        } elseif (isset($_POST['admin'])) {
            $proyecto = Proyectos::findOrFail($id);
            $proyecto->nombreproyecto = $request->nombreproyecto;
            $proyecto->areaproyecto_id = $request->areaproyecto_id;
            $proyecto->requerimientoproyecto = $request->requerimientoproyecto;
            $proyecto->user_encargado_id = $request->user_encargado_id;
            $proyecto->fechainicioproyecto = $request->fechainicioproyecto;
            $proyecto->fechafinalproyecto = $request->fechafinalproyecto;
            $proyecto->certificadoproyecto = $request->certificadoproyecto;
            $proyecto->certificadopoa = $request->certificadopoa;
            $proyecto->cetificadobodega = $request->cetificadobodega;
            $proyecto->estudiodemercado = $request->estudiodemercado;
            $proyecto->tdrespecificaciones = $request->tdrespecificaciones;
            $proyecto->registrodecompras = $request->registrodecompras;
            $proyecto->ordendecompra = $request->ordendecompra;
            $proyecto->user_administrador_id = $request->user_administrador_id;
            $proyecto->registrodebodega = $request->registrodebodega;
            $proyecto->informedepago = $request->informedepago;
            $proyecto->estadodepago = $request->estadodepago;
            $proyecto->avanceproyecto = $request->avanceproyecto;
            $proyecto->costototalproyecto = $request->costototalproyecto;
            $proyecto->save();
            return redirect()->route('proyectos.edit', $proyecto->id);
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
        //
    }
}
