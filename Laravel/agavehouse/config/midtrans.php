<?php

return [
    'serverKey'    => env('MIDTRANS_SERVER_KEY'),
    'clientKey'    => env('MIDTRANS_CLIENT_KEY'),
    'isProduction' => false, // ganti true kalau nanti live
    'isSanitized'  => true,
    'is3ds'        => true,
];
