@extends('layouts.pharmacy')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="fa-solid fa-clipboard-list me-2"></i> Medication Inventory</h2>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        This page displays all available medications with their pricing and prescription requirements.
    </div>

    <!-- OTC Medications -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success bg-opacity-10">
            <h4 class="card-title mb-0">
                <i class="fas fa-pills me-2"></i> Over-the-Counter Medications
                <span class="badge bg-success ms-2">{{ $otcMeds->count() }} items</span>
            </h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Medication Name</th>
                            <th>Description</th>
                            <th class="text-end">Price</th>
                            {{-- <th class="text-center">Available Stock</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($otcMeds as $med)
                        <tr>
                            <td>{{ $med->service_id }}</td>
                            <td>{{ $med->service_name }}</td>
                            <td>{{ $med->description ?? 'No description available' }}</td>
                            <td class="text-end">₱{{ number_format($med->price, 2) }}</td>
                            {{-- <td class="text-center">
                                @if($med->quantity > 10)
                                    <span class="badge bg-success">{{ $med->quantity ?? 'N/A' }}</span>
                                @elseif($med->quantity > 0)
                                    <span class="badge bg-warning">{{ $med->quantity ?? 'N/A' }}</span>
                                @else
                                    <span class="badge bg-danger">Out of stock</span>
                                @endif
                            </td> --}}
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No OTC medications available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Prescription Medications -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary bg-opacity-10">
            <h4 class="card-title mb-0">
                <i class="fas fa-prescription me-2"></i> Prescription Medications
                <span class="badge bg-primary ms-2">{{ $prescriptionMeds->count() }} items</span>
            </h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Medication Name</th>
                            <th>Description</th>
                            <th class="text-end">Price</th>
                            {{-- <th class="text-center">Available Stock</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prescriptionMeds as $med)
                        <tr>
                            <td>{{ $med->service_id }}</td>
                            <td>{{ $med->service_name }}</td>
                            <td>{{ $med->description ?? 'No description available' }}</td>
                            <td class="text-end">₱{{ number_format($med->price, 2) }}</td>
                            {{-- <td class="text-center">
                                @if($med->quantity > 10)
                                    <span class="badge bg-success">{{ $med->quantity ?? 'N/A' }}</span>
                                @elseif($med->quantity > 0)
                                    <span class="badge bg-warning">{{ $med->quantity ?? 'N/A' }}</span>
                                @else
                                    <span class="badge bg-danger">Out of stock</span>
                                @endif
                            </td> --}}
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No prescription medications available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table td, .table th {
        vertical-align: middle;
    }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add any JavaScript functionality here if needed
    });
</script>
@endpush
@endsection
