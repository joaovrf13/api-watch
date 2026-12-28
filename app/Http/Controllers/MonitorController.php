<?php

namespace App\Http\Controllers;

use App\Models\Monitor;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $monitors = Monitor::all();

        return response()->json($monitors);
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
        $validate = $request->validate([
            'api_name' => 'required|string|max:255',
            'url_api' => 'required|url:http,https|max:255',
        ]);

        $monitor = Monitor::create($validate);

        return response()->json($monitor, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $monitor = Monitor::find($id);

        if ($monitor) {
            $monitor = Monitor::findOrFail($id);
        }

        return response()->json($monitor);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $monitor = Monitor::findOrFail($id);

        $validated = $request->validate([
            'api_name' => 'sometimes|required|string|max:255',
            'url_api' => 'sometimes|required|url:http,https|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $monitor->update($validated);

        return response()->json($monitor, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $monitor = Monitor::findOrFail($id);

        $monitor->delete();

        return response()->noContent();
    }
}
