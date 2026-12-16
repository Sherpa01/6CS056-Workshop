# Workshop 4 – Authentication and Authorization

Branch `Workshop4`, started from `Workshop2` as the handout asks.

## Authentication vs authorization

- **Authentication** – *who are you?* Register, log in, log out (`AuthController`).
- **Authorization** – *what are you allowed to do?* The `manage-course` Gate decides
  whether the logged-in user may touch a particular course.

## What was added

| Piece | File |
|---|---|
| Register / login / logout logic | `app/Http/Controllers/AuthController.php` |
| Login and register pages | `resources/views/auth/login.blade.php`, `register.blade.php` |
| `role` column (default `user`) | `database/migrations/..._add_role_to_user.php` |
| `user_id` foreign key on courses | `database/migrations/..._add_user_id_foreign_key_in_course.php` |
| Admin account | `database/seeders/AdminSeeder.php` (called from `DatabaseSeeder`) |
| Relationships | `User::courses()` (hasMany), `Course::user()` (belongsTo) |
| The Gate | `app/Providers/AppServiceProvider.php` |
| Owner-aware course logic | `app/Http/Controllers/CourseController.php` |
| Route protection | `routes/web.php` (`guest` and `auth` middleware groups) |
| Navbar with `@auth` / `@guest` | `resources/views/components/navbar.blade.php` |

## How each requirement is met

**Registration**
- Validates name, email (unique in `users`), password (min 8) and `password_confirmation`
  (the `confirmed` rule).
- The password is hashed by the `'password' => 'hashed'` cast on the `User` model, so plain
  text is never stored.
- The role is set by the controller (`'role' => 'user'`). Only validated fields are used, so a
  `role=admin` field sent from the browser is ignored.
- After registering, `Auth::login($user)` logs the user in and the session is regenerated.

**Login**
1. `$request->validate()` checks the email and password are present.
2. `Auth::attempt($credentials)` compares the email and the hashed password.
3. `$request->session()->regenerate()` issues a new session id (prevents session fixation).
4. `redirect()->intended(...)` goes to the page the user originally wanted, or Courses.
5. On failure the same message is shown for a wrong password and an unknown email, so the
   form never reveals which emails are registered.

**Logout** (POST only, with `@csrf`)
- `Auth::logout()`, then `session()->invalidate()` destroys the session and
  `session()->regenerateToken()` issues a new CSRF token.

**Protecting routes**
- `guest` group: `/login`, `/register`. A logged-in user who opens them is sent to Courses
  (`redirectUsersTo` in `bootstrap/app.php`).
- `auth` group: all Course and Student routes and `/logout`. A guest is sent to the route
  named `login`, which is why the `showLogin` route must have `->name('login')`.
- `/` sends logged-in users to Courses and guests to the login page.

**Course ownership**
- `store` uses `$request->user()->courses()->create($validated)`, so `user_id` always comes
  from the logged-in user. `user_id` is not in `$fillable` or the validation rules, so a
  `user_id` sent from the browser can never be saved.
- `index`: the admin sees `Course::latest()`, a user sees `$request->user()->courses()->latest()`.
- `show`, `edit`, `update` and `destroy` all call `Gate::authorize('manage-course', $course)`
  first, which returns **403 This action is unauthorized** when the rule fails.
- The course list and detail pages show the owner's name.

**Students** are shared: every logged-in user can manage all students, so the Student
controller only needs the `auth` middleware, not a Gate.

## Changes from the handout's code

- **AdminSeeder:** the handout passes all four fields in a single array to
  `updateOrCreate`, so they are all used to *search* for the admin. The password hash is
  different every time, so the search never matches and running `db:seed` a second time tries
  to insert a second admin with the same email and fails. The seeder now searches by email
  only and puts the other values in the second array, so it can be run any number of times.
- The POST routes for login and register are named `login.store` and `register.store`; the GET
  routes keep the names `login` and `register`.
- `tests/Feature/ExampleTest.php` expected `/` to return 200. It now checks that a guest is
  redirected to the login page.
- As the handout says, the existing courses were deleted before adding `user_id`, because
  old courses had no owner.

## Admin account

Created by `php artisan db:seed`: **admin@example.com** (password as in the handout's seeder).

## Test report

All 12 test cases from section 14 were run in the browser and passed. The Word report and the
screenshots are in `submission/Workshop4/` on this computer (that folder is not committed).
