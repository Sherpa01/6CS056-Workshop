# Workshop 3 – REST API

The backend now serves a **JSON REST API** for a mobile app, alongside the existing
web pages.

## Endpoints

Base URL: `http://127.0.0.1:8000/api`

| Method | URL | Controller method | Success status | Other statuses |
|---|---|---|---|---|
| GET | `/api/students` | `index` | 200 OK | |
| POST | `/api/students` | `store` | 201 Created | 422 validation failed |
| GET | `/api/students/{id}` | `show` | 200 OK | 404 not found |
| PUT/PATCH | `/api/students/{id}` | `update` | 200 OK | 422, 404 |
| DELETE | `/api/students/{id}` | `destroy` | 204 No Content | 404 |
| (same five) | `/api/courses...` | `Api\CourseController` | same | same |

See them all with `php artisan route:list --path=api`.

## New files

| File | Purpose |
|---|---|
| `routes/api.php` | `Route::apiResource()` for students and courses. Created by `php artisan install:api`. |
| `app/Http/Controllers/Api/StudentController.php`, `CourseController.php` | API controllers. They return JSON, never views. |
| `app/Http/Requests/Student/StoreStudentRequest.php`, `UpdateStudentRequest.php` | Validation rules for creating and updating a student |
| `app/Http/Requests/Course/StoreCourseRequest.php`, `UpdateCourseRequest.php` | Validation rules for creating and updating a course |
| `app/Http/Resources/StudentResource.php`, `CourseResource.php` | Decide exactly which fields appear in the JSON |
| `postman/Training-Institute-API.postman_collection.json` | Postman collection that tests every endpoint |

## Key ideas to be able to explain

**Why a separate `Api\StudentController`?** The web controller returns HTML pages and
redirects. The API controller returns JSON and status codes. Keeping them separate
means neither one has to handle both.

**`Route::apiResource` vs `Route::resource`.** `apiResource` leaves out `create` and
`edit`, because those routes only show HTML forms. A mobile app builds its own forms,
so the API has 5 routes instead of 7.

**Form Request classes.** The validation rules move out of the controller into their
own class. Laravel validates the request before the controller method runs.
- If validation fails, the API returns **422** with the error messages as JSON, and the
  web form redirects back showing the errors.
- `$request->validated()` returns only the fields that passed validation.
- `UpdateStudentRequest` reads the student from the URL with `$this->route('student')`,
  so the unique email check can ignore that student's own row.
- `authorize()` returns `true` for now, which means anyone may make the request.
  Authentication comes in a later workshop.

**API Resources.** `StudentResource` turns a Student model into JSON. It controls the
field names and format, such as `date_of_birth` as `Y-m-d` and the calculated `age`.
It also wraps the result in a `data` key. `StudentResource::collection(...)` does the
same for a list.

**Status codes used**

| Code | Meaning | When |
|---|---|---|
| 200 OK | Success | list, show, update |
| 201 Created | A new record was made | store: `->response()->setStatusCode(201)` |
| 204 No Content | Success, nothing to return | destroy: `response()->json(null, 204)` |
| 404 Not Found | No record with that id | route model binding cannot find the record |
| 422 Unprocessable Content | Invalid data | a Form Request's validation fails |

## Changes beyond the handout

1. **API route names.** The handout's `Route::apiResource('students', ...)` creates route
   names like `students.index`, the same as the web routes. The API routes load last, so
   their names win, and every `route('students.index')` link on the web pages started
   pointing to `/api/students` (the JSON). `routes/api.php` wraps the routes in
   `Route::name('api.')->group(...)`, so the API names are `api.students.index` and so
   on. The URLs are unchanged.
2. **Web controllers reuse the Form Requests.** The web `StudentController` and
   `CourseController` now use the same `StoreStudentRequest`/`UpdateStudentRequest`
   classes, and their private `rules()` methods were removed. This way the validation
   rules exist in one place for both the web and the API (DRY).
3. **The new course returns its database default.** `Api\CourseController@store`
   returns `$course->fresh()`. If `is_active` is not sent, the response shows the
   database default (`true`) instead of `null`.

## Testing with Postman

1. Start the app in the Ubuntu terminal:
   `cd ~/6CS056/laravel-app && php artisan serve`
2. In Postman, choose **Import**, then select
   `postman/Training-Institute-API.postman_collection.json`.
3. Open **Training Institute API** and run the requests from top to bottom. "Create
   student" saves the new id, so Show, Update and Delete then use that student.
4. Take a screenshot of each request and response for the report.

Every request sends `Accept: application/json`, which tells the server the client
wants JSON. This app returns JSON for every `/api/...` URL even without that header.
`php artisan install:api` added this with `shouldRenderJsonWhen(...)` in
`bootstrap/app.php`, so errors such as 404 and 422 come back as JSON instead of HTML
pages.
