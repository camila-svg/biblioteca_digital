<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use App\Http\Resources\PrestamoResource;


class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Prestamo::with(['libro', 'usuario']);

        if ($s = request()->query('search')) {
            $query->whereHas('usuario', function($q) use ($s) {
                $q->where('nombre', 'like', "%$s%");
            })->orWhereHas('libro', function($q) use ($s) {
                $q->where('titulo', 'like', "%$s%");
            });
        }

        return PrestamoResource::collection(
            $query->orderBy('prestamo_id', 'desc')->paginate(10)
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestamo $prestamo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestamo $prestamo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestamo $prestamo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestamo $prestamo)
    {
        //
    }
}
