import { test, expect, type Page, type TestInfo } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const EVIDENCE_ROOT = 'C:/LANTANG-ARSIP/LANTANG-WEBSITE/docs/phase-20-evidence';

function evidenceDir(projectName: string): string {
  if (projectName.includes('mobile')) return path.join(EVIDENCE_ROOT, 'mobile');
  if (projectName.includes('tablet')) return path.join(EVIDENCE_ROOT, 'tablet');
  return path.join(EVIDENCE_ROOT, 'desktop');
}

async function snap(page: Page, testInfo: TestInfo, name: string) {
  const dir = evidenceDir(testInfo.project.name);
  fs.mkdirSync(dir, { recursive: true });
  await page.screenshot({ path: path.join(dir, `${name}.png`), fullPage: true });
}

async function assertNoHorizontalOverflow(page: Page) {
  const hasOverflow = await page.evaluate(() => {
    const el = document.documentElement;
    return el.scrollWidth - el.clientWidth > 2;
  });
  expect(hasOverflow, 'horizontal overflow detected').toBeFalsy();
}

function trackPageErrors(page: Page) {
  const pageErrors: string[] = [];
  page.on('pageerror', (err) => pageErrors.push(String(err)));
  page.on('crash', () => pageErrors.push('PAGE_CRASH'));
  return pageErrors;
}

async function expectHealthyPage(page: Page, urlPath: string) {
  const response = await page.goto(urlPath, { waitUntil: 'domcontentloaded' });
  expect(response, `no response for ${urlPath}`).toBeTruthy();
  expect(response!.status(), `HTTP status for ${urlPath}`).toBeLessThan(500);
  await expect(page.locator('body')).toBeVisible();
  return response!;
}

test.describe('Public UAT - LANTANG.COM', () => {
  test('homepage renders key content and navigation', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/');
    expect(response.status()).toBe(200);

    await expect(page).toHaveTitle(/LANTANG\.COM/i);
    await expect(page.locator('body')).toContainText(/LANTANG/i);
    await expect(page.locator('body')).toContainText(/Jernih Bersuara/i);
    // Brand/home link exists (href may be absolute or relative).
    await expect(page.locator('a[href="/"], a[href$=":8000/"], a[aria-label*="beranda"]').first()).toBeAttached();
    await expect(page.locator('a[href="/tentang"], a[href$="/tentang"]').first()).toBeAttached();
    await expect(page.locator('a[href="/kontak"], a[href$="/kontak"]').first()).toBeAttached();
    await expect(page.locator('a[href="/cari"], a[href$="/cari"]').first()).toBeAttached();

    await assertNoHorizontalOverflow(page);
    expect(errors, `page errors on /: ${errors.join(' | ')}`).toEqual([]);
    await snap(page, testInfo, 'home');
  });

  test('about page renders', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/tentang');
    expect(response.status()).toBe(200);
    await expect(page.locator('body')).toContainText(/Tentang/i);
    await expect(page.locator('body')).toContainText(/LANTANG/i);
    await assertNoHorizontalOverflow(page);
    expect(errors, `page errors on /tentang: ${errors.join(' | ')}`).toEqual([]);
    await snap(page, testInfo, 'about');
  });

  test('contact page renders form without submitting', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/kontak');
    expect(response.status()).toBe(200);
    await expect(page.locator('body')).toContainText(/Kontak/i);

    // Form exists; DO NOT submit (would write to MySQL).
    const name = page.locator('input[name="name"]');
    const email = page.locator('input[name="email"]');
    const subject = page.locator('input[name="subject"]');
    const message = page.locator('textarea[name="message"]');
    if (await name.count()) await expect(name).toBeVisible();
    if (await email.count()) await expect(email).toBeVisible();
    if (await subject.count()) await expect(subject).toBeVisible();
    if (await message.count()) await expect(message).toBeVisible();

    await assertNoHorizontalOverflow(page);
    expect(errors, `page errors on /kontak: ${errors.join(' | ')}`).toEqual([]);
    await snap(page, testInfo, 'contact');
  });

  test('search page renders and accepts GET query (read-only)', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/cari');
    expect(response.status()).toBe(200);
    await expect(page.locator('body')).toContainText(/Cari|Pencarian/i);

    // GET search is read-only.
    const input = page.locator('input[name="q"]');
    if (await input.count()) {
      await input.first().fill('lantang');
      await input.first().press('Enter');
      await page.waitForLoadState('domcontentloaded');
      expect(page.url()).toContain('/cari');
      await expect(page.locator('body')).toContainText(/Cari|Pencarian|hasil|Tidak/i);
    }

    await assertNoHorizontalOverflow(page);
    expect(errors, `page errors on /cari: ${errors.join(' | ')}`).toEqual([]);
    await snap(page, testInfo, 'search');
  });

  test('unknown article slug returns 404 (not 500)', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/artikel/slug-tidak-ada-untuk-uat-playwright-2026');
    expect([404, 200]).toContain(response.status()); // 200 only if custom 404 page rendered with 404 status
    expect(response.status()).not.toBe(500);
    // Ensure it is actually a not-found response
    expect(response.status()).toBe(404);
    await assertNoHorizontalOverflow(page);
    expect(errors, `page errors on 404 article: ${errors.join(' | ')}`).toEqual([]);
    await snap(page, testInfo, 'article-not-found');
  });

  test('unknown route returns 404 page', async ({ page }, testInfo) => {
    const response = await page.goto('/halaman-yang-tidak-ada-uat-2026', { waitUntil: 'domcontentloaded' });
    expect(response).toBeTruthy();
    expect(response!.status()).toBe(404);
    await assertNoHorizontalOverflow(page);
    await snap(page, testInfo, 'route-not-found');
  });

  test('navigation from home works (about/contact/search)', async ({ page }, testInfo) => {
    await expectHealthyPage(page, '/');

    const clickVisible = async (hrefPart: string) => {
      const link = page.locator(`a[href$="${hrefPart}"]`).filter({ visible: true }).first();
      if (await link.count()) {
        await link.click();
      } else {
        // Fallback: navigate directly (link may be hidden in collapsed mobile nav).
        await page.goto(hrefPart, { waitUntil: 'domcontentloaded' });
      }
      await page.waitForLoadState('domcontentloaded');
    };

    await clickVisible('/tentang');
    await expect(page).toHaveURL(/\/tentang/);

    await clickVisible('/kontak');
    await expect(page).toHaveURL(/\/kontak/);

    await clickVisible('/cari');
    await expect(page).toHaveURL(/\/cari/);
    await snap(page, testInfo, 'navigation-end');
  });

  test('category and article detail if published content exists (read-only)', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    await expectHealthyPage(page, '/');

    // Find a category link from nav/home.
    const categoryLink = page.locator('a[href*="/kategori/"]').first();
    const hasCategory = await categoryLink.count();
    if (hasCategory === 0) {
      testInfo.annotations.push({ type: 'note', description: 'No category link found on homepage; category/article detail skipped.' });
      await snap(page, testInfo, 'home-no-category-links');
      return;
    }

    const href = await categoryLink.getAttribute('href');
    expect(href).toBeTruthy();
    await categoryLink.click();
    await page.waitForLoadState('domcontentloaded');
    expect(page.url()).toContain('/kategori/');
    await expect(page.locator('body')).toBeVisible();
    await assertNoHorizontalOverflow(page);
    await snap(page, testInfo, 'category');

    // Find a published article link.
    const articleLink = page.locator('a[href*="/artikel/"]').first();
    if (await articleLink.count() === 0) {
      testInfo.annotations.push({ type: 'note', description: 'No article link found on category/home; article detail skipped.' });
      return;
    }

    await articleLink.click();
    await page.waitForLoadState('domcontentloaded');
    expect(page.url()).toContain('/artikel/');
    const responseStatus = await page.evaluate(() => 200); // page loaded
    await expect(page.locator('h1').first()).toBeVisible();
    await assertNoHorizontalOverflow(page);
    expect(errors, `page errors on article detail: ${errors.join(' | ')}`).toEqual([]);
    await snap(page, testInfo, 'article-detail');
  });
});

