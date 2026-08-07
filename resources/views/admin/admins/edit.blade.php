@extends('admin.layouts.app')

@section('title', 'Edit Admin')

@section('page-title', 'Edit Admin Profile')

@section('content')

<div class="profile-form">

    <h2>Edit Admin Profile</h2>

    <form
        action="{{ route('admin.admins.update', $admin) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="profile-image">

            <img
                src="{{ $admin->profile_image
                    ? asset('uploads/admin/' . $admin->profile_image)
                    : asset('images/logo.jpg') }}"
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
                value="{{ old('full_name', $admin->full_name) }}"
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
                value="{{ old('username', $admin->username) }}"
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
                value="{{ old('email', $admin->email) }}"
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
                value="{{ old('phone', $admin->phone) }}"
                required
            >

            @error('phone')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="employee_id">
                Employee ID
            </label>

            <input
                type="text"
                id="employee_id"
                name="employee_id"
                value="{{ old('employee_id', $admin->employee_id) }}"
                required
            >

            @error('employee_id')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label>Gender</label>

            <div class="radio-group">

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Male"
                        {{ old('gender', $admin->gender) === 'Male' ? 'checked' : '' }}
                    >
                    Male
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Female"
                        {{ old('gender', $admin->gender) === 'Female' ? 'checked' : '' }}
                    >
                    Female
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Other"
                        {{ old('gender', $admin->gender) === 'Other' ? 'checked' : '' }}
                    >
                    Other
                </label>

            </div>
        </div>

        <div class="form-group">
            <label for="date_of_birth">
                Date of Birth
            </label>

            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old(
                    'date_of_birth',
                    optional($admin->date_of_birth)->format('Y-m-d')
                ) }}"
            >
        </div>

        <div class="form-group">
            <label for="joining_date">
                Joining Date
            </label>

            <input
                type="date"
                id="joining_date"
                name="joining_date"
                value="{{ old(
                    'joining_date',
                    optional($admin->joining_date)->format('Y-m-d')
                ) }}"
            >
        </div>

        <div class="form-group">
            <label for="role">Role</label>

            <select
                id="role"
                name="role"
                required
            >
                <option
                    value="Super Admin"
                    {{ old('role', $admin->role) === 'Super Admin' ? 'selected' : '' }}
                >
                    Super Admin
                </option>

                <option
                    value="Admin"
                    {{ old('role', $admin->role) === 'Admin' ? 'selected' : '' }}
                >
                    Admin
                </option>

                <option
                    value="Manager"
                    {{ old('role', $admin->role) === 'Manager' ? 'selected' : '' }}
                >
                    Manager
                </option>
            </select>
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
                    {{ old('status', $admin->status) === 'Active' ? 'selected' : '' }}
                >
                    Active
                </option>

                <option
                    value="Inactive"
                    {{ old('status', $admin->status) === 'Inactive' ? 'selected' : '' }}
                >
                    Inactive
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="address">Address</label>

            <textarea
                id="address"
                name="address"
            >{{ old('address', $admin->address) }}</textarea>
        </div>

        <div class="buttons">

            <button
                type="submit"
                class="save"
            >
                Update Admin
            </button>

            <a href="{{ route('admin.admins.index') }}">
                <button
                    type="button"
                    class="reset"
                >
                    Cancel
                </button>
            </a>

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