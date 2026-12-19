@props(['course' => null])

<div class="space-y-5">
    <x-form-input name="name" label="Name" :value="$course?->name" />
    <x-form-textarea name="description" label="Description" :value="$course?->description" rows="4" />
    <x-form-input name="duration" type="number" label="Duration (weeks)" :value="$course?->duration" min="1" />
    <x-form-input name="fee" type="number" label="Fee" :value="$course?->fee" min="0" step="0.01" />

    <div>
        <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty</label>
        <select
            id="difficulty"
            name="difficulty"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        >
            <option value="">Select difficulty</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course?->difficulty) === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                class="size-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500/30"
                @checked((bool) old('is_active', $course?->is_active ?? true))
            >
            Active
        </label>
        @error('is_active')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
