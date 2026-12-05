<?php

return [
    'required' => ':attribute আবশ্যক।',
    'integer' => ':attribute অবশ্যই পূর্ণসংখ্যা হতে হবে।',
    'in' => 'নির্বাচিত :attribute সঠিক নয়।',
    'not_in' => 'নির্বাচিত :attribute সঠিক নয়।',
    'prohibited' => ':attribute দেওয়া যাবে না।',
    'unique' => ':attribute ইতোমধ্যে ব্যবহৃত হয়েছে।',
    'string' => ':attribute অবশ্যই লেখা হতে হবে।',
    'date' => ':attribute সঠিক তারিখ হতে হবে।',
    'before_or_equal' => ':attribute অবশ্যই :date তারিখের আগের অথবা সমান হতে হবে।',
    'boolean' => ':attribute অবশ্যই সত্য অথবা মিথ্যা হতে হবে।',
    'array' => ':attribute অবশ্যই একটি তালিকা হতে হবে।',
    'file' => ':attribute অবশ্যই একটি ফাইল হতে হবে।',
    'image' => ':attribute অবশ্যই একটি ছবি হতে হবে।',
    'mimes' => ':attribute অবশ্যই :values ধরনের ফাইল হতে হবে।',
    'max' => [
        'array' => ':attribute-এ :maxটির বেশি আইটেম থাকতে পারবে না।',
        'file' => ':attribute-এর আকার :max কিলোবাইটের বেশি হতে পারবে না।',
        'numeric' => ':attribute-এর মান :max-এর বেশি হতে পারবে না।',
        'string' => ':attribute :max অক্ষরের বেশি হতে পারবে না।',
    ],
    'min' => [
        'array' => ':attribute-এ কমপক্ষে :minটি আইটেম থাকতে হবে।',
        'file' => ':attribute-এর আকার কমপক্ষে :min কিলোবাইট হতে হবে।',
        'numeric' => ':attribute-এর মান কমপক্ষে :min হতে হবে।',
        'string' => ':attribute কমপক্ষে :min অক্ষরের হতে হবে।',
    ],
];
