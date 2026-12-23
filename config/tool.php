<?php

return [
    'authentication' => env('TOOL_AUTHENTICATION', '7a9fe22e9ef74d3a982866c66d541e93'),
    'get_token' => env('TOOL_GET_TOKEN', 'https://datapartneruat.daiichilife.com.vn:7807/dataplatform/v1/GetTokenPartner'),
    'partner' => env('TOOL_PARTNER', 'DLVNWebSite'),
    'get_product' => env('TOOL_GET_PRODUCT', 'https://datapartneruat.daiichilife.com.vn:7807/dataplatform/v1/DLVN_GetProduct'),
    'get_calculation_premium' => env('TOOL_GET_CALCULATION_PREMIUM', 'https://datapartneruat.daiichilife.com.vn:7807/dataplatform/v1/DLVN_CalculationPremium'),
    'get_calculate_illustration' => env('TOOL_GET_CACULATE_ILLUSTRATION', 'https://datapartneruat.daiichilife.com.vn:7807/dataplatform/v1/DLVN_CalculationIllustration'),
    'client_id' => env('TOOL_CLIENT_ID', '7a9fe22e9ef74d3a982866c66d541e93'),
    'client_secret' => env('TOOL_CLIENT_SECRECT', 'f77cd3f594dc482dbf95f57a24169ad6'),
    'tool_on' => env('TOOL_ON', 0),
];

