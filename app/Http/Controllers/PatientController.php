<?php namespace App\Http\Controllers;

use App\Models\{Patient, MedicalDetail, AdmissionDetail, BillingInformation, Bill, BillItem, Department, Doctor, Room, Bed};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash, Auth, Mail};
use Illuminate\Support\Str;
use App\Models\ServiceAssignment;
use App\Models\PharmacyCharge;
use App\Models\PharmacyChargeItem;
use App\Models\Dispute;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use App\Http\Controllers\PatientNotificationController;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\DepositController;
use App\Models\PrescriptionItem;
use App\Models\Service;
use App\Notifications\AdmissionCharged;
use App\Models\UserAuditTrail; 
use App\Models\Deposit;
use App\Traits\BillingCalculationTrait;
use App\Mail\PatientCredentials;

class PatientController extends Controller
{
    use BillingCalculationTrait;
    
    public function __construct()
    {
        // Login First before using methods
        $this->middleware('auth');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user(); // Fetch the currently logged-in user
        $patientId = $user->patient_id; // Get the associated patient ID
        $patient = $user->patient ?? \App\Models\Patient::find($patientId); // Fetch the patient record

        // Use the trait to calculate all billing totals
        $billingData = $this->calculatePatientTotals($patient);
        
        // Extract data from the billing calculation
        $admission = $billingData['admission'];
        $admissions = $billingData['admissions'];
        $labTotal = $billingData['labFee'];
        $pharmacyTotal = $billingData['rxTotal'];
        $orTotal = $billingData['orFee'];
        $bedRate = $billingData['bedRate'];
        $doctorRate = $billingData['doctorDailyRate'];
        $totalDeposits = $billingData['paymentsMade'];
        $amountDue = $billingData['balance'];

        // Totals for the view
        $totals = [
            'balance' => $amountDue,
            'deposits' => $totalDeposits,
        ];

        // Get pharmacy charges for the view (not needed for calculations)
        $pharmacyCharges = PharmacyCharge::with('items.service')
            ->where('patient_id', $patientId)
            ->where('status', 'completed')
            ->get();

        // Assigned doctors
        $assignedDoctors = collect([$admission?->doctor])->filter()->unique('doctor_id');

        // Service assignments for the view
        $serviceAssignments = ServiceAssignment::with(['service.department', 'doctor'])
            ->where('patient_id', $patientId)
            ->orderByDesc('assignment_id') // Use ID for sorting instead of datetime
            ->get();

        return view('patient.dashboard', [
            'user' => $user,
            'patient' => $patient,
            'admission' => $admission,
            'totals' => $totals,
            'labTotal' => $labTotal,
            'pharmacyTotal' => $pharmacyTotal,
            'orTotal' => $orTotal,
            'assignedDoctors' => $assignedDoctors,
            'pharmacyCharges' => $pharmacyCharges,
            'serviceAssignments' => $serviceAssignments,
        ]);
    }

    // CREATE ============================================================

    public function create()
    {
        $departments = Department::all(); // Fetch all departments
        $doctors = Doctor::with('department')->get(); // Fetch all doctors with their departments
        $rooms = Room::where('status', 'available')->get(); // Fetch all available rooms
        $beds = Bed::where('status', 'available')->get(); // Fetch all available beds

        // When preparing data for the form, you can use the trait:
        $patients = Patient::all();
        foreach ($patients as $patient) {
            $billingData = $this->calculatePatientTotals($patient);
            $patient->billing_data = $billingData;
        }
        
        return view('patients.create', compact('departments', 'doctors', 'rooms', 'beds', 'patients'));
    }

