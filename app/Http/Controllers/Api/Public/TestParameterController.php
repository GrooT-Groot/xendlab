<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TestParameter;
class TestParameterController extends Controller
{
    public function index()
    {
        return response()->json(TestParameter::all());
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $testParameter = TestParameter::create($data);

        return response()->json($testParameter, 201);
    }
    public function show($id)
    {
        return response()->json(TestParameter::findOrFail($id));
    }
    public function update(Request $request, $id)
    {
        $testParameter = TestParameter::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $testParameter->update($data);
        $testParameter->update($data);
        return response()->json($testParameter);
    }
    public function destroy($id)
    {
        TestParameter::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
