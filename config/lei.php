<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LEI Prefix
    |--------------------------------------------------------------------------
    |
    | This is the Local Operating Unit (LOU) code.
    | It must contain exactly 4 alphanumeric characters.
    |
    */

    'lou_code' => env('LEI_LOU_CODE', '1234'),

    /*
    |--------------------------------------------------------------------------
    | LEI Reserved
    |--------------------------------------------------------------------------
    |
    | This is the reserved value of an LEI.
    | It must contain exactly 2 alphanumeric characters.
    |
    */

    'reserved' => env('LEI_RESERVED_VALUE', '00'),
];
