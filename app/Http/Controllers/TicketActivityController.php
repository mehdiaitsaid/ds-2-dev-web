<?php
namespace App\Http\Controllers;

use App\Models\TicketActivity;
use Illuminate\Http\Request;

class TicketActivityController extends Controller
{
    
    public function index()
    {
        $activities = TicketActivity::with('ticket')->get();

        return response()->json($activities);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'message' => 'required|string',
        ]);

        $activity = TicketActivity::create($validated);

        return response()->json($activity, 201);
    }

    
    public function show(string $id)
    {
        $activity = TicketActivity::with('ticket')->findOrFail($id);

        return response()->json($activity);
    }

    
    public function update(Request $request, string $id)
    {
        $activity = TicketActivity::findOrFail($id);

        $validated = $request->validate([
            'ticket_id' => 'sometimes|required|exists:tickets,id',
            'message' => 'sometimes|required|string',
        ]);

        $activity->update($validated);

        return response()->json($activity);
    }

    
    public function destroy(string $id)
    {
        $activity = TicketActivity::findOrFail($id);

        $activity->delete();

        return response()->json([
            'message' => 'Activity deleted successfully'
        ]);
    }
}
