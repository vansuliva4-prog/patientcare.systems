<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Helpers\UserAuditHelper;

class ProfileController extends Controller
{
    /**
     * Require authentication on all methods.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the "My Account" form.
     */
    public function edit()
    {
        $user    = Auth::user();
        $patient = $user->patient;  // assumes User->patient() relationship

        return view('patient.account', compact('user', 'patient'));
    }

    /**
     * Persist changes to profile (name, email, contact, etc.).
     */
    public function update(Request $request)
    {
        $user    = Auth::user();
        $patient = $user->patient;

        // Store old data for audit
        $oldData = [
            'username'           => $user->username,
            'patient_last_name'  => $patient->patient_last_name,
            'patient_first_name' => $patient->patient_first_name,
            'middle_initial'     => $patient->middle_initial,
            'sex'                => $patient->sex,
            'patient_birthday'   => $patient->patient_birthday,
            'civil_status'       => $patient->civil_status,
            'phone_number'       => $patient->phone_number,
            'profile_photo'      => $patient->profile_photo,
        ];

        $data = $request->validate([
            'username'           => 'required|string|max:50|unique:users,username,'.$user->user_id.',user_id',
            'patient_last_name'  => 'required|string|max:100',
            'patient_first_name' => 'required|string|max:100',
            'middle_initial'     => 'nullable|string|size:1',
            'sex'                => 'nullable|in:male,female,other',
            'patient_birthday'   => 'nullable|date',
            'civil_status'       => 'nullable|in:single,married,widowed,divorced',
            'phone_number'       => 'nullable|string|max:20',
            'profile_photo'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            // delete old file if exists
            if ($patient->profile_photo) {
                Storage::disk('public')->delete('patient/images/'.$patient->profile_photo);
            }
            $file      = $request->file('profile_photo');
            $filename  = Str::uuid().'.'.$file->getClientOriginalExtension();
            $file->storeAs('patient/images', $filename, 'public');
            $data['profile_photo'] = $filename;
        }

        // Update username in users table
        $user->update([
            'username' => $data['username']
        ]);

        // Remove username from patient data
        unset($data['username']);

        // Update patient table
        $patient->update($data);

        // Prepare new data for audit
        $newData = [
            'username'           => $user->username,
            'patient_last_name'  => $patient->patient_last_name,
            'patient_first_name' => $patient->patient_first_name,
            'middle_initial'     => $patient->middle_initial,
            'sex'                => $patient->sex,
            'patient_birthday'   => $patient->patient_birthday,
            'civil_status'       => $patient->civil_status,
            'phone_number'       => $patient->phone_number,
            'profile_photo'      => $patient->profile_photo,
        ];

        // Log the profile update with patient info
        UserAuditHelper::logEdit(
            'patients',
            $patient->patient_id,
            $oldData,
            $newData,
            "Updated profile for {$patient->patient_first_name} {$patient->patient_last_name}",
            $patient->patient_id
        );

        return redirect()->route('patient.account')
                       ->with('success', 'Profile updated successfully!');
    }

    /**
     * Persist a password change.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current-password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $patient = $user->patient;

        try {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 400);
            }

            // Update the password
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            // Log success
            Log::info('Password updated successfully for user ID: ' . $user->user_id);

            // Audit log for password change
            UserAuditHelper::log(
                'update-password',
                'patient',
                "Password changed by patient: {$patient->patient_first_name} {$patient->patient_last_name}",
                [
                    'affected_table' => 'users',
                    'affected_record_id' => $user->user_id,
                    'patient_id' => $patient->patient_id,
                    'patient_name' => "{$patient->patient_first_name} {$patient->patient_last_name}",
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully'
            ]);

        } catch (\Exception $e) {
            // Log the error
            Log::error('Failed to update password for user ID: ' . $user->user_id . '. Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update password. Please try again later.'
            ], 500);
        }
    }

    /**
     * Reset a patient's password.
     */
    public function resetPatientPassword(Request $request, $patientId)
    {
        $request->validate([
            'notification_email' => ['required', 'email'],
        ]);

        // Find the patient by ID
        $patient = User::where('patient_id', $patientId)->firstOrFail();

        try {
            // Retrieve the related patient details (assuming a relationship exists)
            $patientDetails = $patient->patient; // Ensure the User model has a `patient()` relationship

            // Generate a random password (8 characters: letters + numbers)
            $newPassword = Str::upper(Str::random(4)) . rand(1000, 9999);

            // Update the patient's password
            $patient->update([
                'password' => Hash::make($newPassword),
            ]);

            // Send email to the provided notification email
            \Mail::to($request->notification_email)->send(new \App\Mail\PasswordResetMail(
                $patientDetails->patient_first_name . ' ' . $patientDetails->patient_last_name,
                $patient->email, // The auto-generated email for login
                $newPassword
            ));

            // Log the action
            Log::info('Password reset successfully for patient ID: ' . $patientId . ' by user ID: ' . Auth::id());

            // Audit log
            UserAuditHelper::log(
                'reset-password',
                'admission',
                "Password reset for patient ID: {$patientId} ({$patient->username}). Notification sent to: {$request->notification_email}",
                [
                    'affected_table' => 'users',
                    'affected_record_id' => $patient->user_id,
                    'patient_id' => $patientId,
                    'patient_name' => $patientDetails
                        ? "{$patientDetails->patient_first_name} {$patientDetails->patient_last_name}"
                        : 'Unknown',
                    'notification_email' => $request->notification_email,
                ]
            );

            return back()->with('success', 'Password reset successfully.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Failed to reset password for patient ID: ' . $patientId . '. Error: ' . $e->getMessage());

            return back()->withErrors(['error' => 'Failed to reset password. Please try again later.']);
        }
    }
}
