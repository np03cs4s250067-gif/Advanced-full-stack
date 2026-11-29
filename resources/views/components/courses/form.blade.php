@props(['course' => null])

<x-form-input name="name" label="Name" :value="$course?->name" />
<x-form-textarea name="description" label="Description" :value="$course?->description" />
<x-form-input name="duration" type="number" label="Duration (weeks)" :value="$course?->duration" min="1" />
<x-form-input name="fee" type="number" label="Fee" :value="$course?->fee" min="0" step="0.01" />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty">
        <option value="">Select difficulty</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course?->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <label for="is_active">
        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked((bool) old('is_active', $course?->is_active ?? true))
        >
        Active
    </label>
    @error('is_active')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
