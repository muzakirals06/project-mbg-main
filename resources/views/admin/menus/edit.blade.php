@extends('layouts.admin')

@section('title', 'Edit Menu - MBG')

@section('content')
<!-- Header -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <i class="bi bi-pencil text-blue-600 text-3xl"></i> Edit Menu
        </h1>
    </div>
    <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-8">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Menu Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Menu Name <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition @error('name') border-red-500 @enderror" 
                       id="name" name="name" value="{{ old('name', $menu->name) }}" placeholder="Enter menu name" required>
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition @error('description') border-red-500 @enderror" 
                          id="description" name="description" rows="4" placeholder="Enter menu description">{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Menu Image</label>
                
                @if($menu->image_path)
                    <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <p class="text-sm text-gray-600 mb-3 font-medium">Current Image:</p>
                        <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" class="max-w-xs rounded-lg shadow-sm">
                    </div>
                @endif

                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-600 transition cursor-pointer">
                    <input type="file" class="hidden @error('image') border-red-500 @enderror" 
                           id="image" name="image" accept="image/*" onchange="previewImage(event)">
                    <label for="image" class="cursor-pointer">
                        <div class="flex flex-col items-center gap-2">
                            <i class="bi bi-cloud-upload text-blue-600 text-4xl"></i>
                            <p class="text-gray-600 font-medium">Click to upload or drag and drop</p>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                        </div>
                    </label>
                </div>
                <img id="preview" class="mt-4 max-w-xs rounded-lg hidden" />
                <p class="mt-2 text-xs text-gray-500">Leave blank to keep current image</p>
                @error('image')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Menu Date -->
            <div>
                <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">
                    Menu Date <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition @error('date') border-red-500 @enderror" 
                       id="date" name="date" value="{{ old('date', $menu->date->format('Y-m-d')) }}" required>
                @error('date')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    <i class="bi bi-save"></i> Update Menu
                </button>
                <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    const reader = new FileReader();
    
    reader.onload = function() {
        preview.src = reader.result;
        preview.classList.remove('hidden');
    };
    
    if (file) {
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
