<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\AdmissionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\UserCredentialsMail;

class AdminUsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = $request->input('q');
        $role = $request->input('role');
        $users = User::query();

        // Exclude patients
        $users->where('role', '!=', 'patient');

        if ($query) {
            $users->where(function ($q) use ($query) {
                $q->where('username', 'like', '%' . $query . '%')
                  ->orWhere('email', 'like', '%' . $query . '%');
            });
        }

        if ($role) {
            $users->where('role', $role);
        }

        $users = $users->paginate(9)->appends(['q' => $query, 'role' => $role]);
        $roles = ['admin', 'doctor', 'admission', 'billing', 'pharmacy', 'laboratory', 'operating_room'];
        return view('admin.users.index', compact('users', 'roles', 'role'));
    }

    public function create()
    {
        $roles = [
            'admission',
            'pharmacy',
            'doctor',
            'laboratory',
            'operating_room',
            'billing',
            // 'nurse',
        ];

        $departments = \App\Models\Department::orderBy('department_name')->get();
        $rooms       = \App\Models\Room::where('status', 'available')->orderBy('room_number')->get();
        $beds        = \App\Models\Bed::where('status', 'available')->orderBy('bed_number')->get();
        return view('admin.users.create', compact('roles', 'departments', 'rooms', 'beds'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username'      => 'required|string|max:100|unique:users,username',
            'email'         => 'required|email|unique:users,email',
            'role'          => 'required|in:admin,patient,doctor,admission,billing,hospital_services,pharmacy,laboratory,operating_room,nurse',
            'rate'          => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,department_id',
        ]);

        // Generate random password
        $generatedPassword = Str::random(10);
        $data['password'] = Hash::make($generatedPassword);

        $user = User::create([
            'username'    => $data['username'],
            'email'       => $data['email'],
            'role'        => $data['role'],
            'password'    => $data['password'],
        ]);

        if ($data['role'] === 'doctor') {
            $doctor = Doctor::updateOrCreate(
                ['user_id' => $user->user_id],
                [
                    'doctor_name'           => $data['username'],
                    'department_id'         => $data['department_id'],
                    'rate'                  => $data['rate'],
                ]
            );
            $user->update(['doctor_id' => $doctor->doctor_id]);
        }

        // Send email with generated password using Mailable
        Mail::to($user->email)->send(new UserCredentialsMail($user->username, $user->email, $generatedPassword));

        return redirect()->route('admin.users.index')->with('success', 'User created successfully and credentials sent via email.');
    }

    public function edit(User $user)
    {
        $roles = ['doctor', 'admission', 'billing', 'pharmacy', 'laboratory', 'operating_room', 'patient'];
        $departments = \App\Models\Department::orderBy('department_name')->get();
        return view('admin.users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => 'required|string|max:100|unique:users,username,' . $user->user_id . ',user_id',
            'email'    => 'required|email|unique:users,email,' . $user->user_id . ',user_id',
            'role'     => 'required|in:admin,patient,doctor,admission,billing,pharmacy,laboratory,operating_room,nurse',
            'password' => 'nullable|string|min:8|confirmed',
            'rate'     => 'required_if:role,doctor|nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,department_id',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update([
            'username' => $data['username'],
            'email'    => $data['email'],
            'role'     => $data['role'],
            'password' => $data['password'] ?? $user->password,
        ]);

        if ($data['role'] === 'doctor') {
            $doctorData = [
                'doctor_name' => $data['username'],
            ];
            if (!empty($data['department_id'])) {
                $doctorData['department_id'] = $data['department_id'];
            }
            if (isset($data['rate']) && $data['rate'] !== null && $data['rate'] !== '') {
                $doctorData['rate'] = $data['rate'];
            }

            // Only update/create if there's data to change
            if (count($doctorData) > 1) {  // More than just doctor_name
                $doctor = Doctor::updateOrCreate(
                    ['user_id' => $user->user_id],
                    $doctorData
                );
                $user->update(['doctor_id' => $doctor->doctor_id]);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Check if user is a doctor and has patients assigned
        if ($user->role === 'doctor' && $user->doctor_id) {
            $hasAssignedPatients = AdmissionDetail::where('doctor_id', $user->doctor_id)->exists();
            
            if ($hasAssignedPatients) {
                return back()->with('error', 'Cannot delete doctor. They have patients assigned to them.');
            }
        }
        
        // Delete associated doctor record if exists
        if ($user->doctor) {
            $user->doctor->delete();
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}
