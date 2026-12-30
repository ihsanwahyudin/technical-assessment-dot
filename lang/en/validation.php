<?php

// Merged with the validation messages that ship with Laravel.
return [
    'custom' => [
        'categories' => ['required' => 'Select at least one category.'],
        'sku' => ['regex' => 'The SKU may only contain letters, numbers, and hyphens.'],
    ],

    'attributes' => [
        'categories.*' => 'category',
        'is_active' => 'status',
        'sku' => 'SKU',
        'warranty_months' => 'warranty',
        'weight_grams' => 'weight',
    ],
];
