# Workshop 2 – MVC and DRY

The app behaves exactly as in Workshop 1, but the code is reorganised. It also has a
navbar and footer on every page.

## Where everything lives now

| Layer | Files | Job |
|---|---|---|
| Routes | `routes/web.php` | Maps URLs to controller methods. There are two `Route::resource` lines and no logic. |
| Controllers | `app/Http/Controllers/StudentController.php`, `CourseController.php` | Receive the request, validate it, ask the model for data and return a view |
| Models | `app/Models/Student.php`, `Course.php` | The data: fillable fields, casts and the `age` accessor |
| Views | `resources/views/student/*`, `course/*` | The HTML for each page |
| Components | `resources/views/components/*` | Reusable parts: layout, navbar, footer, alert, form fields, delete button, shared forms |
| CSS | `public/css/app.css` | Styling for every page |

Request flow: **Browser → Route → Controller → Model → MySQL → Model → Controller → View → Browser**

## What changed from Workshop 1, and why

| Workshop 1 problem | Workshop 2 fix |
|---|---|
| Every route was a closure in `web.php` | Seven controller methods per resource: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy` |
| 14 separate route lines | `Route::resource('students', ...)` creates all 7 routes and their names |
| `Student::findOrFail($id)` repeated in 4 methods | **Route model binding**: `show(Student $student)` makes Laravel find the record, or return a 404 |
| Validation rules written twice | One private `rules()` method per controller |
| Hard-coded URLs such as `/students/create` | Named routes: `route('students.create')` |
| `<!DOCTYPE html>`, `<head>` and the error block in every page | One layout component, `<x-layouts.app>` |
| Create and edit forms almost identical | One shared form component per resource, `<x-students.form>` and `<x-courses.form>` |
| The delete form repeated in every list | `<x-delete-form :action="..." />` |

## Key ideas to be able to explain

**MVC.** Each layer has one job. The controller never builds HTML, and the view never
queries the database.

**DRY.** Every piece of code exists in one place. For example, change the footer text
in `components/footer.blade.php` and every page changes.

**`Route::resource`.** One line creates the 7 standard CRUD routes. Run
`php artisan route:list --except-vendor` to see them: 7 for students and 7 for courses.

**Route model binding.** The route parameter `{student}` matches the method parameter
`Student $student`, so Laravel loads that record automatically. If no record has that
id, Laravel returns a 404 page.

**`rules(?Student $student = null)`.** When creating, `$student` is `null`, so
`ignore($student?->id)` ignores nothing. When updating, it ignores the student's own
row, so keeping the same email passes the unique check.

**Casts.** `'date_of_birth' => 'date'` turns the value into a date object. This
allows `->format('d M Y')` on the details page and `->format('Y-m-d')` for the date input.
`'is_active' => 'boolean'` gives `true`/`false` instead of `1`/`0`.

**Accessor.** `age()` creates a virtual `$student->age` attribute. There is no `age`
column; the value is calculated from the date of birth.

**Components and `@props`.** `@props` lists a component's inputs. A `:` before an
attribute, as in `:value="$student->name"`, passes a PHP value instead of plain text.
Any other attributes, such as `min` or `step`, are passed on to the `<input>` through
`{{ $attributes }}`.

**Slot.** Whatever you put between `<x-layouts.app>` and `</x-layouts.app>` is shown
where the layout prints `{{ $slot }}`.

**Hidden `is_active` field.** An unticked checkbox sends nothing, so a hidden input
sends `0` first. When the box is ticked, its `1` replaces that value.

## Note on the handout

The handout uses two different layout styles:

- Steps 13–14 build a **component layout**: `components/layouts/app.blade.php`,
  `<x-navbar />`, `<x-footer />` and `<x-students.form>`.
- Step 15 and the final structure use the **older style**: `@extends('layouts.app')`,
  `partials/navbar.blade.php` and `@include('course._form')`. Those files are never
  created in the handout, so the Step 15 course views would fail.

This project uses the component style from Steps 13–14 for **both** Students and
Courses, so there is only one layout. `<x-layouts.app>` is the component version of
`layouts.app`, and `<x-courses.form>` replaces `course/_form.blade.php`. It does the
same job: one form shared by create and edit.

## Run it

```bash
cd ~/6CS056/laravel-app
php artisan serve
```

Then open http://127.0.0.1:8000/students and http://127.0.0.1:8000/courses.
