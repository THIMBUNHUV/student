@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-6">
            <i class="fas fa-users me-2"></i>Student Management
        </h1>
        <p class="text-muted">Manage all student records in one place</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-home"></i> Home
        </a>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Student
        </a>
    </div>
</div>

<!-- Search Card -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fas fa-search me-2"></i>Search Students
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('students.index') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Search by name, email, phone, or gender..." 
                               value="{{ $search ?? '' }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Search
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-refresh me-1"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Student List
            @if($search)
                <span class="badge bg-primary ms-2">Search Results</span>
            @endif
        </h5>
        <span class="badge bg-success fs-6">
            Total: {{ $students->count() }} student(s)
        </span>
    </div>
    <div class="card-body">
        @if($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td><strong>#{{ $student->id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-primary text-white me-3">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    {{ $student->name }}
                                </div>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($student->gender == 'Male') bg-primary
                                    @elseif($student->gender == 'Female') bg-pink
                                    @else bg-secondary @endif">
                                    {{ $student->gender }}
                                </span>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('students.show', $student->id) }}" 
                                       class="btn btn-info btn-sm" 
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('students.edit', $student->id) }}" 
                                       class="btn btn-warning btn-sm" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('students.destroy', $student->id) }}" 
                                          method="POST" 
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger btn-sm" 
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete {{ $student->name }}?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($search && $students->count() > 0)
            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle me-2"></i>
                Found {{ $students->count() }} student(s) matching "{{ $search }}"
            </div>
            @endif

        @else
            <div class="text-center py-5">
                @if($search)
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>No students found</h4>
                    <p class="text-muted">No students found matching "{{ $search }}"</p>
                    <a href="{{ route('students.index') }}" class="btn btn-primary me-2">
                        <i class="fas fa-list"></i> View All Students
                    </a>
                @else
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h4>No students found</h4>
                    <p class="text-muted">Get started by adding your first student.</p>
                    <a href="{{ route('students.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Student
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
.bg-pink {
    background-color: #e83e8c !important;
}
.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}
.btn-group .btn {
    border-radius: 5px;
    margin: 0 2px;
}
</style>
@endsection