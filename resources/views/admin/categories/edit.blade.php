@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('page-title', 'Edit Category')

@section('content')

    <div class="profile-form">

        <div class="table-header">

            <div>
                <h2>Edit Category</h2>
                <p>Update the selected category information.</p>
            </div>

            <a href="{{ route('admin.categories.index') }}"
               class="add-admin-btn">

                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Categories</span>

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

        <form action="{{ route('admin.categories.update', $category->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Category Name --}}
            <div class="form-group">

                <label for="name">
                    Category Name
                    <span style="color: red;">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $category->name) }}"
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

                <label for="slug">
                    Category Slug
                </label>

                <input
                    type="text"
                    name="slug"
                    id="slug"
                    value="{{ old('slug', $category->slug) }}"
                    placeholder="Enter category slug"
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

                <label for="parent_id">
                    Parent Category
                </label>

                <select name="parent_id" id="parent_id">

                    <option value="">
                        No Parent Category
                    </option>

                    @foreach($categories as $parentCategory)

                        <option
                            value="{{ $parentCategory->id }}"
                            {{ old('parent_id', $category->parent_id) == $parentCategory->id ? 'selected' : '' }}
                        >
                            {{ $parentCategory->name }}
                        </option>

                    @endforeach

                </select>

                @error('parent_id')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- Description --}}
            <div class="form-group">

                <label for="description">
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    placeholder="Write category description"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- Current Image --}}
            @if($category->image)

                <div class="form-group">

                    <label>
                        Current Category Image
                    </label>

                    <div style="margin-top: 10px;">

                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            id="currentCategoryImage"
                            style="
                                width: 150px;
                                height: 150px;
                                object-fit: cover;
                                border-radius: 10px;
                                border: 3px solid #17395d;
                            "
                        >

                    </div>

                </div>

            @endif

            {{-- New Category Image --}}
            <div class="form-group">

                <label for="image">
                    Change Category Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small style="display: block; margin-top: 7px; color: #777;">
                    Leave this field empty to keep the current image.
                </small>

                @error('image')
                    <span class="server-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- New Image Preview --}}
            <div
                id="imagePreviewBox"
                style="display: none; margin-bottom: 20px;"
            >

                <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                    New Image Preview
                </label>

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

                <label for="color">
                    Category Card Color
                </label>

                <input
                    type="color"
                    name="color"
                    id="color"
                    value="{{ old('color', $category->color ?? '#17395d') }}"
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

                <label for="sort_order">
                    Sort Order
                </label>

                <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    value="{{ old('sort_order', $category->sort_order) }}"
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

                <label>
                    Status
                </label>

                <div class="radio-group">

                    <label>
                        <input
                            type="radio"
                            name="status"
                            value="1"
                            {{ old('status', (int) $category->status) == 1 ? 'checked' : '' }}
                        >
                        Active
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="status"
                            value="0"
                            {{ old('status', (int) $category->status) == 0 ? 'checked' : '' }}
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

                <label>
                    Featured Category
                </label>

                <div class="radio-group">

                    <label>
                        <input
                            type="radio"
                            name="is_featured"
                            value="1"
                            {{ old('is_featured', (int) $category->is_featured) == 1 ? 'checked' : '' }}
                        >
                        Yes
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="is_featured"
                            value="0"
                            {{ old('is_featured', (int) $category->is_featured) == 0 ? 'checked' : '' }}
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
                    Update Category

                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="reset"
                   style="display: inline-block; text-decoration: none;">

                    <i class="fa-solid fa-xmark"></i>
                    Cancel

                </a>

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
        | New Image Preview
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

    });
</script>

@endpush