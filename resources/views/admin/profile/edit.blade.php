@extends('admin.layouts.app')

@section('title', 'Edit Profile')

@section('page-title', 'Edit Profile')

@section('content')

<div class="profile-form">

    <h2>Edit Profile</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('admin.profile.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- Profile Image --}}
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
                id="imageUpload"
                name="profile_image"
                accept="image/jpeg,image/png,image/webp"
            >

            @error('profile_image')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Full Name --}}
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

        {{-- Email --}}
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

        {{-- Phone --}}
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

        {{-- Username --}}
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

        {{-- Gender --}}
        <div class="form-group profile-form-wide">
            <label>Gender</label>

            <div class="radio-group">

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Male"
                        {{ old('gender', $admin->gender) === 'Male'
                            ? 'checked'
                            : '' }}
                        required
                    >
                    Male
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Female"
                        {{ old('gender', $admin->gender) === 'Female'
                            ? 'checked'
                            : '' }}
                    >
                    Female
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Other"
                        {{ old('gender', $admin->gender) === 'Other'
                            ? 'checked'
                            : '' }}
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

        {{-- Date of Birth --}}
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

            @error('date_of_birth')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        {{-- Address --}}
        <div class="form-group profile-form-wide">
            <label for="address">Address</label>

            <textarea
                id="address"
                name="address"
            >{{ old('address', $admin->address) }}</textarea>

            @error('address')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        {{-- Role --}}
        <div class="form-group">
            <label for="role">Role</label>

            @if(auth('admin')->user()->role === 'Super Admin')

                {{-- শুধু Super Admin Role edit করতে পারবে --}}
                <select
                    id="role"
                    name="role"
                    required
                >
                    <option
                        value="Super Admin"
                        {{ old('role', $admin->role) === 'Super Admin'
                            ? 'selected'
                            : '' }}
                    >
                        Super Admin
                    </option>

                    <option
                        value="Admin"
                        {{ old('role', $admin->role) === 'Admin'
                            ? 'selected'
                            : '' }}
                    >
                        Admin
                    </option>

                    <option
                        value="Manager"
                        {{ old('role', $admin->role) === 'Manager'
                            ? 'selected'
                            : '' }}
                    >
                        Manager
                    </option>
                </select>

                @error('role')
                    <small class="server-error">
                        {{ $message }}
                    </small>
                @enderror

            @else

                {{-- সাধারণ Admin/Manager Role শুধু দেখতে পারবে --}}
                <input
                    type="text"
                    id="role"
                    value="{{ $admin->role }}"
                    readonly
                    aria-readonly="true"
                >

                <small
                    style="
                        display: block;
                        margin-top: 6px;
                        color: #64748b;
                    "
                >
                    Only a Super Admin can change this role.
                </small>

            @endif
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="status">Status</label>

            @if(auth('admin')->user()->role === 'Super Admin')

                {{-- শুধু Super Admin Status পরিবর্তন করতে পারবে --}}
                <select
                    id="status"
                    name="status"
                    required
                >
                    <option
                        value="Active"
                        {{ old('status', $admin->status) === 'Active'
                            ? 'selected'
                            : '' }}
                    >
                        Active
                    </option>

                    <option
                        value="Inactive"
                        {{ old('status', $admin->status) === 'Inactive'
                            ? 'selected'
                            : '' }}
                    >
                        Inactive
                    </option>
                </select>

                @error('status')
                    <small class="server-error">
                        {{ $message }}
                    </small>
                @enderror

            @else

                {{-- Admin ও Manager শুধু Status দেখতে পারবে --}}
                <input
                    type="text"
                    id="status"
                    value="{{ $admin->status }}"
                    readonly
                    aria-readonly="true"
                >

                <small
                    style="
                        display: block;
                        margin-top: 6px;
                        color: #64748b;
                    "
                >
                    Only a Super Admin can change this status.
                </small>

            @endif
        </div>

        {{-- Buttons --}}
        <div class="buttons">

            <button
                type="submit"
                class="save"
            >
                Update Profile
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
document.addEventListener('DOMContentLoaded', function () {
    const imageUpload = document.getElementById('imageUpload');
    const preview = document.getElementById('preview');

    if (!imageUpload || !preview) {
        return;
    }

    imageUpload.addEventListener('change', function (event) {
        const selectedFile = event.target.files[0];

        if (!selectedFile) {
            return;
        }

        preview.src = URL.createObjectURL(selectedFile);
    });
});
</script>
@endpush
