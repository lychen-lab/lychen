import { expect, test } from '@playwright/test';

import { routeFakeApi } from '../fakeApi';

test('from a new zone to the statistics of a weighed harvest', async ({ page }) => {
  await routeFakeApi(page);

  await page.goto('/');
  await page.getByRole('button', { name: 'Se connecter' }).click();

  await page.getByRole('link', { name: 'Créer ma première zone' }).click();
  await page.getByLabel('Nom').fill('Sous-bois');
  await page.getByRole('button', { name: 'Créer la zone' }).click();
  await expect(page.getByRole('link', { name: 'Sous-bois' })).toBeVisible();

  await page.goto('/strains/new');
  await page.getByRole('combobox', { name: 'Espèce' }).click();
  await page.getByRole('option', { name: 'Shiitake' }).click();
  await page.getByLabel('Nom ou référence').fill('M3782');
  await page.getByRole('button', { name: 'Créer la souche' }).click();
  await expect(page.getByRole('link', { name: /M3782/ })).toBeVisible();

  await page.goto('/logs/new');
  await page.getByLabel('Étiquette').fill('B-001');
  await page.getByRole('combobox', { name: 'Zone' }).click();
  await page.getByRole('option', { name: 'Sous-bois' }).click();
  await page.getByRole('button', { name: 'Créer la bûche' }).click();
  await page.getByRole('link', { name: /B-001/ }).click();
  await expect(page.getByRole('heading', { name: 'B-001' })).toBeVisible();

  await page.getByRole('button', { name: 'Inoculer' }).click();
  await page.getByRole('combobox', { name: 'Souche' }).click();
  await page.getByRole('option', { name: /M3782/ }).click();
  await page.getByRole('button', { name: 'Enregistrer l’inoculation' }).click();
  await expect(page.getByText('En incubation', { exact: true })).toBeVisible();

  await page.getByRole('button', { name: 'Journal' }).click();
  await page.getByRole('button', { name: 'Trempage' }).click();
  await page.getByRole('button', { name: 'Ajouter au journal' }).click();
  await expect(page.getByRole('dialog')).toBeHidden();
  await expect(page.getByRole('listitem').filter({ hasText: 'Trempage' })).toBeVisible();

  await page.getByRole('button', { name: 'Peser une récolte' }).click();
  await page.getByLabel('Poids (g)').fill('350');
  await page.getByRole('button', { name: 'Enregistrer la récolte' }).click();
  await expect(page.getByText('En production', { exact: true })).toBeVisible();

  await page.getByRole('navigation').getByRole('link', { name: 'Stats' }).click();
  await expect(page.getByRole('heading', { name: 'Statistiques' })).toBeVisible();
  await expect(page.getByRole('listitem').filter({ hasText: 'M3782' })).toContainText('350 g');
});
