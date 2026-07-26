# FGL Nexus — UI Component Library (FGL-TASK-005)

Reusable, presentation-only Blade components under `resources/views/components/ui`.
No controllers, routes, database changes, or business logic are included —
these components render markup and accept data via props/slots only.

**Stack:** Tailwind CSS v4 utility classes, Alpine.js for interactive
components (Modal, Dropdown, Alert dismiss, Toast), ARIA attributes on all
interactive/semantic elements, `dark:` variants throughout.

> Dark mode: components use Tailwind's `dark:` variant. If your project
> wants dark mode toggled by a class (rather than OS preference), add
> `@custom-variant dark (&:where(.dark, .dark *));` to your `app.css` per
> Tailwind v4's dark-mode docs. No change to these components is needed
> either way.

---

## Components

| Component | File | Notes |
|---|---|---|
| Button | `ui/button.blade.php` | variants, sizes, loading state, link or button |
| Card | `ui/card.blade.php` | header/body/footer slots |
| Input | `ui/input.blade.php` | label, hint, auto error binding |
| Textarea | `ui/textarea.blade.php` | label, hint, auto error binding |
| Select | `ui/select.blade.php` | `options` array or raw `<option>` slot |
| Checkbox | `ui/checkbox.blade.php` | label + hint/error |
| Badge | `ui/badge.blade.php` | status pill, 6 variants |
| Alert | `ui/alert.blade.php` | banner, optional dismiss (Alpine) |
| Modal | `ui/modal.blade.php` | Alpine dialog, opened via `$dispatch('open-modal', name)` |
| Table | `ui/table.blade.php` | responsive scroll wrapper, `head`/default slots |
| Dropdown | `ui/dropdown.blade.php` + `ui/dropdown/item.blade.php` | Alpine menu, trigger/default slots |
| Breadcrumb | `ui/breadcrumb.blade.php` | `items` array |
| Pagination | `ui/pagination.blade.php` | renders any Laravel `Paginator` instance |
| Spinner | `ui/spinner.blade.php` | loading indicator, 4 sizes |
| Empty State | `ui/empty-state.blade.php` | icon + title + description + action slot |
| Toast | `ui/toast.blade.php` | global notification stack, mount once per layout |

Existing pre-Sprint components (unchanged): `ui/icon.blade.php`, `ui/stat-card.blade.php`, `ui/page-heading.blade.php`.

---

## Usage examples

### Button
```blade
<x-ui.button>Save</x-ui.button>
<x-ui.button variant="danger" size="sm">Delete</x-ui.button>
<x-ui.button variant="outline" href="{{ route('dashboard') }}">Cancel</x-ui.button>
<x-ui.button type="submit" :loading="$saving ?? false">Submit</x-ui.button>
```

### Card
```blade
<x-ui.card>
    <x-slot:header>
        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Berths</h2>
        <x-ui.button size="sm" variant="ghost">Add</x-ui.button>
    </x-slot:header>

    Card body content.

    <x-slot:footer>
        <x-ui.button size="sm" variant="outline">View all</x-ui.button>
    </x-slot:footer>
</x-ui.card>
```

### Input / Textarea / Select / Checkbox
```blade
<x-ui.input name="email" label="Email address" type="email" required />
<x-ui.textarea name="notes" label="Internal notes" rows="6" />

<x-ui.select
    name="status"
    label="Status"
    :options="['active' => 'Active', 'inactive' => 'Inactive']"
    :selected="$berth->status ?? null"
    placeholder="Select a status"
/>

<x-ui.checkbox name="is_active" label="Active" :checked="$berth->is_active ?? false" />
```
All three auto-bind to Laravel's `$errors` bag by matching `name` — no
manual `@error` blocks needed, though `error="..."` can still be passed
explicitly.

### Badge / Alert
```blade
<x-ui.badge variant="success">Active</x-ui.badge>

<x-ui.alert variant="success" title="Saved">
    The berth was updated successfully.
</x-ui.alert>

<x-ui.alert variant="error" dismissible>
    Something went wrong. Please try again.
</x-ui.alert>
```

