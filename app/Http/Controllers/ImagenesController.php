<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Imagene;
use Illuminate\Support\Str;

class ImagenesController extends Controller
{
    public function images()
    {
        $imagenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();
        return view('images.images', compact('imagenlogo', 'imagenbaner'));
    }
    public function imagesup(Request $request)
    {
        $imagen = $request->file('logo');
        $imagen2 = $request->file('baner');


        $imegenlogo = Imagene::all()->where('tipo', 'logo')->first();
        $imagenbaner = Imagene::all()->where('tipo', 'baner')->first();

        if ($imegenlogo == null) {
            if (isset($_POST['logobtn'])) {
                $nombre = Str::slug(time() . " " . $imagen->getClientOriginalName()) . '.' . $imagen->getClientOriginalExtension();
                $ruta = public_path() . '/imagenes/confi/';
                $imagen->move($ruta, $nombre);

                $images = Imagene::create([
                    'tipo' => 'logo',
                    'url' => '/imagenes/confi/' . $nombre,
                ]);
                return redirect()->route('administradores.images');
            }
        } else {
            if (isset($_POST['logobtn'])) {
                $nombre = Str::slug(time() . " " . $imagen->getClientOriginalName()) . '.' . $imagen->getClientOriginalExtension();
                $ruta = public_path() . '/imagenes/confi/';
                $imagen->move($ruta, $nombre);

                $imegenlogo->url = '/imagenes/confi/' . $nombre;
                $imegenlogo->save();
                return redirect()->route('administradores.images');
            }
        }
        if ($imagenbaner == null) {
            if (isset($_POST['banerbtn'])) {
                $nombre = Str::slug(time() . " " . $imagen2->getClientOriginalName()) . '.' . $imagen2->getClientOriginalExtension();
                $ruta = public_path() . '/imagenes/confi/';
                $imagen2->move($ruta, $nombre);

                $images = Imagene::create([
                    'tipo' => 'baner',
                    'url' => '/imagenes/confi/' . $nombre,
                ]);
                return redirect()->route('administradores.images');
            }
        } else {
            if (isset($_POST['banerbtn'])) {
                $nombre = Str::slug(time() . " " . $imagen2->getClientOriginalName()) . '.' . $imagen2->getClientOriginalExtension();
                $ruta = public_path() . '/imagenes/confi/';
                $imagen2->move($ruta, $nombre);

                $imagenbaner->url = '/imagenes/confi/' . $nombre;
                $imagenbaner->save();
                return redirect()->route('administradores.images');
            }
        }
    }
}
