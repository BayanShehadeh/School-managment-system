{{-- $selected: ['grade_id' => .., 'classroom_id' => .., 'section_id' => ..]; $required: bool; $col: column class --}}
@php($grade = $grades->firstWhere('id', $selected['grade_id'] ?? null))
@php($classroom = $grade ? $grade->classrooms->firstWhere('id', $selected['classroom_id'] ?? null) : null)
@php($req = $required ? 'required' : '')
@php($star = $required ? ' <span class="text-danger">*</span>' : '')

<div class="{{ $col }}">
    @if ($required)<label>المرحلة{!! $star !!}</label>@endif
    <select name="grade_id" class="form-control js-grade" data-placeholder="{{ $required ? 'اختر المرحلة' : 'كل المراحل' }}" {{ $req }}>
        <option value="">{{ $required ? 'اختر المرحلة' : 'كل المراحل' }}</option>
        @foreach ($grades as $g)
            <option value="{{ $g->id }}" @if ($grade && $grade->id == $g->id) selected @endif>{{ $g->name }}</option>
        @endforeach
    </select>
</div>
<div class="{{ $col }}">
    @if ($required)<label>الصف{!! $star !!}</label>@endif
    <select name="classroom_id" class="form-control js-classroom" data-placeholder="{{ $required ? 'اختر الصف' : 'كل الصفوف' }}" {{ $req }}>
        <option value="">{{ $required ? 'اختر الصف' : 'كل الصفوف' }}</option>
        @foreach (optional($grade)->classrooms ?? [] as $c)
            <option value="{{ $c->id }}" @if ($classroom && $classroom->id == $c->id) selected @endif>{{ $c->name }}</option>
        @endforeach
    </select>
</div>
<div class="{{ $col }}">
    @if ($required)<label>الفصل{!! $star !!}</label>@endif
    <select name="section_id" class="form-control js-section" data-placeholder="{{ $required ? 'اختر الفصل' : 'كل الفصول' }}" {{ $req }}>
        <option value="">{{ $required ? 'اختر الفصل' : 'كل الفصول' }}</option>
        @foreach (optional($classroom)->sections ?? [] as $s)
            <option value="{{ $s->id }}" @if (($selected['section_id'] ?? null) == $s->id) selected @endif>{{ $s->name }}</option>
        @endforeach
    </select>
</div>
