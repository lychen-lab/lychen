import type {
  ApiSeedLibrariesUuidPatchData,
  ApiSeedLibrariesUuidPatchResponse,
} from '@lychen/typescript-flora-api-sdk/generated/flora-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useFloraApi } from '../../../client/useFloraApi';
import { seedLibraryKeys } from '../queryKeys';

export interface UpdateSeedLibraryVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiSeedLibrariesUuidPatchData['body'];
}

/**
 * Changes a seed library, `PATCH /api/seed_libraries/{uuid}`, and resolves with it. By
 * default, it then refetches that library and the lists.
 */
export function useUpdateSeedLibrary(
  options: ApiMutationOptions<ApiSeedLibrariesUuidPatchResponse, UpdateSeedLibraryVariables> = {},
) {
  const { api } = useFloraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: seedLibraryKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: seedLibraryKeys.lists() }),
      ]),
    ...options,
    async mutationFn({ uuid, body }: UpdateSeedLibraryVariables) {
      const { data } = await api.apiSeedLibrariesUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
