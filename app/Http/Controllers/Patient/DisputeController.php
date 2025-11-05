<?php
public function cancel(Request $request)
{
    $request->validate([
        'disputeID' => 'required|exists:disputes,dispute_id'
    ]);
    
    $dispute = Dispute::findOrFail($request->disputeID);
    
    // Verify this dispute belongs to the authenticated patient
    $user = Auth::user();
    $patient = $user->patient;
    
    if ($dispute->patient_id !== $patient->patient_id) {
        return back()->withErrors(['error' => 'Unauthorized action.']);
    }
    
    // Check if dispute is still pending
    if ($dispute->status !== 'pending') {
        return back()->withErrors(['error' => 'Only pending disputes can be cancelled.']);
    }
    
    // Check if within 30 minutes
    $date = Carbon::parse($dispute->datetime);
    if ($date->addMinutes(30)->isPast()) {
        return back()->withErrors(['error' => 'Dispute cancellation period has expired (30 minutes).']);
    }
    
    // Mark as cancelled instead of deleting
    $dispute->update(['status' => 'cancelled']);
    
    return back()->with('success', 'Dispute cancelled successfully.');
}