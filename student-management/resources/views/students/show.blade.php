@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Student Details</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">ID:</div>
                    <div class="col-sm-8">{{ $student->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Name:</div>
                    <div class="col-sm-8">{{ $student->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Gender:</div>
                    <div class="col-sm-8">{{ $student->gender }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Email:</div>
                    <div class="col-sm-8">{{ $student->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Phone:</div>
                    <div class="col-sm-8">{{ $student->phone }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Created At:</div>
                    <div class="col-sm-8">{{ $student->created_at->format('M d, Y H:i') }}</div>
                </div>
                <div class="row">
                    <div class="col-sm-4 fw-bold">Updated At:</div>
                    <div class="col-sm-8">{{ $student->updated_at->format('M d, Y H:i') }}</div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('students.index') }}" class="btn btn-secondary me-md-2">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning me-md-2">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection