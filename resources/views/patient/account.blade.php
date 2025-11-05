@extends('layouts.patients')

@section('content')

 @php
    use App\Models\User;

    $checkPas = User::where('patient_id', $patient->patient_id)->first();

    $none = "";
    if($checkPas->partnered == 1){
       $none = "none";
    }
    @endphp
<div class="mx-auto" style="max-width:950px">

    <div class="alert alert-warning">
    <i class="fa-solid fa-circle-info me-2"></i>
    <strong>Important!</strong> Always Change Your Password for First Time Use.
  </div>

    {{-- —— My Profile ——————————————————————————————— --}}
    <div class="card shadow-sm">
        <div class="card-body px-5 py-4">

            <h4 class="mb-4 fw-bold text-primary">My Profile</h4>
      <form id="profile-form" method="POST" action="{{ route('patient.account.update') }}" enctype="multipart/form-data">
  @csrf @method('PATCH')

  {{-- Profile Photo Section --}}
  <div class="row mb-4">
    <div class="col-12 text-center">
      <div class="position-relative d-inline-block">
        <img id="profilePreview" 
             src="{{ $patient->profile_photo ? asset('storage/patient/images/'.$patient->profile_photo) : asset('images/default-avatar.png') }}" 
             alt="Profile Photo" 
             class="rounded-circle border border-3 border-primary"
             style="width: 150px; height: 150px; object-fit: cover;"
             onerror="this.src='{{ asset('images/default-avatar.png') }}'">
        <label for="profile_photo" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2" style="cursor: pointer;">
          <i class="fa fa-camera"></i>
        </label>
      </div>
      <input type="file" 
             name="profile_photo" 
             id="profile_photo" 
             accept="image/*" 
             class="d-none"
             onchange="previewImage(event)">
      <p class="text-muted small mt-2">Click camera icon to change photo</p>
    </div>
  </div>

  {{-- Username Field --}}
  <div class="row g-3 mb-3">
    <div class="col-md-12">
      <label class="form-label">Username</label>
      <input type="text" name="username"
             value="{{ old('username', $user->username) }}"
             class="form-control" required>
      <small class="text-muted">This is your login username</small>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label class="form-label">Last Name</label>
      <input type="text" name="patient_last_name"
             value="{{ old('patient_last_name', $patient->patient_last_name) }}"
             class="form-control" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">First Name</label>
      <input type="text" name="patient_first_name"
             value="{{ old('patient_first_name', $patient->patient_first_name) }}"
             class="form-control" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Middle Initial</label>
      <input type="text" name="middle_initial"
             value="{{ old('middle_initial', $patient->middle_initial) }}"
             maxlength="1" class="form-control">
    </div>

    <div class="col-md-2">
      <label class="form-label">Sex</label>
      <select name="sex" class="form-select">
        <option value="">—</option>
        <option value="male"   @selected(old('sex', strtolower($patient->sex ?? ''))=='male')>Male</option>
        <option value="female" @selected(old('sex', strtolower($patient->sex ?? ''))=='female')>Female</option>
        <option value="other"  @selected(old('sex', strtolower($patient->sex ?? ''))=='other')>Other</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Birthday</label>
      <input type="date" name="patient_birthday"
             value="{{ old('patient_birthday', optional($patient->patient_birthday)->format('Y-m-d')) }}"
             class="form-control">
    </div>

    <div class="col-md-3">
      <label class="form-label">Civil Status</label>
      <select name="civil_status" class="form-select">
        <option value="">—</option>
        @foreach(['single','married','widowed','divorced'] as $status)
          <option value="{{ $status }}"
            @selected(old('civil_status', $patient->civil_status)==$status)>
            {{ ucfirst($status) }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Contact #</label>
      <input type="text" name="phone_number"
             value="{{ old('phone_number', $patient->phone_number) }}"
             class="form-control">
    </div>
  </div>

  <button type="submit" class="btn btn-primary px-4">Save Changes</button>
</form>


        </div>
    </div>
   
    {{-- —— Change Password ——————————————————————————— --}}
    <div style="display: {{$none}}" class="card shadow-sm mt-5">
        <div class="card-body px-5 py-4">
            <h4 class="mb-4 fw-bold text-primary">Change Password</h4>

            <form method="POST" action="{{ route('patient.account.password') }}" id="passwordForm">
                @csrf @method('PATCH')

                <div class="row g-3 mb-3">
                    {{-- Current Password --}}
                    <div class="col-md-4">
                        <label class="form-label">Current Password</label>
                        <div class="input-group">
                            <input type="password" name="current_password" class="form-control" required id="currentPassword">
                            <span class="input-group-text">
                                <i class="fa fa-eye-slash" id="toggleCurrent" style="cursor: pointer"></i>
                            </span>
                        </div>
                    </div>

                    {{-- New Password --}}
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" required minlength="8" id="newPassword">
                            <span class="input-group-text">
                                <i class="fa fa-eye-slash" id="toggleNew" style="cursor: pointer"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="col-md-4">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" class="form-control" required id="confirmPassword">
                            <span class="input-group-text">
                                <i class="fa fa-eye-slash" id="toggleConfirm" style="cursor: pointer"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4">Save New Password</button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<!-- Add SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Check for success message from Laravel session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif

    // Image preview function
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    // Password visibility toggle
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }

    // Add click events for all toggle buttons
    document.getElementById('toggleCurrent').addEventListener('click', () => togglePassword('currentPassword', 'toggleCurrent'));
    document.getElementById('toggleNew').addEventListener('click', () => togglePassword('newPassword', 'toggleNew'));
    document.getElementById('toggleConfirm').addEventListener('click', () => togglePassword('confirmPassword', 'toggleConfirm'));

    // Form submission handling
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const currentPassword = document.getElementById('currentPassword').value;

        // Check if passwords match
        if (newPassword !== confirmPassword) {
            Swal.fire({
                icon: 'error',
                title: 'Passwords do not match!',
                text: 'Please make sure your new password and confirmation match.',
            });
            return;
        }

        // Submit form using fetch
        fetch(this.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                current_password: currentPassword,
                password: newPassword,
                password_confirmation: confirmPassword,
                _method: 'PATCH'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                }).then(() => {
                    // Clear form
                    this.reset();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Current password is incorrect.',
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong! Please try again.',
            });
        });
    });
</script>
@endpush
