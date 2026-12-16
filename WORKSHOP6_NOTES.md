# Workshop 6: Styling with Tailwind CSS

Branch `Workshop6`, created from `Workshop5`.

## Running it

Tailwind is compiled by Vite, so Node.js (20.19 or newer) is needed as well as PHP.

```bash
npm install        # once, after cloning
npm run build      # compile the CSS into public/build
php artisan serve
```

While editing views, run `npm run dev` in a second terminal instead of `npm run build`. It
recompiles the CSS every time a file is saved and refreshes the browser.

`public/build` and `node_modules` are in `.gitignore`, so after cloning the repository the CSS
does not exist until `npm install` and `npm run build` have been run. Without it Laravel shows a
"Vite manifest not found" error.

## What changed

| Task | Files |
|---|---|
| 1. Tailwind setup | `vite.config.js` (already had the `@tailwindcss/vite` plugin), `resources/css/app.css`, `package-lock.json` |
| 2. Shared layout | `components/layouts/app.blade.php`: `@vite(...)` replaces the old `<link>` to `public/css/app.css`, which was deleted |
| 3. Navbar, footer, alert | `components/navbar.blade.php`, `components/footer.blade.php`, `components/alert.blade.php` |
| 4. Buttons | new `components/button.blade.php` (primary, secondary, danger); `components/delete-form.blade.php`; `public/js/helpers.js` |
| 5. Forms | `components/form-input.blade.php`, `components/form-textarea.blade.php`, new `components/form-select.blade.php`, `components/courses/form.blade.php`, `components/students/form.blade.php`, the four create/edit pages |
| 6. Tables and lists | `course/list.blade.php`, `student/list.blade.php` |
| 7. Detail pages | `course/detail.blade.php`, `student/detail.blade.php` |
| 8. Auth pages | `auth/login.blade.php`, `auth/register.blade.php` |

Nothing in `routes/`, `app/` or `database/` changed.

## Key ideas

**Utility-first.** Instead of writing a CSS rule such as `.btn { ... }` and using that class,
each element lists small single-purpose classes: `bg-blue-600 px-4 py-2 rounded-md text-white`.
Tailwind scans the files for the class names that are actually used and only puts those in the
compiled CSS.

**Where Tailwind looks for classes.** Tailwind v4 finds the Blade views on its own. The extra
`@source '../../public/js/*.js'` line in `resources/css/app.css` is needed because the delete
buttons and table rows built by JavaScript use classes that only appear in `public/js/helpers.js`.
Without it those classes would be missing from the compiled CSS.

**Mobile-first breakpoints.** Classes without a prefix apply at every width. `sm:` (640px and up),
`md:` (768px and up) and `lg:` (1024px and up) override them on larger screens. For example the
navbar is `flex-col md:flex-row`: stacked on a phone, one row from tablet width.

**Responsive tables.** A table cannot shrink below the width of its columns. Each table is wrapped
in `overflow-x-auto` and given a `min-w-[...]`, so on a phone the table scrolls sideways inside its
white panel while the page itself stays the width of the screen.

**Reusable components keep classes in one place.** `<x-button>` holds the three button styles, so
a colour change is made once. It renders an `<a>` when given an `href` (for links like Cancel and
Add Course) and a `<button>` otherwise. The JavaScript-built delete button in `helpers.js` uses the
same classes as `<x-button variant="danger" size="sm">`, so both look the same.

**Validation states.** `form-input`, `form-textarea` and `form-select` use `$errors->has($name)` to
switch the border from grey to red, and show the message in red underneath.

## Things kept the same on purpose

- Every element id that the Workshop 5 JavaScript uses (`course-search`, `course-results`,
  `student-table-body`, `student-previous`, `student-next`, `student-page` and the messages) is
  unchanged, so the Fetch search and pagination still work.
- The error message styling used to be the `error` class from the old stylesheet. The JavaScript now
  adds and removes `text-red-600` instead.
- The logout form keeps the `logout-form` class and is still a POST request with `@csrf`.
- The `inline-form` class on delete forms is kept so the forms can still be found by tests.

## Testing

Every page was captured at 375px (mobile), 768px (tablet) and 1280px (desktop) and measured: no
page is wider than the screen at any size, the navbar stacks on mobile and is a single row on tablet
and desktop, and both tables scroll sideways on mobile but fit on desktop. Login, validation,
creating, editing and deleting a course, the course search, student pagination and search, logout,
and the mobile navigation links were all tested again after the restyle. All 16 checks passed.
`php artisan test` also passes.
