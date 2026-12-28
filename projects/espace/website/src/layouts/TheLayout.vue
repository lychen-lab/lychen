<template>
  <LayoutMain>
    <template #navigation>
      <div class="flex w-full flex-row items-center justify-between">
        <div>
          <div class="flex flex-row items-center gap-0 font-lexend">
            <RouterLink
              :to="{ name: ROUTE_HOME.name }"
              class="flex flex-row"
            >
              <span class="font-medium tracking-normal text-on-surface">espace</span>
            </RouterLink>
            <Tooltip>
              <TooltipTrigger as-child>
                <a
                  href="https://lychen.org"
                  target="_blank"
                  class="text-on-surface/40 hover:text-lime-300/50"
                >
                  .lychen
                </a>
              </TooltipTrigger>
              <TooltipContent>
                <p>{{ t('association_link') }} <span class="underline">lychen.org</span></p>
              </TooltipContent>
            </Tooltip>
          </div>
        </div>
        <div class="flex flex-row items-center gap-2">
          <a
            :href="links.proposeSpace.href"
            :target="links.proposeSpace.target"
          >
            <Button size="xs">{{ t('nav.cta_proposal') }}</Button>
          </a>
          <a
            :href="links.findSpace.href"
            :target="links.findSpace.target"
          >
            <Button
              size="xs"
              class="bg-surface-container-highest text-on-surface"
              >{{ t('nav.cta_request') }}</Button
            >
          </a>
        </div>
      </div>
    </template>
    <template #header></template>
    <template #mobile> </template>
    <template #footer>
      <TheFooter />
    </template>
  </LayoutMain>
</template>

<script lang="ts" setup>
import { CONFIG } from './i18n';
import { usePrefixedI18n } from '@lychen/vue-i18n/composables/useI18nExtended';
import TheFooter from './TheFooter.vue';
import { ROUTE_HOME } from '@/views/home';
import { useAppLinks } from '@/composables/useAppLinks';
import { Button } from '@lychen/vue-components-core/button';
import LayoutMain from '@lychen/vue-layouts/website-main/LayoutWebsiteMain.vue';
import { Tooltip, TooltipContent, TooltipTrigger } from '@lychen/vue-components-core/tooltip';

const { t } = usePrefixedI18n(CONFIG);
const links = useAppLinks();
</script>
