# Student CRUD App

A small PHP and MySQL application for learning the basic CRUD operations:

- **Create** a student
- **Read** the student list
- **Update** a student
- **Delete** a student

This project intentionally uses simple PHP pages so students can follow the complete path from a browser click to a database query and back to HTML.

## Requirements

- XAMPP with Apache and MySQL running
- PHP enabled in XAMPP
- A MySQL database named `crud_app`
- A `students` table with at least these columns:

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE
);
```

## How To Open The App

Place the project inside XAMPP's web folder:

```text
C:\xampp\htdocs\crud
```

Then open:

```text
http://localhost/crud/index.php
```

`index.php` is the entry page where a student is added.

## File Responsibilities

| File         | Responsibility                                                                    |
| ------------ | --------------------------------------------------------------------------------- |
| `db.php`     | Creates the PDO database connection. It also currently prints a connection toast. |
| `index.php`  | Displays the add form and inserts a new student when the form is submitted.       |
| `list.php`   | Reads all students and displays them in a table.                                  |
| `edit.php`   | Loads one student, displays its current values, and updates it.                   |
| `delete.php` | Deletes one student and redirects back to the list.                               |
| `script.js`  | Finds every `.toast`, waits three seconds, adds `.hide`, and removes the toast.   |
| `style.css`  | Controls page layout, buttons, table styles, and toast animations.                |

## The Main Request Flow

### 1. Adding a student

```text
Browser opens index.php
        |
        v
index.php displays the HTML form
        |
        | User clicks Add Student
        v
Browser sends POST data to index.php
        |
        v
index.php reads $_POST values
        |
        v
PDO prepared INSERT statement writes to MySQL
        |
        v
index.php stores a success message in $_SESSION['flash']
        |
        v
index.php redirects the browser to list.php
        |
        v
list.php reads the students and displays the flash toast
        |
        v
script.js hides the toast after three seconds
```

### 2. Viewing the list

1. The browser requests `list.php`.
2. `list.php` starts the session and includes `db.php`.
3. `db.php` creates `$pdo`, the shared database connection.
4. `list.php` runs a `SELECT` query.
5. `fetchAll(PDO::FETCH_ASSOC)` turns database rows into PHP arrays.
6. A `foreach` loop creates one table row for each student.
7. PHP sends the completed HTML to the browser.

### 3. Editing a student

The Edit link in `list.php` looks like this:

```text
edit.php?id=3
```

The flow is:

1. `list.php` puts the student's `id` into the URL.
2. `edit.php` reads the id from `$_GET['id']`.
3. `edit.php` selects that student from the database.
4. The form is filled with the existing values.
5. The user submits the form with POST.
6. `edit.php` runs an `UPDATE` query for that id.
7. `edit.php` redirects to `list.php` so the updated table is visible.

### 4. Deleting a student

The Delete link in `list.php` looks like this:

```text
delete.php?id=3
```

The flow is:

1. The browser asks the user for confirmation through JavaScript.
2. If the user confirms, the browser requests `delete.php?id=3`.
3. `delete.php` reads the id.
4. A prepared `DELETE` query removes that row.
5. `delete.php` redirects to `list.php`.
6. The list query runs again, so the deleted student is no longer shown.

## PHP Concepts Used

### `require_once`

```php
require_once 'db.php';
``` 

This loads another PHP file. `require_once` prevents the same file from being loaded more than once during one request. It lets multiple pages share the database connection code instead of copying it.

### `$_POST` and `$_GET`

- `$_POST` contains values submitted by a form.
- `$_GET` contains values from the URL query string.

Example:

```text
edit.php?id=3
```

The value `3` is available as `$_GET['id']`.

### Sessions and flash messages

A session stores data on the server between requests. This app uses a session to carry a one-time message across a redirect:

```php
$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Student added successfully!'
];
```

`list.php` displays the message and then removes it:

```php
unset($_SESSION['flash']);
```

That is why the toast appears after adding a student but does not appear again after refreshing the list.

### Redirects

```php
header('Location: list.php');
exit();
```

`header()` tells the browser to make a new request. `exit()` stops the current PHP script immediately. Always avoid printing output before a redirect because PHP may no longer be able to send HTTP headers.

### Prepared statements

```php
$stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);
```

The `?` is a placeholder. The value is supplied separately through `execute()`. This separates SQL instructions from user-controlled data and helps prevent SQL injection.

### Escaping HTML output

```php
htmlspecialchars($s['email'])
```

Database values may contain characters that have meaning in HTML. `htmlspecialchars()` converts those characters before displaying them. This helps prevent a stored value from being interpreted as HTML or JavaScript.

## How The Toast Works

1. `db.php` can print a database connection toast.
2. `list.php` can print a session flash toast.
3. Both use the `toast` CSS class.
4. `script.js` selects all elements matching `.toast`.
5. After three seconds, JavaScript adds the `hide` class.
6. `style.css` runs the `fadeOut` animation for `.toast.hide`.
7. After the 400ms animation, JavaScript removes the element from the page.

Important selector detail:

```javascript
".toast"; // every toast
".toast.success"; // one element with both classes
".toast .success"; // a .success child inside a .toast; not this markup
```

## CRUD Mapping

| Operation | Page                      | SQL                                 |
| --------- | ------------------------- | ----------------------------------- |
| Create    | `index.php`               | `INSERT INTO students ...`          |
| Read      | `list.php` and `edit.php` | `SELECT ...`                        |
| Update    | `edit.php`                | `UPDATE students SET ...`           |
| Delete    | `delete.php`              | `DELETE FROM students WHERE id = ?` |

## Important Learning Notes

### Why the redirects matter

After a successful POST, the app redirects to a GET page. This is the **Post/Redirect/Get** pattern. Without it, refreshing the browser could submit the same POST request again and create a duplicate student.

### Why the database code is shared

`db.php` follows the **Don't Repeat Yourself (DRY)** principle. The connection is written once and reused by pages that need it.

### Why this is still a beginner project

The app is intentionally kept small. For a production application, the next improvements would include:

- Move database credentials into environment variables.
- Validate and normalize input on the server.
- Avoid displaying raw database exception messages to users.
- Add CSRF protection to forms and delete actions.
- Add authentication and authorization.
- Use POST for delete actions instead of a GET link.
- Move the connection toast out of `db.php`, because an include should ideally create the connection without printing page output.
- Add tests for create, update, delete, and error cases.

## A Simple Debugging Method

When something does not work, trace the request in this order:

1. **Browser:** Did the click create the expected URL or form request?
2. **PHP input:** Is the expected key present in `$_POST` or `$_GET`?
3. **Database:** Did the prepared statement execute successfully?
4. **Session:** Was the flash message stored before redirecting?
5. **Redirect:** Did the target page load?
6. **HTML:** Is the expected element present in the page source?
7. **JavaScript:** Does the selector find the element?
8. **CSS:** Does the added class have the expected visual effect?

This order moves from the first possible failure to the last and prevents guessing.
#   c r u d _ p h p 
 
 