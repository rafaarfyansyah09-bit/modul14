
@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <form action="{{ route('employees.update', ['employee' => $employee->id]) }}"
        method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 col-xl-6 border">
                <div class="mb-3 text-center">
                    <i class="bi-person-gear fs-1"></i>
                    <h4>Edit Employee</h4>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="firstName" class="form-label">First Name</label>
                        <input type="text" name="firstName" id="firstName"
                            class="form-control @error('firstName') is-invalid @enderror"
                            value="{{ old('firstName', $employee->firstname) }}">
                        @error('firstName')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="lastName" class="form-label">Last Name</label>
                        <input type="text" name="lastName" id="lastName"
                            class="form-control @error('lastName') is-invalid @enderror"
                            value="{{ old('lastName', $employee->lastname) }}">
                        @error('lastName')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $employee->email) }}">
                        @error('email')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="age" class="form-label">Age</label>
                        <input type="text" name="age" id="age"
                            class="form-control @error('age') is-invalid @enderror"
                            value="{{ old('age', $employee->age) }}">
                        @error('age')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="position" class="form-label">Position</label>
                        <select name="position" id="position" class="form-select">
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                    {{ $position->code.' - '.$position->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="cv" class="form-label">Upload CV (PDF)</label>
                        <input type="file" name="cv" id="cv"
                            class="form-control @error('cv') is-invalid @enderror"
                            accept=".pdf">
                        @error('cv')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror

                        @if ($employee->original_filename)
                            <small class="text-muted">
                                CV saat ini: {{ $employee->original_filename }}
                            </small>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 d-grid">
                        <button type="submit" class="btn btn-primary btn-lg mt-3">
                            <i class="bi-save me-2"></i> Save
                        </button>
                    </div>
                    <div class="col-md-6 d-grid">
                        <a href="{{ route('employees.index') }}"
                            class="btn btn-outline-dark btn-lg mt-3">
                            <i class="bi-arrow-left-circle me-2"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
