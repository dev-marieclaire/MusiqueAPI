<?php

namespace App\Http\Controllers;

use App\Models\Composer;
use Illuminate\Http\Request;

use App\Http\Resources\ComposerResource;
use App\Http\Requests\StoreComposerRequest;
use App\Http\Requests\UpdateComposerRequest;

class ComposerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $composers = Composer::with('oeuvres')
                    ->orderBy('lastname')
                    ->paginate(15);
        
        return ComposerResource::collection($composers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreComposerRequest $request): ComposerResource
    {
        $composer = Composer::create($request->validated());
        return new ComposerResource($composer);
    }

    /**
     * Display the specified resource.
     */
    public function show(Composer $composer): ComposerResource
    {
        $composer->load('oeuvres.recordings');
        return new ComposerResource($composer);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateComposerRequest $request, Composer $composer): ComposerResource
    {
        $composer->update($request->validated());
        return new ComposerResource($composer);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Composer $composer): Response
    {
        $composer->delete();
        return response()->JSON(['message' => 'Compositor eliminado correctamente.']);
    }
}
