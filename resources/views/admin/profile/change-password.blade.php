@extends('admin.layouts.app')

@section('title', 'Change Password')

@section('page-title', 'Change Password')

@section('content')

<div class="profile-form">

    <h2>Change Password</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <form
        action="{{ route('admin.password.update') }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="current_password">Current Password</label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                placeholder="Enter current password"
                autocomplete="current-password"
                required
            >

            @error('current_password')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter new password"
                autocomplete="new-password"
                required
            >

            @error('password')
                <small class="server-error">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm new password"
                autocomplete="new-password"
                required
            >

        </div>

        <div class="buttons">

            <button
                type="submit"
                class="save"
            >
                Update Password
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