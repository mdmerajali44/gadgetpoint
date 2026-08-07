@extends('admin.layouts.app')

@section('title', 'Admin Profile')

@section('page-title', 'Admin Profile')

@section('content')

    <section class="profile-page">

        <div class="profile-card">

            <img
            src="{{ auth('admin')->user()->profile_image
                ? asset('uploads/admin/' . auth('admin')->user()->profile_image)
                : 'https://i.imgur.com/QCNbOAo.png' }}"
            alt="Admin Profile"
        >

            <h2>
                {{ auth('admin')->user()->full_name }}
            </h2>

            <p>
                {{ auth('admin')->user()->role }}
            </p>

            <span class="status">
                {{ auth('admin')->user()->status }}
            </span>

        </div>

        <div class="profile-info">

            <h2>Personal Information</h2>

            <table>

                <tr>
                    <td>Name</td>
                    <td>{{ auth('admin')->user()->full_name }}</td>
                </tr>

                <tr>
                    <td>Username</td>
                    <td>{{ auth('admin')->user()->username }}</td>
                </tr>

                <tr>
                    <td>Email</td>
                    <td>{{ auth('admin')->user()->email }}</td>
                </tr>

                <tr>
                    <td>Phone</td>
                    <td>{{ auth('admin')->user()->phone }}</td>
                </tr>

                <tr>
                    <td>Address</td>
                    <td>{{ auth('admin')->user()->address ?? 'Not Available' }}</td>
                </tr>

                <tr>
                    <td>Role</td>
                    <td>{{ auth('admin')->user()->role }}</td>
                </tr>

                <tr>
                    <td>Gender</td>
                    <td>{{ auth('admin')->user()->gender }}</td>
                </tr>

                <tr>
                    <td>Employee ID</td>
                    <td>{{ auth('admin')->user()->employee_id }}</td>
                </tr>

                <tr>
                    <td>Date of Birth</td>
                    <td>
                        {{ auth('admin')->user()->date_of_birth
                            ? auth('admin')->user()->date_of_birth->format('d F Y')
                            : 'Not Available' }}
                    </td>
                </tr>

                <tr>
                    <td>Join Date</td>
                    <td>
                        {{ auth('admin')->user()->joining_date
                            ? auth('admin')->user()->joining_date->format('d F Y')
                            : 'Not Available' }}
                    </td>
                </tr>

            </table>

        </div>

    </section>

    <div class="profile-stats">

        <div class="box">
            <h1>150</h1>
            <p>Products</p>
        </div>

        <div class="box">
            <h1>12</h1>
            <p>Categories</p>
        </div>

        <div class="box">
            <h1>1245</h1>
            <p>Orders</p>
        </div>

        <div class="box">
            <h1>$25K</h1>
            <p>Revenue</p>
        </div>

    </div>

    <div class="profile-buttons">

        <a href="{{ route('admin.profile.edit') }}">
            <button type="button">
                Edit Profile
            </button>
        </a>

        <a href="{{ route('admin.password.edit') }}">
            <button type="button" class="password">
                Change Password
            </button>
        </a>



    </div>

@endsection