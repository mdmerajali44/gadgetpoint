@extends('admin.layouts.app')

@section('title', 'Admin List')

@section('page-title', 'Admin Management')

@section('content')

<div class="product-table">

    <div class="table-header">

        <div>
            <h2>Admin List</h2>
            <p class="table-subtitle">
                Manage all administrator accounts
            </p>
        </div>

        <a
            href="{{ route('admin.admins.create') }}"
            class="add-admin-btn"
        >
            <i class="fa-solid fa-user-plus"></i>
            <span>Add Admin</span>
        </a>

    </div>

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

    <div class="admin-table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>SL</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Employee ID</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($admins as $admin)

                    <tr>

                        <td>
                            {{ $admins->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <img
                                src="{{ $admin->profile_image
                                    ? asset('uploads/admin/' . $admin->profile_image)
                                    : asset('images/logo.jpg') }}"
                                alt="{{ $admin->full_name }}"
                            >
                        </td>

                        <td>
                            {{ $admin->full_name }}
                        </td>

                        <td>
                            {{ $admin->email }}
                        </td>

                        <td>
                            {{ $admin->employee_id }}
                        </td>

                        <td>
                            {{ $admin->role }}
                        </td>

                        <td>
                            <span
                                class="{{ $admin->status === 'Active'
                                    ? 'active'
                                    : 'inactive' }}"
                            >
                                {{ $admin->status }}
                            </span>
                        </td>

                        <td class="action-cell">

                            <div class="action-grid">

                                <a
                                    href="{{ route('admin.admins.show', $admin) }}"
                                    class="action-btn view-admin-btn"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                    <span>View</span>
                                </a>

                                <a
                                    href="{{ route('admin.admins.edit', $admin) }}"
                                    class="action-btn edit-admin-btn"
                                >
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Edit</span>
                                </a>

                                @if($admin->id !== auth('admin')->id())

                                    <form
                                        action="{{ route('admin.admins.status', $admin) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-btn status-admin-btn"
                                        >
                                            <i class="fa-solid fa-power-off"></i>

                                            <span>
                                                {{ $admin->status === 'Active'
                                                    ? 'Inactive'
                                                    : 'Active' }}
                                            </span>
                                        </button>

                                    </form>

                                    <form
                                        action="{{ route('admin.admins.destroy', $admin) }}"
                                        method="POST"
                                        onsubmit="return confirm('আপনি কি এই Admin account delete করতে চান?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete-admin-btn"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                            <span>Delete</span>
                                        </button>

                                    </form>

                                @else

                                    <span class="current-admin-label">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Current Account
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty-table-message">
                            কোনো Admin profile পাওয়া যায়নি।
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $admins->links() }}
    </div>

</div>

@endsection