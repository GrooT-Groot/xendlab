<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOrderItem;

class JobOrderItemController extends Controller
{
    public function index()
    {
        return response()->json(JobOrderItem::with('jobOrder', 'testParameter')->get());
    }

    public function receive(Request $request, $id)
    {
        $data = $request->validate([
            'lab_reference_number' => 'required|string',
        ]);

        $item = JobOrderItem::findOrFail($id);
        $item->update([
            'lab_reference_number' => $data['lab_reference_number'],
            'price' => $item->testParameter->price,
            'status' => 'received',
            'received_at' => now(),
        ]);

        return response()->json($item);
    }

    public function reject(Request $request, $id)
    {
        $item = JobOrderItem::findOrFail($id);
        $item->update([
            'status' => 'rejected',
            'reason' => $request->input('reason'),
        ]);
        return response()->json($item);
    }

    public function start($id)
    {
        $item = JobOrderItem::findOrFail($id);
        $item->update(['status' => 'ongoing']);
        return response()->json($item);
    }

    public function complete(Request $request, $id)
    {
        $data = $request->validate(['result' => 'required|string']);

        $item = JobOrderItem::findOrFail($id);
        $item->update([
            'status' => 'test_done',
            'result' => $data['result'],
            'tested_by' => auth()->id(),
        ]);

        return response()->json($item);
    }

    public function release($id)
    {
        $item = JobOrderItem::findOrFail($id);
        $item->update(['status' => 'released', 'released_at' => now()]);
        return response()->json($item);
    }
}
