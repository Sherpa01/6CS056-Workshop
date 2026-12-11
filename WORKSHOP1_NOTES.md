# Workshop 1 – Notes

## What was built

| Resource | URL | Method | What it does |
|---|---|---|---|
| Student | `/students` | GET | List all students |
| | `/students/create` | GET | Show the create form |
| | `/students` | POST | Validate and save a new student |
| | `/students/{id}` | GET | Show one student |
| | `/students/{id}/edit` | GET | Show the edit form |
| | `/students/{id}` | PUT | Validate and update a student |
| | `/students/{id}` | DELETE | Delete a student |
| Course | `/courses` ... | same seven routes | Same operations for courses |

Files: `routes/web.php`, `app/Models/Student.php`, `app/Models/Course.php`,
`database/migrations/*_create_students_table.php`, `*_create_courses_table.php`,
`resources/views/student/*.blade.php`, `resources/views/course/*.blade.php`.

Database: MySQL `WorkshopDB` (settings in `.env`).

## Fixes to the workshop handout code

The handout's snippets don't quite line up, so these were corrected:

- The create routes in the handout are `/student/create` and `POST /student`, but the
  form and links use `/students/...`. Everything now uses `/students`.
- `redirect()->route('students.index')` needs a route with that name, so the list
  route has `->name('students.index')`.
- The update route uses `Rule::unique(...)`, which needs `use Illuminate\Validation\Rule;`.
- The create route now also checks `unique:students,email`. Without it, a duplicate
  email crashes with a database error instead of showing a validation message.
- `/students/create` is defined before `/students/{id}`. Otherwise Laravel would treat
  "create" as an id.

## Course-specific details

- `difficulty` is a MySQL `ENUM('Easy','Medium','Hard')`. It is validated with
  `Rule::in(Course::DIFFICULTIES)` and shown as a `<select>`.
- `is_active` is a boolean. An unticked checkbox sends nothing, so each form has a
  hidden `is_active=0` field before the checkbox. When the box is ticked, its `1`
  replaces the hidden value.
- `fee` is `DECIMAL(10,2)`. The model casts it with `'decimal:2'` so it keeps its precision.

## Answers to the "things to understand" questions

**What does `old('name')` do?**
When validation fails, Laravel redirects back to the form and flashes the submitted
input to the session. `old('name')` reads that value so the user doesn't have to retype
everything. `old('name', $student->name)` falls back to the saved value when there is
no old input, which is the case when the edit form is first opened.

**Why is POST used in the form method?**
POST sends the data in the request body, not the URL, and it signals that the request
changes data on the server. GET should only read data. It also puts the data in the URL,
where browser history and logs can record it, and the browser may repeat a GET request.

**`Request $request`, `$request->input()`, `Student::create()`**
Laravel injects the parsed HTTP request into the route. `input()` reads form fields from it.
`Student::create($data)` runs an `INSERT INTO students ...` using only the `$fillable` fields.

**Why `$fillable`?**
It protects against mass assignment. Only the listed fields can be set by
`create()`/`update()`, so a user can't add extra fields to the form, such as `id`, and
have them saved.

**`session('success')`: where does it come from?**
`redirect(...)->with('success', '...')` flashes the message into the session for exactly
one next request. The list or detail page reads it with `session('success')`. After that
request, the message is gone, so refreshing the page doesn't show it again.

**Where does `$students` come from in the list view?**
The route runs `Student::all()` and passes the result as `view('student.list', ['students' => $students])`.
Each key in that array becomes a variable in the Blade file.

**`@forelse` / `@empty` / `@endforelse`**
A `foreach` loop with a built-in "no items" case. If `$students` is empty, the `@empty`
block runs. Here it shows "No students found."

**`{{ $student->name }}`**
Prints the value with HTML escaping (`htmlspecialchars`). This prevents XSS: a name like
`<script>` is shown as text, not run as code.

**`@csrf`**
Adds a hidden `_token` field. Laravel rejects POST, PUT and DELETE requests without a
valid token (error 419). This stops other websites from submitting forms to the app
on the user's behalf (Cross-Site Request Forgery).

**`@method('PUT')` / `@method('DELETE')`**
HTML forms only support GET and POST. `@method` adds a hidden `_method` field. The browser
sends a POST request, and Laravel routes it as PUT or DELETE. This is called method spoofing.

**`findOrFail($id)`**
Returns the record, or responds with 404 Not Found if no record has that id.
For example, `/students/999` shows a 404 page.

**`Rule::unique('students')->ignore($student->id)`**
When you update a student without changing their email, the email already exists, but
it belongs to that same student. `ignore()` leaves the current row out of the uniqueness check.

## Run it

```bash
cd ~/6CS056/laravel-app
php artisan serve
```

Open http://127.0.0.1:8000/students and http://127.0.0.1:8000/courses.

## Still to do (needs your own accounts)

1. GitHub: create the repo and branch from the GitHub Guideline, then
   `git add .`, `git commit -m "Complete Workshop 1 CRUD"`, `git push origin workshop1`.
2. Deploy to the student server by following the Student Server Guideline.