### Modal
```blade
<x-ui.button x-on:click="$dispatch('open-modal', 'confirm-delete')">
    Delete
</x-ui.button>

<x-ui.modal name="confirm-delete" title="Delete berth?">
    This action cannot be undone.

    <x-slot:footer>
        <x-ui.button variant="ghost" x-on:click="$dispatch('close-modal', 'confirm-delete')">Cancel</x-ui.button>
        <x-ui.button variant="danger">Delete</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
```

### Table
```blade
<x-ui.table caption="List of berths">
    <x-slot:head>
        <th scope="col" class="px-4 py-3">Berth</th>
        <th scope="col" class="px-4 py-3">Status</th>
        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
    </x-slot:head>

    @foreach ($berths as $berth)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $berth->code }}</td>
            <td class="px-4 py-3"><x-ui.badge variant="success">Active</x-ui.badge></td>
            <td class="px-4 py-3 text-right"><x-ui.button size="sm">Edit</x-ui.button></td>
        </tr>
    @endforeach
</x-ui.table>

<x-ui.pagination :paginator="$berths" />
```

### Dropdown
```blade
<x-ui.dropdown>
    <x-slot:trigger>
        <x-ui.button variant="ghost" size="sm">Actions</x-ui.button>
    </x-slot:trigger>

    <x-ui.dropdown.item href="{{ route('dashboard') }}">Edit</x-ui.dropdown.item>
    <x-ui.dropdown.item danger x-on:click="$dispatch('open-modal', 'confirm-delete')">Delete</x-ui.dropdown.item>
</x-ui.dropdown>
```

### Breadcrumb
```blade
<x-ui.breadcrumb :items="[
    ['label' => 'Dashboard', 'href' => route('dashboard')],
    ['label' => 'Berths', 'href' => route('dashboard')],
    ['label' => 'A-014'],
]" />
```

### Spinner / Empty State
```blade
<x-ui.spinner size="lg" class="text-indigo-600" />

<x-ui.empty-state
    icon="anchor"
    title="No berths yet"
    description="Get started by adding the first berth to this marina."
>
    <x-ui.button variant="primary">Add berth</x-ui.button>
</x-ui.empty-state>
```

### Toast
Mount once, typically in `layouts/app.blade.php` right before `</body>`:
```blade
<x-ui.toast />
```
Trigger from anywhere:
```blade
<button x-on:click="$dispatch('toast', { message: 'Berth saved', variant: 'success' })">
    Save
</button>
```

---

## Design tokens used

- **Primary:** indigo-600 / indigo-500 (hover)
- **Semantic:** green (success), red (danger/error), amber (warning), blue (info), gray (neutral)
- **Radius:** `rounded-md` (controls), `rounded-lg` (surfaces: card, table, modal)
- **Focus:** `focus-visible:outline` / `focus:ring-2 focus:ring-indigo-600` on all interactive elements
- **Dark mode:** every component ships `dark:` variants; no separate dark-mode component set

## Accessibility notes

- Form fields (`input`, `textarea`, `select`, `checkbox`) associate `label` via `for`/`id` and wire `aria-describedby` to hint/error text, `aria-invalid` on error.
- `modal` sets `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, closes on `Escape` and outside click.
- `dropdown` sets `aria-haspopup`, `aria-expanded`, `role="menu"`/`role="menuitem"`, closes on outside click and `Escape`.
- `alert` and `toast` use `role="alert"` / `role="status"` and `aria-live="polite"` so screen readers announce them.
- `breadcrumb` uses `<nav aria-label="Breadcrumb">` and `aria-current="page"` on the active crumb.
- `spinner` exposes an `sr-only` label; decorative SVG is `aria-hidden`.

## Not included (out of scope per task)

No controllers, routes, migrations, or business logic were added or modified.
`pagination` reads standard paginator methods for presentation only and
performs no querying itself.
