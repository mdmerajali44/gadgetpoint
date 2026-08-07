@extends('admin.layouts.app')

@section('title', 'Create Admin')

@section('page-title', 'Create New Admin')

@section('content')

<div class="profile-form">

    <h2>Create New Admin</h2>

    <form
        action="{{ route('admin.admins.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="profile-image">

            <img
                src="{{ asset('images/logo.jpg') }}"
                id="preview"
                alt="Admin Profile"
            >

            <input
                type="file"
                name="profile_image"
                id="imageUpload"
                accept="image/*"
            >

            @error('profile_image')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <div class="form-group">
            <label for="full_name">Full Name</label>

            <input
                type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name') }}"
                required
            >

            @error('full_name')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                required
            >

            @error('username')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>

            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                required
            >

            @error('phone')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="employee_id">Employee ID</label>

            <input
                type="text"
                id="employee_id"
                name="employee_id"
                value="{{ old('employee_id') }}"
                required
            >

            @error('employee_id')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                required
            >

            @error('password')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Confirm Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
            >
        </div>

        <div class="form-group">
            <label>Gender</label>

            <div class="radio-group">

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Male"
                        {{ old('gender', 'Male') === 'Male' ? 'checked' : '' }}
                    >
                    Male
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Female"
                        {{ old('gender') === 'Female' ? 'checked' : '' }}
                    >
                    Female
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Other"
                        {{ old('gender') === 'Other' ? 'checked' : '' }}
                    >
                    Other
                </label>

            </div>

            @error('gender')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="date_of_birth">
                Date of Birth
            </label>

            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth') }}"
            >

            @error('date_of_birth')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="joining_date">
                Joining Date
            </label>

            <input
                type="date"
                id="joining_date"
                name="joining_date"
                value="{{ old('joining_date') }}"
            >

            @error('joining_date')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="role">Role</label>

            <select
                id="role"
                name="role"
                required
            >
                <option value="">
                    Select Role
                </option>

                <option
                    value="Super Admin"
                    {{ old('role') === 'Super Admin' ? 'selected' : '' }}
                >
                    Super Admin
                </option>

                <option
                    value="Admin"
                    {{ old('role') === 'Admin' ? 'selected' : '' }}
                >
                    Admin
                </option>

                <option
                    value="Manager"
                    {{ old('role') === 'Manager' ? 'selected' : '' }}
                >
                    Manager
                </option>
            </select>

            @error('role')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>

            <select
                id="status"
                name="status"
                required
            >
                <option
                    value="Active"
                    {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}
                >
                    Active
                </option>

                <option
                    value="Inactive"
                    {{ old('status') === 'Inactive' ? 'selected' : '' }}
                >
                    Inactive
                </option>
            </select>

            @error('status')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>

            <textarea
                id="address"
                name="address"
            >{{ old('address') }}</textarea>

            @error('address')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="buttons">

            <button
                type="submit"
                class="save"
            >
                Create Admin
            </button>

            <button
                type="reset"
                class="reset"
            >
                Reset
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    const imageUpload = document.getElementById('imageUpload');
    const preview = document.getElementById('preview');

    if (imageUpload && preview) {
        imageUpload.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            preview.src = URL.createObjectURL(file);
        });
    }
</script>
@endpush