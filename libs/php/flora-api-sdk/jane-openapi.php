<?php

use function Lychen\ApiSdkConfig\defineApiSdkConfig;

require_once __DIR__.'/../api-sdk-config/defineApiSdkConfig.php';

return defineApiSdkConfig(
    api: 'flora',
    // The spec flora-api:export-openapi writes.
    input: '../../../projects/flora/api/openapi_docs.json',
);
