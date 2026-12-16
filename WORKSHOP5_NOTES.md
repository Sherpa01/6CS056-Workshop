# Workshop 5 – Fetch Search and Pagination

Branch `Workshop5`, created from `Workshop4`.

## What was added

| Piece | File |
|---|---|
| Course search endpoint `GET /courses/search?search=...` | `CourseController::search()` |
| Student data endpoint `GET /students/data?search=...&page=...` | `StudentController::data()` |
| Routes (before the resource routes) | `routes/web.php` |
| Course search box + Fetch script | `resources/views/course/list.blade.php` |
| Student search, table, pagination + Fetch script | `resources/views/student/list.blade.php` |
| `escapeHtml()`, `csrfToken()`, `deleteForm()` helpers | `public/js/helpers.js` (loaded by the layout) |
| CSRF meta tag | `resources/views/components/layouts/app.blade.php` |
| 24 sample students | `database/seeders/StudentSeeder.php` |

## Key ideas

**Why the extra routes come first.** Laravel checks routes in order. If
`Route::resource('courses', ...)` came first, `/courses/search` would match
`/courses/{course}` and Laravel would look for a course with the id "search" (404).

**Authorization in search.** `search()` starts from `Course::query()` for an admin and from
`$request->user()->courses()` for a normal user, the same rule as `index()`. So a user can never
find another user's courses through the search endpoint, even by calling it directly.

**Page request vs data request.** `GET /students` only returns the Blade page
(`index()` does not query students). When the page has loaded, JavaScript calls
`GET /students/data?page=1`, and the same endpoint is used for every page and every search.

**Pagination with skip/take.**
- `total` = number of students matching the search
- `last_page` = `ceil(total / 10)` (at least 1), e.g. 47 students → 5 pages
- page *n* = `skip((n - 1) * 10)->take(10)`
- The JSON returns `students`, `current_page`, `last_page` (plus `total` and `per_page`).

**Debouncing.** Each keystroke clears the previous `setTimeout` and starts a new 300 ms one, so
the request is only sent once the user stops typing. Typing "Laravel" sends 1 request, not 7.

**AbortController.** Before each request the previous one is aborted, and the new request gets
`signal: controller.signal`. An aborted fetch throws an `AbortError`, which is ignored on
purpose. This stops an old, slow response from overwriting newer results.

**Error handling.** `fetch` only throws for network failures, so the code also checks
`response.ok`: a 401 says the session expired, any other non-2xx status shows
"The server could not ... (error N)". Network failures are caught in `catch` and show
"Could not reach the server". The table is cleared so old results are not left on screen.

**Searching starts from page 1.** The search listener always calls `loadStudents(1)`, so a search
made on page 3 does not ask for page 3 of the new results.

## Changes from the handout's code

- **`renderStudents()`:** in the handout, the "no students" branch builds the row and then
  `return;` returns nothing, so the table would show `undefined`. It now returns the row.
- **Escaping:** the handout puts `${course.name}` straight into HTML. A name such as
  `<img src=x onerror=...>` would run as code. All text from the server now goes through
  `escapeHtml()` first.
- **CSRF meta tag:** the handout's JavaScript reads `<meta name="csrf-token">`, but the layout did
  not have one, so the Delete buttons built by JavaScript would fail with 419. It is now in the
  layout.
- **Columns:** the JavaScript rows keep the same columns as the Blade rows (Active and Owner for
  courses, Delete for students), so the table looks the same before and after a search.
- The page label shows "Page 2 of 3" rather than only "Page 2".

## Test report

All 23 items in the handout's testing checklist were tested in the browser and passed. The Word
report and screenshots are in `submission/Workshop5/` on this computer (not committed).
