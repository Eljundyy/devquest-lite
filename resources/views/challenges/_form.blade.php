
<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" id="title" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $challenge->title) }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="difficulty" class="form-label">Difficulty</label>
        <select id="difficulty" name="difficulty"
                class="form-select @error('difficulty') is-invalid @enderror">
            <option value="">-- Choose --</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $challenge->difficulty) === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="points" class="form-label">Points</label>
        <input type="number" id="points" name="points"
               class="form-control @error('points') is-invalid @enderror"
               value="{{ old('points', $challenge->points) }}">
        @error('points')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="6"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $challenge->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="correct_answer" class="form-label">Correct answer</label>
    <input type="text" id="correct_answer" name="correct_answer"
           class="form-control @error('correct_answer') is-invalid @enderror"
           value="{{ old('correct_answer', $challenge->correct_answer) }}">
    <div class="form-text">Students will never see this.</div>
    @error('correct_answer')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>