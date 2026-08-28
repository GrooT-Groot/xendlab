<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\TestParameter;
use Illuminate\Http\Request;

class TestParameterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\TestParameter::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        return response()->json(\App\Models\TestParameter::create($data), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(\App\Models\TestParameter::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $testParameter = \App\Models\TestParameter::findOrFail($id);
        $testParameter->update($data);
        return response()->json($testParameter);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TestParameter::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
