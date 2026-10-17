---
paths:
  - 'tests/Browser/**/*.php'
---

# Browser

## Filament Pest browser form selectors
Filament HTML field ids use the `form.*` prefix (e.g. `form.name`), but Livewire page state lives on `data.*`. Pest treats dotted names like `form.name` as CSS class selectors—always fill with `[id="form.name"]`. Searchable Selects are non-native; set them via Livewire `component.set('data.field', value)` on the page component that exposes `data.name`, not the first `[wire:id]` (often Topbar). Prefer `button.fi-btn.fi-color-primary[type="submit"]` over clicking text `Create` (breadcrumb collision).