    public function edit(Patient $patient)
    {
        $departments = Department::all(); // Fetch all departments
        $doctors = Doctor::with('department')->get(); // Fetch all doctors with their departments
        $rooms = Room::where('status', 'available')->get(); // Fetch all available rooms
        $beds = Bed::where('status', 'available')->get(); // Fetch all available beds

        return view('patients.edit', compact('patient', 'departments', 'doctors', 'rooms', 'beds'));
    }

    
  public function store(Request $request)
  {
    $data = $request->validate([
        'subkeY' => [
            'sometimes',
            function ($attribute, $value, $fail) use ($request) {
                if ($request->typeAccount != 1 && empty($value)) {
                    $fail('The '.$attribute.' field is required.');
                }
            },
        ],
        
        'patient_first_name' => 'required|string|max:100',
        'patient_last_name' => 'required|string|max:100',
        'patient_birthday' => 'nullable|date',
        'civil_status' => 'nullable|string|max:50',
        'phone_number' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'sex' => 'required|in:Male,Female',

        'primary_reason' => 'nullable|string',
        'weight' => 'nullable|numeric',
        'height' => 'nullable|numeric',
        'temperature' => 'nullable|numeric',
        'blood_pressure' => 'nullable|string',
        'heart_rate' => 'nullable|integer',
        'history_others' => 'nullable|string',
        'allergy_others' => 'nullable|string',

        'admission_type' => 'nullable|string|max:50',
        'admission_source' => 'nullable|string|max:100',
        'department_id' => 'required|exists:departments,department_id',
        'doctor_id' => 'required|exists:doctors,doctor_id',
        'room_id' => 'required|exists:rooms,room_id',
        'bed_id' => 'nullable|exists:beds,bed_id',
        'admission_notes' => 'nullable|string',

        'guarantor_name' => 'required|string|max:100',
        'guarantor_relationship' => 'required|string|max:50',
        'guarantor_email' => 'nullable|email|max:100',
    ]);

    $partnered = null;
    $subkeY = null;
    
    // Check if user is trying to connect to an existing account
    if ($request->typeAccount != 1) {
        // Using an existing subkey for connected accounts
        $subkeY = $request->subkeY;
        $partnered = 1;
        
        // Log for debugging
        Log::info('Creating partnered account with existing subkey', [
            'subkey' => $subkeY,
            'typeAccount' => $request->typeAccount
        ]);
    } else {
        // FIXED LOGIC: Directly find the highest subkey value in use
        // This uses a raw query to ensure we get the maximum numeric value
        $maxSubKey = DB::table('patients')
            ->whereNotNull('sub_key')
            ->where('sub_key', '!=', '')
            ->selectRaw('MAX(CAST(sub_key AS UNSIGNED)) as max_key')
            ->first();
            
        // If we found a valid maximum value, add 1 to it, otherwise start at 1
        $latestSubKey = $maxSubKey && isset($maxSubKey->max_key) ? (int)$maxSubKey->max_key : 0;
        $subkeY = $latestSubKey + 1;
        
        // Log for debugging - improved message
        Log::info('Creating new account with improved subkey logic', [
            'raw_max_subkey_query_result' => $maxSubKey,
            'parsed_subkey' => $latestSubKey,
            'new_subkey' => $subkeY,
            'typeAccount' => $request->typeAccount
        ]);
    }

    // Ensure the subkey is an integer to prevent any type issues
    $subkeY = intval($subkeY);

    $pwd = $data['patient_birthday']; // plain default password

    $patient = DB::transaction(function () use ($data, $pwd, $subkeY, $partnered, $request) {
        // Double-check if the subkey already exists right before creating the patient
        if (!$partnered) {
            // Count how many patients already use this subkey
            $existingCount = Patient::where('sub_key', $subkeY)->count();
            
            if ($existingCount > 0) {
                // If it exists, increment it again to ensure uniqueness
                // IMPROVED: Keep incrementing until we find an unused subkey
                do {
                    $subkeY++;
                    $exists = Patient::where('sub_key', $subkeY)->exists();
                } while ($exists);
                
                Log::warning('SubKey collision detected - incremented to next available', [
                    'original_subkey' => $subkeY - $existingCount,
                    'collisions_found' => $existingCount,
                    'final_subkey' => $subkeY
                ]);
            }
        }
        
        /* 1️⃣  CREATE PATIENT FIRST */
        $p = Patient::create([
            'patient_first_name' => $data['patient_first_name'],
            'patient_last_name'  => $data['patient_last_name'],
            'sex'                => $data['sex'],
            'patient_birthday'   => $data['patient_birthday'],
            'civil_status'       => $data['civil_status'],
            'phone_number'       => $data['phone_number'],
            'address'            => $data['address'],
            'password'           => $pwd, // hashed by mutator
            'status'             => 'active',
            'sub_key'            => $subkeY,
        ]);

        // Log the created patient with detailed subkey info
        Log::info('Patient created with proper subkey', [
            'patient_id' => $p->patient_id,
            'subkey' => $p->sub_key,
            'partnered' => $partnered
        ]);

        /* 2️⃣  Generate unique email after we know the patient_id */
        $base  = strtolower(substr($p->patient_first_name, 0, 1) . substr($p->patient_last_name, 0, 1));
        $email = "{$base}." . str_pad($p->patient_id, 5, '0', STR_PAD_LEFT) . '@patientcare.com';

        $p->update(['email' => $email]);

        /* 3️⃣  MEDICAL DETAILS */
        $p->medicalDetail()->create([
            'primary_reason'   => $data['primary_reason'],
            'weight'           => $data['weight'],
            'height'           => $data['height'],
            'temperature'      => $data['temperature'],
            'blood_pressure'   => $data['blood_pressure'],
            'heart_rate'       => $data['heart_rate'],
            'medical_history'  => json_encode([
                'hypertension'   => (bool) $request->history_hypertension,
                'heart_disease'  => (bool) $request->history_heart_disease,
                'copd'           => (bool) $request->history_copd,
                'diabetes'       => (bool) $request->history_diabetes,
                'asthma'         => (bool) $request->history_asthma,
                'kidney_disease' => (bool) $request->history_kidney_disease,
                'others'         => $data['history_others'],
            ]),
            'allergies' => json_encode([
                'penicillin'    => (bool) $request->allergy_penicillin,
                'nsaids'        => (bool) $request->allergy_nsaids,
                'contrast_dye'  => (bool) $request->allergy_contrast_dye,
                'sulfa'         => (bool) $request->allergy_sulfa,
                'latex'         => (bool) $request->allergy_latex,
                'none'          => (bool) $request->allergy_none,
                'others'        => $data['allergy_others'],
            ]),
        ]);

        /* 4️⃣  ADMISSION */
        $room = Room::findOrFail($data['room_id']);
        $bed  = $data['bed_id'] ? Bed::findOrFail($data['bed_id']) : null;

        $admission = $p->admissionDetail()->create([
            'admission_date'   => now(),
            'department_id'    => $data['department_id'],
            'doctor_id'        => $data['doctor_id'],
            'room_number'      => $room->room_number,
            'bed_number'       => $bed ? $bed->bed_number : '',
            'admission_notes'  => $data['admission_notes'],
        ]);

        if ($bed) {
            $bed->update(['patient_id' => $p->patient_id, 'status' => 'occupied']);
        }

        /* 5️⃣  BILLING INFORMATION */
        $p->billingInformation()->create([
            'guarantor_name'        => $data['guarantor_name'],
            'guarantor_relationship'=> $data['guarantor_relationship'],
            'guarantor_email'       => $data['guarantor_email'] ?? null,
            'payment_status'        => 'pending',
        ]);

        /* 6️⃣  USER ACCOUNT */
        $p->user()->create([
            'username'      => Str::before($email, '@'),
            'email'         => $email,
            'password'      => $pwd,
            'role'          => 'patient',
            'department_id' => $data['department_id'],
            'room_id'       => $data['room_id'],
            'bed_id'        => $data['bed_id'] ?? null,
            'doctor_id'     => $data['doctor_id'],
            'partnered'     => $partnered,
        ]);

        // Log the admission action
        \App\Helpers\UserAuditHelper::log(
            'admit',
            'Admission',
            "Admitted patient {$p->patient_first_name} {$p->patient_last_name} to Room {$room->room_number}" . ($bed ? " and Bed {$bed->bed_number}" : ""),
            [
                'affected_table' => 'patients',
                'affected_record_id' => $p->patient_id,
                'patient_id' => $p->patient_id,
                'patient_name' => "{$p->patient_first_name} {$p->patient_last_name}",
            ]
        );

        return $p;
    });

    // Send email with credentials if guarantor email is provided
    if (!$partnered && isset($data['guarantor_email']) && $data['guarantor_email']) {
        try {
            $patientName = $patient->patient_first_name . ' ' . $patient->patient_last_name;
            Mail::to($data['guarantor_email'])->send(new PatientCredentials($patientName, $patient->email, $pwd));
            
            Log::info('Patient credentials email sent', [
                'patient_id' => $patient->patient_id,
                'guarantor_email' => $data['guarantor_email']
            ]);
            
            // Add a success message specifically for the email
            $emailSent = true;
        } catch (\Exception $e) {
            Log::error('Failed to send patient credentials email', [
                'patient_id' => $patient->patient_id,
                'error' => $e->getMessage()
            ]);
            $emailSent = false;
        }
    }

    if ($partnered) {
        return redirect()
            ->route('admission.patients.show', $patient->patient_id)
            ->with([
                'success' => 'Account created, please use your old credentials to login.',
            ]);
    }

    return redirect()
        ->route('admission.patients.show', $patient->patient_id)
        ->with([
            'generatedEmail' => $patient->email,
            'plainPassword'  => $pwd,
            'success'        => 'Patient admitted successfully.' . 
                (isset($emailSent) ? ($emailSent 
                    ? ' Login credentials have been emailed.'
                    : ' Failed to send login credentials email.') 
                : ''),
        ]);
}

