<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'max' => [
        'string' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً.',
        'numeric' => 'حقل :attribute يجب ألا يتجاوز :max.',
    ],
    'unique' => 'قيمة :attribute مستخدمة مسبقاً.',
    'exists' => 'قيمة :attribute المختارة غير صحيحة.',
    'min' => [
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
    ],
    'date' => 'حقل :attribute ليس تاريخاً صحيحاً.',
    'before' => 'حقل :attribute يجب أن يكون تاريخاً قبل :date.',
    'before_or_equal' => 'حقل :attribute يجب أن يكون تاريخاً قبل أو يساوي :date.',
    'in' => 'قيمة :attribute المختارة غير صحيحة.',
    'array' => 'حقل :attribute يجب أن يكون قائمة.',
    'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
    'regex' => 'صيغة :attribute غير صحيحة.',
    'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
    'boolean' =>'حقل :attribute يجب أن يكون نعم أو لا.',
    'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صحيحاً.',

    'custom' => [
        'classroom_id' => [
            'exists' => 'الصف المختار لا يتبع المرحلة المحددة.',
        ],
        'section_id' => [
            'exists' => 'الفصل المختار لا يتبع الصف المحدد.',
        ],
        'birth_date' => [
            'before' => 'تاريخ الميلاد يجب أن يكون قبل اليوم.',
        ],
        'date' => [
            'before_or_equal' => 'لا يمكن تسجيل الحضور لتاريخ مستقبلي.',
        ],
        'paid_at' => [
            'before_or_equal' => 'لا يمكن تسجيل دفعة بتاريخ مستقبلي.',
        ],
        'academic_year' => [
            'regex' => 'العام الدراسي يجب أن يكون بالصيغة 2025-2026.',
        ],
    ],

    'attributes' => [
        'name' => 'الاسم',
        'notes' => 'الملاحظات',
        'grade_id' => 'المرحلة',
        'classroom_id' => 'الصف',
        'status' => 'الحالة',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'specialization' => 'التخصص',
        'gender' => 'الجنس',
        'phone' => 'رقم الهاتف',
        'joining_date' => 'تاريخ التعيين',
        'address' => 'العنوان',
        'sections' => 'الفصول',
        'sections.*' => 'الفصل',
        'guardian_id' => 'ولي الأمر',
        'section_id' => 'الفصل',
        'national_id' => 'رقم الهوية',
        'job' => 'المهنة',
        'birth_date' => 'تاريخ الميلاد',
        'admission_date' => 'تاريخ الالتحاق',
        'date' => 'التاريخ',
        'attendance' => 'الحضور',
        'attendance.*.status' => 'حالة الحضور',
        'attendance.*.note' => 'الملاحظة',
        'type' => 'النوع',
        'amount' => 'المبلغ',
        'academic_year' => 'العام الدراسي',
        'paid_at' => 'تاريخ الدفع',
        'method' => 'طريقة الدفع',
        'reference' => 'رقم المرجع',
    ],
];
