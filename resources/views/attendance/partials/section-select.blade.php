<select name="section_id" class="form-control" required>
    <option value="" disabled @unless ($section) selected @endunless>اختر الفصل</option>
    @foreach ($sections->groupBy(function ($s) { return $s->grade->name . ' — ' . $s->classroom->name; }) as $groupName => $group)
        <optgroup label="{{ $groupName }}">
            @foreach ($group as $s)
                <option value="{{ $s->id }}" @if ($section && $section->id == $s->id) selected @endif>
                    فصل {{ $s->name }}@unless ($s->status) (غير نشط)@endunless
                </option>
            @endforeach
        </optgroup>
    @endforeach
</select>
