@extends('layouts.app')
@section('title', $product->exists ? 'Update Product' : 'Add Product')

@section('content')
<div>
    <h1>{{ $product->exists ? 'Update' : 'Add' }} Product</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Delete Existing Image Form --}}
    @if($product->exists && $product->image_path)
        <form
            id="deleteImageForm"
            method="POST"
            action="{{ route('admin.products.image.destroy', $product->gtin) }}"
            style="display: none;"
        >
            @csrf
            @method('DELETE')
        </form>
    @endif

    <form
        method="POST"
        action="{{ $product->exists ? route('products.update', $product->gtin) : route('products.store') }}"
        enctype="multipart/form-data"
    >
        @csrf

        @if($product->exists)
            @method('PUT')
        @endif

        {{-- Product Image --}}
        <div>
            <label>Product Image</label>

            <div>
                @if($product->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path))
                    <img
                        id="imagePreview"
                        src="{{ asset('storage/' . $product->image_path) }}"
                        alt="Preview"
                        width="150"
                    >
                @else
                    <img
                        id="imagePreview"
                        src=""
                        alt="Preview"
                        width="150"
                        style="display: none;"
                    >

                    <div id="noImage">
                        No Image
                    </div>
                @endif
            </div>

            {{-- Drag & Drop --}}
            <div
                id="dropZone"
                style="border: 2px dashed #ccc; padding: 15px; text-align: center; max-width: 400px;"
            >
                Drag & drop image here, or click to select

                <input
                    type="file"
                    id="imageInput"
                    name="image"
                    accept="image/*"
                    style="display: none;"
                >
            </div>

            <div>
                <button
                    type="button"
                    id="cancelImageBtn"
                    style="display: none;"
                >
                    Cancel
                </button>

                @if($product->exists && $product->image_path)
                    <button
                        type="button"
                        id="deleteImageBtn"
                        onclick="if(confirm('Are you sure you want to delete this image?')) document.getElementById('deleteImageForm').submit();"
                    >
                        Delete Saved Image
                    </button>
                @endif
            </div>

            @error('image')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <br>

        {{-- GTIN --}}
        <div>
            <label for="gtin">GTIN</label><br>
            <input
                type="text"
                id="gtin"
                name="gtin"
                value="{{ old('gtin', $product->gtin) }}"
            >
            @error('gtin') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Product Name --}}
        <div>
            <label for="name">Product Name</label><br>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $product->name) }}"
            >
            @error('name') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Description --}}
        <div>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
            @error('description') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Brand --}}
        <div>
            <label for="brand">Brand</label><br>
            <input
                type="text"
                id="brand"
                name="brand"
                value="{{ old('brand', $product->brand) }}"
            >
            @error('brand') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Country of Origin --}}
        <div>
            <label for="country_of_origin">Country of Origin</label><br>
            <input
                type="text"
                id="country_of_origin"
                name="country_of_origin"
                value="{{ old('country_of_origin', $product->country_of_origin) }}"
            >
            @error('country_of_origin') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Category --}}
        <div>
            <label for="category_id">Category</label><br>
            <select id="category_id" name="category_id">
                <option value="">Select a category</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Company --}}
        <div>
            <label for="company_id">Company</label><br>
            <select id="company_id" name="company_id">
                <option value="">Select a company</option>

                @foreach ($companies as $company)
                    <option
                        value="{{ $company->id }}"
                        {{ old('company_id', $product->company_id) == $company->id ? 'selected' : '' }}
                    >
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>

            @error('company_id') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Gross Weight --}}
        <div>
            <label for="gross_weight">Gross Weight</label><br>
            <input
                type="text"
                id="gross_weight"
                name="gross_weight"
                value="{{ old('gross_weight', $product->gross_weight) }}"
            >
            @error('gross_weight') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Net Weight --}}
        <div>
            <label for="net_weight">Net Weight</label><br>
            <input
                type="text"
                id="net_weight"
                name="net_weight"
                value="{{ old('net_weight', $product->net_weight) }}"
            >
            @error('net_weight') <div>{{ $message }}</div> @enderror
        </div>

        {{-- Weight Unit --}}
        <div>
            <label for="weight_unit">Weight Unit</label><br>
            <input
                type="text"
                id="weight_unit"
                name="weight_unit"
                value="{{ old('weight_unit', $product->weight_unit) }}"
            >
            @error('weight_unit') <div>{{ $message }}</div> @enderror
        </div>

        <br>

        <button type="submit">
            {{ $product->exists ? 'Update Product' : 'Add Product' }}
        </button>

        <a href="{{ url()->previous() }}">Cancel</a>
    </form>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const previewImg = document.getElementById('imagePreview');
    const noImage = document.getElementById('noImage');
    const cancelBtn = document.getElementById('cancelImageBtn');
    const deleteBtn = document.getElementById('deleteImageBtn');

    const originalSrc = previewImg.src;

    // Click to select
    dropZone.addEventListener('click', function () {
        imageInput.click();
    });

    // Prevent browser default drag behavior
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(function (eventName) {
        dropZone.addEventListener(eventName, function (e) {
            e.preventDefault();
        });
    });

    // Drop image
    dropZone.addEventListener('drop', function (e) {

        if (e.dataTransfer.files.length > 0) {

            imageInput.files = e.dataTransfer.files;

            showPreview(e.dataTransfer.files[0]);
        }
    });

    // Select image
    imageInput.addEventListener('change', function () {

        if (this.files.length > 0) {
            showPreview(this.files[0]);
        }
    });

    // Show preview
    function showPreview(file) {

        if (!file.type.startsWith('image/')) {
            alert('Please select an image.');
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {

            previewImg.src = e.target.result;
            previewImg.style.display = 'block';

            if (noImage) {
                noImage.style.display = 'none';
            }

            cancelBtn.style.display = 'inline-block';

            if (deleteBtn) {
                deleteBtn.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    }

    // Cancel
    cancelBtn.addEventListener('click', function () {

        imageInput.value = '';

        if (originalSrc) {
            previewImg.src = originalSrc;
            previewImg.style.display = 'block';

            if (noImage) {
                noImage.style.display = 'none';
            }
        } else {
            previewImg.src = '';
            previewImg.style.display = 'none';

            if (noImage) {
                noImage.style.display = 'block';
            }
        }

        cancelBtn.style.display = 'none';

        if (deleteBtn) {
            deleteBtn.style.display = 'inline-block';
        }
    });

});
</script>

@endsection