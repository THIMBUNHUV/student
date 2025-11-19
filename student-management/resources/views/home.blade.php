@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body text-center py-5">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-graduation-cap"></i>
                </h1>
                <h2 class="card-title">Welcome to Student Management System</h2>
                <p class="lead">Efficiently manage student information with our comprehensive system</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <div class="text-primary mb-3">
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <h5 class="card-title">Manage Students</h5>
                <p class="card-text">Add, view, edit, and delete student records with ease.</p>
                <a href="{{ route('students.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> View Students
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <div class="text-success mb-3">
                    <i class="fas fa-user-plus fa-3x"></i>
                </div>
                <h5 class="card-title">Add New Student</h5>
                <p class="card-text">Quickly add new students to the system with our simple form.</p>
                <a href="{{ route('students.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Student
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <div class="text-info mb-3">
                    <i class="fas fa-chart-line fa-3x"></i>
                </div>
                <h5 class="card-title">System Overview</h5>
                <p class="card-text">Track and manage all student information in one place.</p>
                <div class="mt-3">
                    <span class="badge bg-primary fs-6">Total Students: {{ \App\Models\Student::count() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection