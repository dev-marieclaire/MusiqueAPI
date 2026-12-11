<?php

namespace App\Http\Controllers;

use App\Models\Recording;
use Illuminate\Http\Request;

use App\Http\Resources\RecordingResource;
use App\Http\Requests\StoreRecordingRequest;
use App\Http\Requests\UpdateRecordingRequest;

class RecordingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recordings = Recordings::orderBy('recording_year')->paginate(15);
        return RecordingResource::collection($recordings);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRecordingRequest $request)
    {
        $recording = Recording::create($request->validated());
        return new RecordingResource($recording);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recording $recording)
    {
        $recording->load();
        return new RecordingResource($recording);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRecordingRequest $request, Recording $recording)
    {
        $recording->update($request->validated());
        return new RecordingResource($recording);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recording $recording)
    {
        $recording->delete();
        return response()->json(['message' => 'La grabación se ha eliminado correctamente.']);
    }
}
