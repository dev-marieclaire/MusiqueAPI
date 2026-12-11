<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Http\Request;

use App\Http\Resources\OeuvreResource;
use App\Http\Requests\StoreOeuvreRequest;
use App\Http\Requests\UpdateOeuvreRequest;

class OeuvreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $oeuvres = Oeuvre::with('recordings')
                    ->orderBy('catalogue_number')
                    ->paginate(15);
        
        return OeuvreResource::collection($oeuvres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOeuvreRequest $request): OeuvreResource
    {
        $oeuvre = Oeuvre::create($request->validated());
        return new OeuvreResource($oeuvre);
    }

    /**
     * Display the specified resource.
     */
    public function show(Oeuvre $oeuvre)
    {
        $oeuvre->load('recordings');
        return new OeuvreResource($oeuvre);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOeuvreRequest $request, Oeuvre $oeuvre): OeuvreResource
    {
        $oeuvre->update($request->validated());
        return new OeuvreResource($oeuvre);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Oeuvre $oeuvre)
    {
        $oeuvre->delete();
        return response()->JSON(['message' => 'Obra eliminada correctamente.']);
    }
}
