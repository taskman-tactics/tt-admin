---
paths:
  - 'app/Filament/**/*.php'
---

# Filament

## Sync Filament when model columns change
When adding or changing a model/DB column, update every Filament surface for that model in the same change: table columns, form/infolist schemas, global search attributes, factories/seeders, and related tests. Do not stop at migration + seeder.
