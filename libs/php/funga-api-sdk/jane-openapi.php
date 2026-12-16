<?php

use function Lychen\ApiSdkConfig\defineApiSdkConfig;

require_once __DIR__.'/../api-sdk-config/defineApiSdkConfig.php';

return defineApiSdkConfig(
    api: 'funga',
    // The spec funga-api:export-openapi writes.
    input: '../../../projects/funga/api/openapi_docs.json',
);
