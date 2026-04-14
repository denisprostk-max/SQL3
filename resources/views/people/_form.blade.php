<div class="form-group">
    <label for="full_name">ФИО *</label>
    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $person->full_name ?? '') }}">
    @error('full_name') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="position">Должность</label>
    <input type="text" id="position" name="position" value="{{ old('position', $person->position ?? '') }}">
    @error('position') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="phone">Телефон</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $person->phone ?? '') }}">
    @error('phone') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $person->email ?? '') }}">
    @error('email') <div class="error">{{ $message }}</div> @enderror
</div>
