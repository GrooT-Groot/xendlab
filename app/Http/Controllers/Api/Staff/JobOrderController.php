<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOrder;
class JobOrderController extends Controller
{
    public function index()
    {
        // dd(request()->user()->get()->toArray());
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
