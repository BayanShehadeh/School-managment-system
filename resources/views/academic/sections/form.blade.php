{{-- $section is null on create; $currentGrade (with classrooms) is given on edit. --}}
<div class="form-group">
    <label>المرحلة <span class="text-danger">*</span></label>
    <select name="grade_id" class="form-control js-grade-select" required>
        <option value="" disabled @if (!$section) selected @endif>اختر المرحلة</option>
        @foreach ($grades as $grade)
            <option value="{{ $grade->id }}" @if ($section && $section->grade_id == $grade->id) selected @endif>{{ $grade->name }}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label>الصف <span class="text-danger">*</span></label>
    <select name="classroom_id" class="form-control js-classroom-select" required>
        @if ($section)
            @foreach ($currentGrade->classrooms as $classroom)
                <option value="{{ $classroom->id }}" @if ($section->classroom_id == $classroom->id) selected @endif>{{ $classroom->name }}</option>
            @endforeach
        @else
            <option value="" disabled selected>اختر المرحلة أولاً</option>
        @endif
    </select>
</div>
<div class="form-group">
    <label>اسم الفصل <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ $section->name ?? '' }}" required maxlength="50" placeholder="مثال: أ">
</div>
<div class="form-group mb-0">
    <div class="custom-control custom-checkbox">
        @php($checkId = 'status' . ($section->id ?? 'New'))
        <input type="checkbox" class="custom-control-input" id="{{ $checkId }}" name="status" value="1"
            @if (!$section || $section->status) checked @endif>
        <label class="custom-control-label" for="{{ $checkId }}">فصل نشط</label>
    </div>
</div>
