<x-app-layout class="">
    <div class="h-[120vh] px-6 py-12 flex flex-col items-center bg-[#071D33] gap-4">
        <h1 class="text-4xl font-bold text-center text-white">Create New Community</h1>
        <x-form action="{{ route('community.store') }}" maxWidth="max-w-6xl">
            <div class="flex w-full items-center gap-2">
                <label for="name" class="w-32 shrink-0 text-[#071D33]">Name</label>
                <input type="text" name="name" id="name" class="flex-1 min-w-0" value="{{ old('name') }}">
                @error('name')
                {{ $message }}
                @enderror
            </div>

            <div class="flex w-full items-center gap-2 text-[#071D33]">
                <label for="description" class="w-32 shrink-0">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="flex-1 min-w-0">{{ old('description') }}</textarea>
                @error('description')
                {{ $message }}
                @enderror
            </div>

            <div class="flex w-full items-center gap-2 text-[#071D33]">
                <label for="funding_purpose" class="w-32 shrink-0">How funds will be used</label>
                <textarea name="funding_purpose" id="funding_purpose" rows="3" required
                          class="flex-1 min-w-0">{{ old('funding_purpose') }}</textarea>
                @error('funding_purpose')
                {{ $message }}
                @enderror
            </div>

            <div class="flex w-full items-center gap-2 text-[#071D33]">
                <label for="goal" class="w-32 shrink-0">Goal</label>
                <input type="number" name="goal" id="goal" class="flex-1 min-w-0" value="{{ old('goal') }}">
                @error('goal')
                {{ $message }}
                @enderror
            </div>

            <div class="flex w-full items-center gap-2 text-[#071D33]">
                <label for="max_members" class="w-32 shrink-0">Max Members</label>
                <input type="number" name="max_members" id="max_members" class="flex-1 min-w-0"
                       value="{{ old('max_members') }}">
                @error('max_members')
                {{ $message }}
                @enderror
            </div>

            <div class="flex w-full items-center gap-2">
                <label for="image" class="w-32 shrink-0 text-[#071D33]">Image</label>
                <input type="file" name="image" id="image" class="text-[#071D33]">
                @error('image')
                {{ $message }}
                @enderror
            </div>
            <div class="flex w-full items-center gap-2">
                <label for="profile_image" class="w-32 shrink-0 text-[#071D33]">Profile photo</label>
                <div class="flex flex-col gap-1">
                    <input type="file" name="profile_image" id="profile_image" accept="image/jpeg,image/png,image/gif,image/webp"
                           class="text-[#071D33]">
                    <span class="text-sm text-gray-600">Optional. JPG, PNG, GIF or WEBP, up to 2 MB.</span>
                    @error('profile_image')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <x-primary-button>
                Create Community
            </x-primary-button>
        </x-form>
        <form action=" {{route('community')}}" class="w-full max-w-6xl">
            <x-secondary-button type="submit">
                Cancel
            </x-secondary-button>
        </form>
    </div>
</x-app-layout>
