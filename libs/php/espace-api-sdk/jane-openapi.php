<?php

use function Lychen\ApiSdkConfig\defineApiSdkConfig;

require_once __DIR__.'/../api-sdk-config/defineApiSdkConfig.php';

return defineApiSdkConfig(
    api: 'espace',
    // The spec espace-api:export-openapi writes.
    input: '../../../projects/espace/api/openapi_docs.json',
);
