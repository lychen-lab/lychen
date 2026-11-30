<?php

use function Lychen\ApiSdkConfig\defineApiSdkConfig;

require_once __DIR__.'/../api-sdk-config/defineApiSdkConfig.php';

return defineApiSdkConfig(
    api: 'tera',
    // The spec tera-api:export-openapi writes.
    input: '../../../projects/tera/api/openapi_docs.json',
);
