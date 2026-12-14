import { defineApiSdkConfig } from '@lychen/typescript-api-sdk-config/defineApiSdkConfig';

export default defineApiSdkConfig({
  api: 'funga',
  // The spec funga-api:export-openapi writes.
  input: '../../../projects/funga/api/openapi_docs.json',
});
