<?php

use function Lychen\ApiSdkConfig\defineApiSdkConfig;

require_once __DIR__.'/../api-sdk-config/defineApiSdkConfig.php';

return defineApiSdkConfig(
    api: 'myko',
    // The spec myko-api:export-openapi writes.
    input: '../../../projects/myko/api/openapi_docs.json',
);
