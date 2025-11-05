{{-- resources/views/patients/create.blade.php --}}
@extends('layouts.admission')

@section('content')

  <div>
      <div class="col">
        <h4 class="fw-bold">🆕 New Patient Admission</h4>
        <p class="text-muted">Always double check the information you will put it to avoid problems later.</p>
      </div>

      <div class="">
        <form method="POST" action="{{ route('admission.patients.store') }}" novalidate>
          {{-- resources/views/patients/_form.blade.php --}}
          @include('patients._form')

          {{-- make guarantor email block visually stand out --}}
          <style>
            .guarantor-email {
              border: 2px solid #0d6efd; /* bootstrap primary blue */
              border-radius: .5rem;
              padding: .5rem;
              background: rgba(13,110,253,0.03);
              box-shadow: 0 4px 10px rgba(13,110,253,0.06);
              transition: box-shadow .15s ease, transform .06s ease;
            }
            .guarantor-email .input-group-text {
              background: rgba(13,110,253,0.08);
              color: #0d6efd;
              border: none;
            }
            .guarantor-email .form-control {
              border: none;
              background: transparent;
              box-shadow: none;
            }
            .guarantor-email .form-control:focus {
              outline: none;
              box-shadow: 0 0 0 .25rem rgba(13,110,253,0.15);
              border-radius: .25rem;
            }
            .guarantor-email .form-text { color: #0d6efd; }
          </style>

          <div class="mb-3 guarantor-email">
            <label for="guarantor_email" class="form-label">Mail Credentials</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input 
                    type="email" 
                    class="form-control @error('guarantor_email') is-invalid @enderror" 
                    id="guarantor_email" 
                    name="guarantor_email" 
                    value="{{ old('guarantor_email') }}" 
                    placeholder="email@example.com">
            </div>
            <div class="form-text">
                <i class="fas fa-info-circle"></i> patient login credentials will be sent to this email address.
            </div>
            @error('guarantor_email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mt-4 text-end">
            <a href="{{ route('admission.patients.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" id="submitAdmission" class="btn btn-success">Save</button>
          </div>
        </form>

        {{-- Add SweetAlert2 and confirmation script --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
          const form = document.querySelector('form[action="{{ route('admission.patients.store') }}"]');
          if (!form) return;

          const submitBtn = document.getElementById('submitAdmission');

          form.addEventListener('submit', function (e) {
            e.preventDefault();

            // simple confirmation alert
            Swal.fire({
              title: 'Are you sure?',
              text: 'Do you want to admit this patient?',
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: 'Yes, proceed',
              cancelButtonText: 'No, cancel',
              focusConfirm: false
            }).then((result) => {
              if (result.isConfirmed) {
                // prevent duplicate submits
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Processing…';
                form.submit();
              }
            });
          });
        });
        </script>
      </div>
  </div>

@endsection
