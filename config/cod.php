<?php

return array(
    'less_then' => env('COD_LESS_THEN'),
    'charge' => env('COD_CHARGE'),
    'text' => '<i class="las la-info-circle"></i>  COD fee of '.getPrice(env('COD_CHARGE')).' is added to Cash on Delivery',
);
