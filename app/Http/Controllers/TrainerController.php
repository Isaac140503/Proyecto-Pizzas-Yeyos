<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    /**
     * CRUD (READ): lista de trainers.
     */
    public function index()
    {
        $trainers = Trainer::all();

        return view('index', compact('trainers'));
    }

    /**
     * CRUD (CREATE): formulario para crear.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * CRUD (CREATE): guardar en la base.
     */
    public function store(Request $request)
    {
        $name = null;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $name = time().$file->getClientOriginalName();
            $file->move(public_path().'/images/', $name);
        }

        $trainer = new Trainer();
        $trainer->name = $request->input('name');
        $trainer->apellido = $request->input('apellido');
        // imagen
        $trainer->avatar = $name;
        $trainer->save();

        return 'Guardado';
    }

    /**
     * CRUD (SHOW): mostrar un trainer (Implicit Model Binding).
     */
    public function show(Trainer $trainer)
    {
        // implicit binding
        // $trainer = Trainer::find($id);
        return view('show', compact('trainer'));
    }

    /**
     * CRUD (EDIT): formulario de edicion.
     */
    public function edit(Trainer $trainer)
    {
        return view('edit', compact('trainer'));
    }

    /**
     * CRUD (UPDATE): actualizar en la base.
     */
    public function update(Request $request, Trainer $trainer)
    {
        $trainer->fill($request->except('avatar'));

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $name = time().$file->getClientOriginalName();

            // imagen
            $trainer->avatar = $name;
            $file->move(public_path().'/images/', $name);
        }

        $trainer->save();

        return redirect('trainers/');
    }

    /**
     * CRUD (DELETE): eliminar.
     */
    public function destroy($id)
    {
        $trainer = Trainer::find($id);

        if ($trainer && $trainer->delete()) {
            // return 'El '.$id.' Sí se pudo borrar';
            return redirect('trainers/');
        }

        return 'El '.$id.' No se pudo borrar';
    }
}
