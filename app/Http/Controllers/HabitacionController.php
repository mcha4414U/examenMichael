<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $habitaciones = Habitacion::all();
    return view('admin.habitacion.index', compact('habitaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.habitacion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
   {
    $habitacion = new Habitacion(); 

    $habitacion->numero = $request->numero;
    $habitacion->piso = $request->piso;
    $habitacion->tipo = $request->tipo;
    $habitacion->precio = $request->precio;

    // carpeta
    if (!file_exists(public_path('uploads/habitacion'))) {
        mkdir(public_path('uploads/habitacion'), 0777, true);
    }

    // imagen
    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $nombre = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/habitacion'), $nombre);

        $habitacion->foto = 'uploads/habitacion/'.$nombre;
    }

    $habitacion->save();

    return redirect()->route('admin.habitacion.index')
        ->with('mensaje', 'Habitación guardada correctamente')
        ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Habitacion $habitacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habitacion $habitacion)
    {
        return view('admin.habitacion.edit', compact('habitacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habitacion $habitacion)
    {
        $habitacion->numero = $request->numero;
        $habitacion->piso = $request->piso;
        $habitacion->tipo = $request->tipo;
        $habitacion->precio = $request->precio;

       if ($request->hasFile('foto')) {
          $file = $request->file('foto');
          $nombre = time().'_'.$file->getClientOriginalName();
          $file->move(public_path('uploads/habitacion'), $nombre);

          $habitacion->foto = 'uploads/habitacion/'.$nombre;
    }

           $habitacion->save();

         return redirect()->route('admin.habitacion.index')
        ->with('mensaje', 'Habitación actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habitacion $habitacion)
    {
        //
    }
}