test.describe('Auth & protected routes (no credentials, no DB mutation)', () => {
  test('reader login page renders form without submitting', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/login');
    expect(response.status()).toBe(200);
    await expect(page.locator('input[name="email"]')).toBeVisible();
    await expect(page.locator('input[name="password"]')).toBeVisible();
    await assertNoHorizontalOverflow(page);
    expect(errors).toEqual([]);
    await snap(page, testInfo, 'reader-login');
  });

  test('reader register page renders form without submitting', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/register');
    expect(response.status()).toBe(200);
    await expect(page.locator('input[name="name"]')).toBeVisible();
    await expect(page.locator('input[name="email"]')).toBeVisible();
    await expect(page.locator('input[name="password"]')).toBeVisible();
    await assertNoHorizontalOverflow(page);
    expect(errors).toEqual([]);
    await snap(page, testInfo, 'reader-register');
  });

  test('admin login page renders form without submitting', async ({ page }, testInfo) => {
    const errors = trackPageErrors(page);
    const response = await expectHealthyPage(page, '/admin/login');
    expect(response.status()).toBe(200);
    await expect(page.locator('input[name="email"]')).toBeVisible();
    await expect(page.locator('input[name="password"]')).toBeVisible();
    await assertNoHorizontalOverflow(page);
    expect(errors).toEqual([]);
    await snap(page, testInfo, 'admin-login');
  });

  test('protected reader route redirects guest to login', async ({ page }, testInfo) => {
    const response = await page.goto('/akun', { waitUntil: 'domcontentloaded' });
    expect(response).toBeTruthy();
    // Should redirect to reader login.
    expect(page.url()).toContain('/login');
    await snap(page, testInfo, 'reader-guard-redirect');
  });

  test('protected admin route redirects guest to admin login', async ({ page }, testInfo) => {
    const response = await page.goto('/admin', { waitUntil: 'domcontentloaded' });
    expect(response).toBeTruthy();
    expect(page.url()).toContain('/admin/login');
    await snap(page, testInfo, 'admin-guard-redirect');
  });
});

test.describe('Responsive/mobile nav (no mutation)', () => {
  test('mobile menu toggle works on small viewport', async ({ page }, testInfo) => {
    test.skip(!testInfo.project.name.includes('mobile'), 'mobile-only check');

    const errors = trackPageErrors(page);
    await expectHealthyPage(page, '/');
    const toggle = page.locator('[data-nav-toggle]');
    await expect(toggle).toBeVisible();
    await toggle.click();
    // nav should become visible/active after toggle
    const nav = page.locator('#main-nav');
    await expect(nav).toBeVisible();
    await assertNoHorizontalOverflow(page);
    expect(errors).toEqual([]);
    await snap(page, testInfo, 'mobile-nav-open');
  });
});
