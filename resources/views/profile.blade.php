@extends('layouts.app')
@section('title', 'Profile')

@section('content')
<div style="max-width: 500px; margin: 0 auto;">
    <h1>User Profile</h1>
    
    <div style="margin-bottom: 20px;">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Username:</strong> {{ $user->username }}</p>
    </div>

    <h3>Avatar</h3>
    
    {{-- Avatar Preview --}}
    <div style="margin-bottom: 15px;">
        <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Current Avatar" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
    </div>

    {{-- Avatar Drag & Drop Upload Form --}}
    <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 10px;">
        @csrf
        
        <div id="dropZone" style="border: 2px dashed #ccc; padding: 15px; text-align: center; cursor: pointer; max-width: 300px;">
            Drag & Drop Avatar Here or Click to Choose File
            <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;">
        </div>

        <div id="avatarActions" style="margin-top: 10px; display: none;">
            <button type="submit">Upload New Avatar</button>
            <button type="button" id="cancelAvatarBtn">Cancel</button>
        </div>
    </form>

    {{-- Remove Avatar Form --}}
    @if($user->avatar_path)
        <form action="{{ route('profile.avatar.destroy') }}" method="POST" style="margin-top: 10px;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Remove avatar image?')">Remove Avatar</button>
        </form>
    @endif
</div>

{{-- Drag and Drop & Preview Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropZone = document.getElementById('dropZone');
        const avatarInput = document.getElementById('avatarInput');
        const previewImg = document.getElementById('avatarPreview');
        const actions = document.getElementById('avatarActions');
        const cancelBtn = document.getElementById('cancelAvatarBtn');

        if (!dropZone) return;

        const originalSrc = previewImg.src;

        dropZone.addEventListener('click', () => avatarInput.click());

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => e.preventDefault());
        });

        dropZone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files.length > 0) {
                avatarInput.files = e.dataTransfer.files;
                showPreview(e.dataTransfer.files[0]);
            }
        });

        avatarInput.addEventListener('change', function () {
            if (this.files.length > 0) {
                showPreview(this.files[0]);
            }
        });

        function showPreview(file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                actions.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        cancelBtn.addEventListener('click', function () {
            avatarInput.value = '';
            previewImg.src = originalSrc;
            actions.style.display = 'none';
        });
    });
</script>
@endsection