    public function index(Request $request)
    {
        $query = $request->input('q');
        $status = $request->input('status');

        $patients = \App\Models\Patient::query()
            // Join with admission_details to get latest admission_date
            ->leftJoin('admission_details', 'patients.patient_id', '=', 'admission_details.patient_id')
            ->select('patients.*', 'admission_details.admission_date')
            // Always show active first
            ->orderByRaw("CASE WHEN patients.status = 'active' THEN 0 ELSE 1 END")
            // Then by latest admission date
            ->orderByDesc('admission_details.admission_date')
            // Then by last name
            ->orderBy('patients.patient_last_name');

        if ($query) {
            $patients->where(function ($q2) use ($query) {
                $q2->where('patients.patient_first_name', 'like', '%' . $query . '%')
                   ->orWhere('patients.patient_last_name', 'like', '%' . $query . '%')
                   ->orWhere('patients.patient_id', 'like', '%' . $query . '%');
            });
        }

        if ($status) {
            $patients->where('patients.status', $status);
        }

        $patients = $patients->paginate(10)->appends(['q' => $query, 'status' => $status]);

        $statuses = ['active', 'finished'];
        return view('patients.index', compact('patients', 'statuses', 'status'));
    }

    public function getDoctorsByDepartment($departmentId)
    {
        $doctors = Doctor::all();
        return response()->json($doctors);
    }

