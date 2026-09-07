<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOrder;
use App\Models\JobOrderItem;
// use Illuminate\Support\Facades\Validator;

class JobOrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'contact_number' => 'required|string',
            'affiliation' => 'nullable|string',
            'address' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.test_parameter_id' => 'required|integer|exists:test_parameters,id',
            'items.*.sample_description' => 'required|string',
        ]);

        $jobOrder = JobOrder::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'contact_number' => $data['contact_number'],
            'affiliation' => $data['affiliation'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        foreach ($data['items'] as $item) {
            JobOrderItem::create([
                'job_order_id' => $jobOrder->id,
                'test_parameter_id' => $item['test_parameter_id'],
                'sample_description' => $item['sample_description'],
                'status' => 'pending',
            ]);
        }

        return response()->json($jobOrder->load('items'), 201);
    }
}
