@extends('admin.layouts.app')

@section('title', 'Admin Profile')

@section('page-title', 'Admin Profile Details')

@section('content')

<section class="profile-page">

    <div class="profile-card">

        <img
            src="{{ $admin->profile_image
                ? asset('uploads/admin/' . $admin->profile_image)
                : asset('images/logo.jpg') }}"
            alt="{{ $admin->full_name }}"
        >

        <h2>
            {{ $admin->full_name }}
        </h2>

        <p>
            {{ $admin->role }}
        </p>

        <span class="status">
            {{ $admin->status }}
        </span>

    </div>

    <div class="profile-info">

        <h2>Personal Information</h2>

        <table>

            <tr>
                <td>Full Name</td>
                <td>{{ $admin->full_name }}</td>
            </tr>

            <tr>
                <td>Username</td>
                <td>{{ $admin->username }}</td>
            </tr>

            <tr>
                <td>Email</td>
                <td>{{ $admin->email }}</td>
            </tr>

            <tr>
                <td>Phone</td>
                <td>{{ $admin->phone }}</td>
            </tr>

            <tr>
                <td>Employee ID</td>
                <td>{{ $admin->employee_id }}</td>
            </tr>

            <tr>
                <td>Gender</td>
                <td>{{ $admin->gender }}</td>
            </tr>

            <tr>
                <td>Date of Birth</td>
                <td>
                    {{ $admin->date_of_birth
                        ? $admin->date_of_birth->format('d F Y')
                        : 'Not Available' }}
                </td>
            </tr>

            <tr>
                <td>Joining Date</td>
                <td>
                    {{ $admin->joining_date
                        ? $admin->joining_date->format('d F Y')
                        : 'Not Available' }}
                </td>
            </tr>

            <tr>
                <td>Role</td>
                <td>{{ $admin->role }}</td>
            </tr>

            <tr>
                <td>Status</td>
                <td>{{ $admin->status }}</td>
            </tr>

            <tr>
                <td>Address</td>
                <td>
                    {{ $admin->address ?? 'Not Available' }}
                </td>
            </tr>

            <tr>
                <td>Created At</td>
                <td>
                    {{ optional($admin->created_at)->format('d F Y, h:i A') }}
                </td>
            </tr>

        </table>

    </div>

</section>

<div class="profile-buttons">

    <a href="{{ route('admin.admins.edit', $admin) }}">
        <button type="button">
            Edit Admin
        </button>
    </a>

    <a href="{{ route('admin.admins.index') }}">
        <button
            type="button"
            class="password"
        >
            Back to List
        </button>
    </a>

</div>

@endsection