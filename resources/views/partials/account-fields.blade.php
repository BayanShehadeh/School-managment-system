{{-- Login account fields; $user is null when creating. --}}
<div class="form-row">
    <div class="form-group col-md-4">
        <label>الاسم الكامل <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" required maxlength="100"
            value="{{ old('name', optional($user)->name) }}">
    </div>
    <div class="form-group col-md-4">
        <label>البريد الإلكتروني <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control" required maxlength="191" dir="ltr"
            value="{{ old('email', optional($user)->email) }}">
    </div>
    <div class="form-group col-md-4">
        <label>كلمة المرور @unless ($user)<span class="text-danger">*</span>@endunless</label>
        <input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password"
            @unless ($user) required @endunless
            @if ($user) placeholder="اتركها فارغة للإبقاء على الحالية" @endif>
    </div>
</div>
