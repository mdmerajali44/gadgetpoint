@extends('admin.layouts.app')

@section('title', 'Category')

@section('page-title', 'Category Management')

@section('content')

    {{-- Page Header --}}
    <div class="table-header">

        <div>
            <h2>Category Management</h2>
            <p>View and manage all product categories.</p>
        </div>

        {{-- শুধু Super Admin Category তৈরি করতে পারবে --}}
        @if(auth('admin')->user()->role === 'Super Admin')

            <a href="{{ route('admin.categories.create') }}"
               class="add-admin-btn">

                <i class="fa-solid fa-plus"></i>
                <span>Create Category</span>
            </a>

        @endif

    </div>

    {{-- Success Message --}}
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    {{-- Error Message --}}
    @if(session('error'))

        <div class="alert alert-error">
            {{ session('error') }}
        </div>

    @endif

    {{-- Category Cards --}}
    <section class="cards">

        @forelse($categories as $category)

                <div class="card category-card"
                    style="background-color: {{ $category->color ?? '#17395d' }};">

                    <div class="category-card-content">

                        <h3>{{ $category->name }}</h3>

                        <p>
                            {{ $category->status ? 'Active' : 'Inactive' }}
                        </p>

                    </div>

                    @if(auth('admin')->user()->role === 'Super Admin')

            <div class="category-card-actions">

                {{-- Edit Button --}}
                <a href="{{ route('admin.categories.edit', $category->id) }}"
                class="category-edit-btn">

                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit</span>

                </a>

                {{-- Delete Form --}}
                <form
                    action="{{ route('admin.categories.destroy', $category->id) }}"
                    method="POST"
                    class="category-delete-form"
                    onsubmit="return confirmCategoryDelete('{{ addslashes($category->name) }}');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="category-delete-btn">

                        <i class="fa-solid fa-trash"></i>
                        <span>Delete</span>

                    </button>

                </form>

            </div>

        @endif

        </div>

    @empty

        <div class="card empty-category-card">
            <h3>No Category Found</h3>
            <p>No category has been created yet.</p>
        </div>

    @endforelse

</section>

@endsection

@push('scripts')

<script>
    function confirmCategoryDelete(categoryName) {
        return confirm(
            'Are you sure you want to delete "' +
            categoryName +
            '" category?\n\nThis action cannot be undone.'
        );
    }
</script>

@endpush