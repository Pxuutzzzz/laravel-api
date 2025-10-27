<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\PelayananResource;
use App\Models\Pelayanan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PelayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PelayananResource::collection(Pelayanan::all());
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
        $pelayanan = Pelayanan::create([
            'name' => $request->name
        ]);

        return PelayananResource::make($pelayanan);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelayanan $pelayanan)
    {
        return PelayananResource::make($pelayanan);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelayanan $pelayanan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelayanan $pelayanan)
    {
        $pelayanan->update([
            'name' => $request->name
        ]);

        return PelayananResource::make($pelayanan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelayanan $pelayanan)
    {
        $pelayanan->delete();

        return response()->json(null, 204);
    }
}