    /**
     * GET /admission/departments/{department}/rooms
     */
    public function getRoomsByDepartment($departmentId)
    {
        // Fetch rooms with at least one available bed
        $rooms = Room::whereHas('beds', function ($query) {
            $query->where('status', 'available');
        })->get();

        return response()->json($rooms);
    }

    /**
     * GET /admission/rooms/{room}/beds
     */
    public function getBedsByRoom($roomId)
    {
        try {
            // Get the latest bed_id for each bed_number in this room
            $latestBedIds = DB::table('beds')
                ->select(DB::raw('MAX(bed_id) as bed_id'))
                ->where('room_id', $roomId)
                ->groupBy('bed_number')
                ->pluck('bed_id')
                ->toArray();
            
            // Get only available beds from the latest ones
            $beds = Bed::whereIn('bed_id', $latestBedIds)
                ->where('status', 'available')
                ->select('bed_id', 'bed_number', 'rate', 'status')
                ->orderBy('bed_number')
                ->get();

            return response()->json($beds);
        } catch (\Exception $e) {
            \Log::error('Error fetching beds', [
                'room_id' => $roomId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($patient_id)
    {
        // Fetch patient using patient_id
        $patient = Patient::findOrFail($patient_id);
        $patient->load(['medicalDetail', 'admissionDetail', 'billingInformation', 'bills.items']);

        // Pass the patient data to the view
        return view('patients.show', compact('patient'));
    }

    public function changeDoctor(Request $request, $patientId)
    {
        $patient = Patient::findOrFail($patientId);
        
        // Make sure patient is active
        if ($patient->status !== 'active') {
            return redirect()->back()->with('error', 'Cannot change doctor for a discharged patient.');
        }
        
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,doctor_id',
            'change_reason' => 'nullable|string|max:500',
        ]);
        
        // Get admission detail
        $admission = $patient->admissionDetail;
        if (!$admission) {
            return redirect()->back()->with('error', 'No admission details found for this patient.');
        }
        
        // Store old doctor for logging
        $oldDoctorId = $admission->doctor_id;
        $newDoctorId = $validated['doctor_id'];
        
        // Get doctor names for better logging
        $oldDoctor = Doctor::find($oldDoctorId);
        $newDoctor = Doctor::find($newDoctorId);
        $oldDoctorName = $oldDoctor ? $oldDoctor->doctor_name : 'Unknown';
        $newDoctorName = $newDoctor ? $newDoctor->doctor_name : 'Unknown';
        
        // Update doctor
        $admission->doctor_id = $newDoctorId;
        $admission->save();
        
        // Log the change using UserAuditHelper
        \App\Helpers\UserAuditHelper::log(
            'doctor_change',
            'Doctor Change',
            "Changed patient {$patient->patient_first_name} {$patient->patient_last_name}'s doctor from {$oldDoctorName} to {$newDoctorName}",
            [
                'affected_table' => 'admission_details',
                'affected_record_id' => $admission->admission_id,
                'patient_id' => $patient->patient_id,
                'patient_name' => "{$patient->patient_first_name} {$patient->patient_last_name}",
                'old_data' => ['doctor_id' => $oldDoctorId, 'doctor_name' => $oldDoctorName],
                'new_data' => ['doctor_id' => $newDoctorId, 'doctor_name' => $newDoctorName],
                'change_reason' => $validated['change_reason'] ?? null
            ]
        );
        
        return redirect()->back()->with('success', 'Doctor changed successfully.');
    }

    /**
     * Display the form to change a patient's room and bed
     */
    public function changeRoomBedForm($patient_id)
    {
        $patient = Patient::findOrFail($patient_id);
        $patient->load(['admissionDetail.department', 'admissionDetail.doctor']);
        
        // Check if patient is active
        if ($patient->status !== 'active') {
            return redirect()->route('admission.patients.show', $patient_id)
                ->with('error', 'Cannot change room/bed for a non-active patient.');
        }
        
        // Get all rooms with available beds - changed to a simpler query
        $availableRooms = Room::whereHas('beds', function($query) {
            $query->where('status', 'available');
        })
        ->with(['beds' => function($query) {
            $query->where('status', 'available')
                ->orderBy('bed_number');
        }])
        ->orderBy('room_number')
        ->get();
        
        // Log available rooms for debugging
        \Illuminate\Support\Facades\Log::info('Available Rooms Query Result:', [
            'patient_id' => $patient_id,
            'rooms_count' => $availableRooms->count(),
            'rooms' => $availableRooms->map(function($room) {
                return [
                    'room_id' => $room->room_id,
                    'room_number' => $room->room_number,
                    'available_beds_count' => $room->beds->count(),
                    'available_beds' => $room->beds->map(function($bed) {
                        return [
                            'bed_id' => $bed->bed_id,
                            'bed_number' => $bed->bed_number,
                            'status' => $bed->status
                        ];
                    })->toArray()
                ];
            })->toArray()
        ]);
        
        // Get current room and bed information for display
        $currentRoom = $patient->admissionDetail ? Room::where('room_number', $patient->admissionDetail->room_number)->first() : null;
        $currentBed = $patient->admissionDetail ? $patient->admissionDetail->bed_number : null;
        
        // Log current room/bed information
        \Illuminate\Support\Facades\Log::info('Current Patient Room/Bed:', [
            'patient_id' => $patient_id,
            'patient_name' => $patient->patient_first_name . ' ' . $patient->patient_last_name,
            'admission_detail_exists' => (bool)$patient->admissionDetail,
            'current_room' => $currentRoom ? [
                'room_id' => $currentRoom->room_id,
                'room_number' => $currentRoom->room_number
            ] : null,
            'current_bed_number' => $currentBed
        ]);
        
        return view('patients.change-room-bed', compact('patient', 'availableRooms', 'currentRoom', 'currentBed'));
    }

    /**
     * Process the room/bed change
     */
    public function changeRoomAndBed(Request $request, $patient_id)
    {
        $patient = Patient::findOrFail($patient_id);
        
        // Validate input
        $validated = $request->validate([
            'bed_id' => 'required|exists:beds,bed_id',
            'change_reason' => 'nullable|string|max:500',
        ]);
        
        // Check if patient is active
        if ($patient->status !== 'active') {
            return redirect()->route('admission.patients.show', $patient_id)
                ->with('error', 'Cannot change room/bed for a discharged patient.');
        }
        
        // Get the new bed
        $newBed = Bed::findOrFail($validated['bed_id']);
        
        // Get the new room
        $newRoom = $newBed->room;
        
        // Get current admission details
        $admission = $patient->admissionDetail;
        if (!$admission) {
            return redirect()->back()->with('error', 'No admission details found for this patient.');
        }
        
        // Store old room/bed for logging
        $oldRoomNumber = $admission->room_number;
        $oldBedNumber = $admission->bed_number;
        
        // Find the current bed if it exists and release it
        if ($oldBedNumber) {
            $currentBed = Bed::where('bed_number', $oldBedNumber)
                ->where('patient_id', $patient->patient_id)
                ->first();
                
            if ($currentBed) {
                $currentBed->releaseBed(); // This method handles creating a new bed record with status=available
            }
        }
        
        // Update patient's admission details
        $admission->room_number = $newRoom->room_number;
        $admission->bed_number = $newBed->bed_number;
        $admission->save();
        
        // Update the new bed status to occupied
        $newBed->patient_id = $patient->patient_id;
        $newBed->status = 'occupied';
        $newBed->save();
        
        // Update user record if it exists
        if ($patient->user) {
            $patient->user->update([
                'room_id' => $newRoom->room_id,
                'bed_id' => $newBed->bed_id
            ]);
        }
        
        // Log the room/bed change
        \App\Helpers\UserAuditHelper::log(
            'room_change',
            'Room Change',
            "Changed patient {$patient->patient_first_name} {$patient->patient_last_name}'s room/bed from Room {$oldRoomNumber} Bed {$oldBedNumber} to Room {$newRoom->room_number} Bed {$newBed->bed_number}",
            [
                'affected_table' => 'admission_details',
                'affected_record_id' => $admission->admission_id,
                'patient_id' => $patient->patient_id,
                'patient_name' => "{$patient->patient_first_name} {$patient->patient_last_name}",
                'change_reason' => $validated['change_reason'] ?? null
            ]
        );
        
        return redirect()->route('admission.patients.show', $patient->patient_id)
            ->with('success', "Room and bed changed successfully to Room {$newRoom->room_number}, Bed {$newBed->bed_number}");
    }

    // DELETE ============================================================
    public function destroy($patient_id)
    {
        $patient = Patient::find($patient_id);

        if (!$patient) {
            return redirect()->route('admission.patients.index')
                ->with('error', 'Patient not found.');
        }

        try {
            DB::transaction(function () use ($patient) {
                // Delete prescription items and prescriptions
                $prescriptionIds = \App\Models\Prescription::where('patient_id', $patient->patient_id)->pluck('prescription_id');
                if ($prescriptionIds->count()) {
                    \App\Models\PrescriptionItem::whereIn('prescription_id', $prescriptionIds)->delete();
                    \App\Models\Prescription::whereIn('prescription_id', $prescriptionIds)->delete();
                }

                // Delete pharmacy charge items and charges
                $pharmacyChargeIds = \App\Models\PharmacyCharge::where('patient_id', $patient->patient_id)->pluck('id');
                if ($pharmacyChargeIds->count()) {
                    \App\Models\PharmacyChargeItem::whereIn('charge_id', $pharmacyChargeIds)->delete();
                    \App\Models\PharmacyCharge::whereIn('id', $pharmacyChargeIds)->delete();
                }

                // Delete service assignments for this patient
                \App\Models\ServiceAssignment::where('patient_id', $patient->patient_id)->delete();

                // Delete disputes related to this patient (if you have disputes on other models)
                \App\Models\Dispute::where('patient_id', $patient->patient_id)->delete();

                // Delete other related records
                $patient->medicalDetail()?->delete();
                $patient->admissionDetail()?->delete();
                $patient->billingInformation()?->delete();
                $patient->bills()?->delete();
                $patient->user()?->delete();

                // Release any assigned beds
                \App\Models\Bed::where('patient_id', $patient->patient_id)
                    ->update(['patient_id' => null, 'status' => 'available']);


            // Log the deletion of the patient and related data
            \App\Helpers\UserAuditHelper::log(
                'delete',
                'Patient Management',
                "Deleted patient {$patient->patient_first_name} {$patient->patient_last_name} and all related data.",
                [
                    'affected_table' => 'patients',
                    'affected_record_id' => $patient->patient_id,
                    'patient_id' => $patient->patient_id,
                    'patient_name' => "{$patient->patient_first_name} {$patient->patient_last_name}",
                ]
            );

                // Finally delete the patient
                $patient->delete();
            });

            
            return redirect()->route('admission.patients.index')
                ->with('success', 'Patient and all related data removed. Assigned bed(s) freed.');

        } catch (\Exception $e) {
            \Log::error('Failed to delete patient', [
                'patient_id' => $patient_id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('admission.patients.show', $patient_id)
                ->with('error', 'Failed to delete patient. Please try again or contact support.');
        }
    }
}
