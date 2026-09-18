@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div>
    {{-- Admin Controls --}}
    @if(session('admin_authenticated') || (auth()->check() && auth()->user()->is_admin))
        <div>
            <span>Status: {{ $product->is_hidden ? 'Hidden' : 'Visible' }}</span>
            <a href="{{ route('products.edit', $product->gtin) }}">Edit</a>

            @if($product->is_hidden)
                <form action="{{ route('products.unhide', $product->gtin) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Unhide</button>
                </form>
                <form action="{{ route('products.destroy', $product->gtin) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            @else
                <form action="{{ route('products.hide', $product->gtin) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Hide</button>
                </form>
            @endif
        </div>
        <hr>
    @endif

    {{-- Image Display --}}
    <div>
        @if($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name_en }}" width="200">
        @else
            <div style="display: grid; place-content: center; width: 200px; height: 200px; background: #ccc; color: white;">
                No Image
            </div>
        @endif
    </div>

    <hr>

    {{-- Product Details --}}
    <h1>{{ $product->name_en }}</h1>
    <p>{{ $product->description_en ?? 'No description.' }}</p>

    <ul>
        <li><strong>GTIN:</strong> {{ $product->gtin }}</li>
        <li><strong>Brand:</strong> {{ $product->brand ?? 'N/A' }}</li>
        <li><strong>Category:</strong> {{ $product->category?->name ?? 'Uncategorized' }}</li>
        <li><strong>Company:</strong> {{ $product->company?->name ?? 'N/A' }}</li>
        <li><strong>Country of Origin:</strong> {{ $product->country_of_origin ?? 'N/A' }}</li>
        <li><strong>Gross Weight:</strong> {{ $product->gross_weight ? $product->gross_weight . ' ' . $product->weight_unit : 'N/A' }}</li>
        <li><strong>Net Weight:</strong> {{ $product->net_weight ? $product->net_weight . ' ' . $product->weight_unit : 'N/A' }}</li>
    </ul>

    <hr>

    {{-- Reviews --}}
    <h2>Reviews</h2>
    @forelse($product->reviews as $review)
        <div>
            <strong>{{ $review->user?->name ?? 'Anonymous' }}</strong> ({{ $review->rating }}/5)
            <p>{{ $review->body }}</p>
            <small>{{ $review->created_at?->format('Y-m-d') }}</small>
        </div>
        <hr>
    @empty
        <p>No reviews yet.</p>
    @endforelse

    {{-- Add Review --}}
    @auth
        @if(!session('admin_authenticated'))
            <form action="{{ route('reviews.store', $product->gtin) }}" method="POST">
                @csrf
                <div>
                    <label>Rating:</label>
                    <select name="rating" required>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div>
                    <label>Review:</label><br>
                    <textarea class="form-control @error('body') is-invalid @enderror" name="body" required>{{ old('body') }}</textarea>
                </div>
                @error('body')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                <button type="submit">Submit Review</button>
            </form>
        @endif
    @endauth
</div>
@endsection