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
    'boolean' => 'حقل :attribute يجب أن يكون نعم أو لا.',
    'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صحيحاً.',

    'custom' => [
        'classroom_id' => [
            'exists' => 'الصف المختار لا يتبع المرحلة المحددة.',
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
    ],
];
