@extends('layouts.app')
@section('title', 'Bulk GTIN Verification')

@section('content')
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1>GTIN Bulk Verification</h1>

        {{-- Input Form --}}
        <form action="{{ route('gtin.verify.submit') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label for="gtins"><strong>Enter GTIN numbers (one per line):</strong></label><br>
                <textarea id="gtins" name="gtins" rows="6" style="width: 100%; padding: 8px;" required>{{ old('gtins', $previousInput ?? '') }}</textarea>
            </div>
            <button type="submit" style="padding: 8px 16px; cursor: pointer;">Verify GTINs</button>
        </form>

        {{-- Verification Results --}}
        @if (isset($results))
            <hr style="margin: 30px 0;">

            @if ($allValid)
                <div style="color: green; font-size: 1.2rem; font-weight: bold; margin-bottom: 15px;">
                    &#10004; All valid
                </div>
            @endif

            <h3>Verification Results</h3>
            <ul>
                @foreach ($results as $result)
                    <li>
                        <strong>{{ $result['gtin'] }}</strong>:
                        @if ($result['is_valid'])
                            <span style="color: green;">Valid </span>
                        @else
                            <span style="color: red;">Invalid </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
