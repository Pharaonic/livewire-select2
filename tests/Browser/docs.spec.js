import { expect, test } from '@playwright/test'
import { pick, rendered, settle, widget, widgets } from './helpers.js'

// The minimal path from docs/sections/02-installation.md and 03-basic-usage.md:
// the documented layout, component, view, and full-page component route.
const property = (page, name) => page.evaluate((key) => {
    const id = document.querySelector('[wire\\:id]').getAttribute('wire:id')

    return window.Livewire.find(id).get(key)
}, name)

test('runs the documented Basic Usage example', async ({ page }) => {
    await page.goto('/profile')
    await widgets(page, 2)

    const [country, languages] = ['select[wire\\:model="country"]', 'select[wire\\:model="languages"]']
    await page.evaluate(([one, many]) => {
        document.querySelector(one).id = 'country'
        document.querySelector(many).id = 'languages'
    }, [country, languages])

    expect(await widget(page, 'country')).toBe('2')
    await expect(rendered(page, 'country')).toContainText('Jordan')
    expect(await widget(page, 'languages')).toEqual(['ar'])

    await pick(page, 'country', 'Egypt')
    await expect.poll(() => property(page, 'country')).toBe('1')

    await pick(page, 'languages', 'English')
    await expect.poll(() => property(page, 'languages')).toEqual(['ar', 'en'])
    await settle(page)
})
