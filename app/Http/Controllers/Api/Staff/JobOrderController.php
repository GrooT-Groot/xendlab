<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobOrderController extends Controller
{
    <?php
use App\Models\JobOrder;
use Illuminate\Http\Request;

public function index()
{
    return response()->json(JobOrder::with('items')->get());
}

public function show($id)
{
    return response()->json(JobOrder::with('items')->findOrFail($id));
}

public function accept($id)
{
    $jobOrder = JobOrder::findOrFail($id);
    $jobOrder->update(['status' => 'accepted']);
    return response()->json($jobOrder);
}

public function reject(Request $request, $id)
{
    $request->validate(['reason' => 'required|string']);
    $jobOrder = JobOrder::findOrFail($id);
    $jobOrder->update([
        'status' => 'rejected',
        'reason' => $request->input('reason'),
    ]);
    return response()->json($jobOrder);
}

public function retrieve($id)
{
    $jobOrder = JobOrder::findOrFail($id);
    $jobOrder->update(['status' => 'retrieved', 'retrieved_at' => now()]);
    return response()->json($jobOrder);
}
}
