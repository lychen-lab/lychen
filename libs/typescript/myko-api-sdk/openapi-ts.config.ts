import { defineApiSdkConfig } from '@lychen/typescript-api-sdk-config/defineApiSdkConfig';

export default defineApiSdkConfig({
  api: 'myko',
  // The spec myko-api:export-openapi writes.
  input: '../../../projects/myko/api/openapi_docs.json',
});
