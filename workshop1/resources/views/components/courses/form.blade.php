@props(['course' => null])

<div class="grid">
    <x-form-input name="name" label="Course Name" :value="$course?->name" required />
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course?->duration" required />
    <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" :value="$course?->fee" required />
    <div class="field">
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            <option value="">Choose difficulty</option>
            @foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course?->difficulty) === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>
<x-form-textarea name="description" label="Description" :value="$course?->description" required />
<div class="field check">
    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $course?->is_active ?? true))>
    <label for="is_active">Course is active</label>
</div>
