@php($selectedGrade = $classroom->grade_id ?? request('grade_id'))
<div class="form-group">
    <label>المرحلة <span class="text-danger">*</span></label>
    <select name="grade_id" class="form-control" required>
        <option value="" disabled @if (!$selectedGrade) selected @endif>اختر المرحلة</option>
        @foreach ($grades as $grade)
            <option value="{{ $grade->id }}" @if ($selectedGrade == $grade->id) selected @endif>{{ $grade->name }}</option>
        @endforeach
    </select>
</div>
<div class="form-group mb-0">
    <label>اسم الصف <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ $classroom->name ?? '' }}" required maxlength="100">
</div>
