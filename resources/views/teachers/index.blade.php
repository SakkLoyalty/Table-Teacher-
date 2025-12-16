@extends('teachers.layout')

@section('title', 'Teachers List')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people-fill"></i> Teachers List</h2>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Teacher
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Degree</th>
                        <th>Telephone</th>
                        <th>Created At</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->tid }}</td>
                            <td>{{ $teacher->full_name }}</td>
                            <td>
                                @if($teacher->gender == 'Male')
                                    <span class="badge bg-info"><i class="bi bi-gender-male"></i> Male</span>
                                @elseif($teacher->gender == 'Female')
                                    <span class="badge bg-danger"><i class="bi bi-gender-female"></i> Female</span>
                                @else
                                    <span class="badge bg-secondary">Other</span>
                                @endif
                            </td>
                            <td>{{ $teacher->degree }}</td>
                            <td><i class="bi bi-telephone"></i> {{ $teacher->tel }}</td>
                            <td>{{ $teacher->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('teachers.show', $teacher->tid) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('teachers.edit', $teacher->tid) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('teachers.destroy', $teacher->tid) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this teacher?');"
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="bi bi-inbox"></i> No teachers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-3">
            {{ $teachers->links() }}
        </div>
    </div>
</div>
@endsection
