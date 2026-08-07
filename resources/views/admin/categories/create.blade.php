@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('page-title', 'Create Category')

@section('content')

    <div class="profile-form">

        <div class="table-header">
            <div>
                <h2>Create New Category</h2>
                <p>Add a new product category to your system.</p>
            </div>

            <a href="{{ route('admin.categories.index') }}" class="add-admin-btn">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Categories</span>
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- General Error Message --}}
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.categories.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- Category Name --}}
            <div class="form-group">
                <label for="name">
                    Category Name <span style="color: red;">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="Enter category name"
                    autocomplete="off"
                >

                @error('name')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Category Slug --}}
            <div class="form-group">
                <label for="slug">Category Slug</label>

                <input
                    type="text"
                    name="slug"
                    id="slug"
                    value="{{ old('slug') }}"
                    placeholder="Slug will be generated automatically"
                    autocomplete="off"
                >

                @error('slug')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Parent Category --}}
            <div class="form-group">
                <label for="parent_id">Parent Category</label>

                <select name="parent_id" id="parent_id">
                    <option value="">Select Parent Category</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('parent_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('parent_id')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Category Description --}}
            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    name="description"
                    id="description"
                    placeholder="Write category description"
                >{{ old('description') }}</textarea>

                @error('description')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Category Image --}}
            <div class="form-group">
                <label for="image">Category Image</label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                @error('image')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Image Preview --}}
            <div
                id="imagePreviewBox"
                style="display: none; margin-bottom: 20px;"
            >
                <img
                    id="imagePreview"
                    src=""
                    alt="Category Image Preview"
                    style="
                        width: 150px;
                        height: 150px;
                        object-fit: cover;
                        border-radius: 10px;
                        border: 3px solid #17395d;
                    "
                >
            </div>

            {{-- Category Color --}}
            <div class="form-group">
                <label for="color">Category Card Color</label>

                <input
                    type="color"
                    name="color"
                    id="color"
                    value="{{ old('color', '#17395d') }}"
                    style="height: 55px; cursor: pointer;"
                >

                @error('color')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Sort Order --}}
            <div class="form-group">
                <label for="sort_order">Sort Order</label>

                <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    value="{{ old('sort_order', 0) }}"
                    min="0"
                    placeholder="Example: 1"
                >

                @error('sort_order')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label>Status</label>

                <div class="radio-group">

                    <label>
                        <input
                            type="radio"
                            name="status"
                            value="1"
                            {{ old('status', '1') == '1' ? 'checked' : '' }}
                        >
                        Active
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="status"
                            value="0"
                            {{ old('status') == '0' ? 'checked' : '' }}
                        >
                        Inactive
                    </label>

                </div>

                @error('status')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Featured Category --}}
            <div class="form-group">
                <label>Featured Category</label>

                <div class="radio-group">

                    <label>
                        <input
                            type="radio"
                            name="is_featured"
                            value="1"
                            {{ old('is_featured') == '1' ? 'checked' : '' }}
                        >
                        Yes
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="is_featured"
                            value="0"
                            {{ old('is_featured', '0') == '0' ? 'checked' : '' }}
                        >
                        No
                    </label>

                </div>

                @error('is_featured')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="buttons">

                <button type="submit" class="save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Category
                </button>

                <button type="reset" class="reset" id="resetButton">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </button>

            </div>

        </form>

    </div>

@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePreviewBox = document.getElementById('imagePreviewBox');
        const resetButton = document.getElementById('resetButton');

        /*
        |--------------------------------------------------------------------------
        | Automatic Slug Generator
        |--------------------------------------------------------------------------
        */
        nameInput.addEventListener('input', function () {

            slugInput.value = nameInput.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });

        /*
        |--------------------------------------------------------------------------
        | Category Image Preview
        |--------------------------------------------------------------------------
        */
        imageInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) {
                imagePreview.src = '';
                imagePreviewBox.style.display = 'none';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');

                imageInput.value = '';
                imagePreview.src = '';
                imagePreviewBox.style.display = 'none';

                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreviewBox.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });

        /*
        |--------------------------------------------------------------------------
        | Reset Image Preview
        |--------------------------------------------------------------------------
        */
        resetButton.addEventListener('click', function () {

            setTimeout(function () {
                imagePreview.src = '';
                imagePreviewBox.style.display = 'none';
            }, 50);
        });

    });
</script>

@endpush