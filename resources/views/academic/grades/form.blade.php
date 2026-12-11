<div class="form-group">
    <label>اسم المرحلة <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ $grade->name ?? '' }}" required maxlength="100">
</div>
<div class="form-group mb-0">
    <label>ملاحظات</label>
    <textarea name="notes" class="form-control" rows="3" maxlength="1000">{{ $grade->notes ?? '' }}</textarea>
</div>
