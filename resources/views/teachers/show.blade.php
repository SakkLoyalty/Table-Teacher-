@extends('teachers.layout')

@section('title', 'Teacher Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge"></i> Teacher Details</h2>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>
</div>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-fill"></i> {{ $teacher->full_name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-hash"></i> Teacher ID:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->tid }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-person"></i> Full Name:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->full_name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-gender-ambiguous"></i> Gender:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($teacher->gender == 'Male')
                            <span class="badge bg-info"><i class="bi bi-gender-male"></i> Male</span>
                        @elseif($teacher->gender == 'Female')
                            <span class="badge bg-danger"><i class="bi bi-gender-female"></i> Female</span>
                        @else
                            <span class="badge bg-secondary">Other</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-mortarboard"></i> Degree:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->degree }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-telephone"></i> Telephone:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->tel }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-calendar-plus"></i> Created At:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->created_at->format('F d, Y - H:i:s') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-calendar-check"></i> Updated At:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->updated_at->format('F d, Y - H:i:s') }}
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('teachers.edit', $teacher->tid) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('teachers.destroy', $teacher->tid) }}" 
                          method="POST" 
                          style="display: inline;"
                          onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
