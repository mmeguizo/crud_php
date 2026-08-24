# Beginner PHP CRUD Quiz

This quiz is based on the Student CRUD App in this repository. You do not
need previous PHP knowledge. Read the questions first, then inspect the files
when a question asks you to do so.

## Helpful vocabulary

- **Browser:** The program used to visit a website.
- **Server:** The computer that runs PHP and sends a response to the browser.
- **Database:** Organized data stored so a program can save and retrieve it.
- **CRUD:** Create, Read, Update, Delete.
- **SQL:** The language used to work with a database.
- **PHP:** A language that runs on the server and can create HTML.
- **HTML:** The structure of a web page.
- **JavaScript:** Code that runs in the browser.

## Part 1: The big picture

1. What type of information does this app store?
   - A. Recipes
   - B. Students
   - C. Weather reports
   - D. Products

2. What does CRUD stand for?
   - A. Copy, Run, Upload, Download
   - B. Create, Read, Update, Delete
   - C. Connect, Replace, Undo, Display
   - D. Create, Render, Use, Debug

3. Match each CRUD operation with its purpose:

   | Operation | Purpose |
   | --- | --- |
   | Create | ___ |
   | Read | ___ |
   | Update | ___ |
   | Delete | ___ |

   A. Change existing data  
   B. Add new data  
   C. Remove data  
   D. View or retrieve data

4. Which file is the entry page where a new student is added?

5. Which file displays all students in a table?

## Part 2: Opening and using the app

6. Name the two XAMPP services that should be running.

7. What database name does this project expect?

8. What URL is shown in the README for opening the app?

9. Put these steps in the correct order when adding a student:

   - ___ The browser sends a POST request.
   - ___ The user fills in the form.
   - ___ PHP executes an INSERT query.
   - ___ The browser opens `index.php`.
   - ___ PHP redirects to `list.php`.

10. Why does the form use `method="POST"` instead of putting the form values
    in the URL?

## Part 3: Reading simple PHP

11. In PHP, what do the characters `<?php` indicate?

12. What does this line do?

   ```php
   require_once 'db.php';
   ```

13. What is the purpose of `$_POST` in `index.php`?

14. What is the purpose of `$_GET['id']` in `edit.php?id=3`?

15. What value does `$id` receive in this line when the URL has no `id`?

   ```php
   $id = $_GET['id'] ?? null;
   ```

16. What does `foreach ($students as $s)` help the page do?

17. What does `<?= ... ?>` do in an HTML section of a PHP file?

18. In this expression, what two values are joined together?

   ```php
   $s['first_name'] . ' ' . $s['last_name']
   ```

## Part 4: Database and SQL

19. Which file creates the shared PDO database connection?

20. What does PDO help PHP communicate with in this project?

21. Match each SQL command to its job:

   | SQL command | Job |
   | --- | --- |
   | `INSERT` | ___ |
   | `SELECT` | ___ |
   | `UPDATE` | ___ |
   | `DELETE` | ___ |

   A. Find or read rows  
   B. Add a row  
   C. Change a row  
   D. Remove a row

22. In this query, what does the `?` represent?

   ```php
   $pdo->prepare('DELETE FROM students WHERE id = ?');
   ```

23. Why is the value supplied separately with `execute([$id])`?

24. What is the primary key column in the `students` table?

25. What does `AUTO_INCREMENT` do for the `id` column?

26. Why must every student have a different email address?

## Part 5: Following edit and delete links

27. What information is sent by this link?

   ```text
   edit.php?id=3
   ```

28. Which SQL operation does `edit.php` perform after the edit form is
    submitted?

29. Which SQL operation does `delete.php` perform?

30. What happens after `delete.php` finishes deleting a student?

31. What does the JavaScript `confirm()` call do before a delete request?

## Part 6: Sessions, redirects, and messages

32. What does `session_start()` allow PHP to do?

33. Why does `index.php` store a message in `$_SESSION['flash']`?

34. Which page displays the flash message after a successful insert?

35. Why does `list.php` call `unset($_SESSION['flash'])`?

36. What do these two lines accomplish?

   ```php
   header('Location: list.php');
   exit();
   ```

37. In your own words, explain why redirecting after a successful POST helps
    prevent duplicate submissions when the user refreshes the page.

## Part 7: HTML, JavaScript, and safety

38. What does the HTML `required` attribute do for the form?

39. Why does the email input use `type="email"`?

40. What does this JavaScript selector find?

   ```javascript
   document.querySelectorAll(".toast")
   ```

41. How long does `script.js` wait before adding the `hide` class?

42. What does `htmlspecialchars()` do before a database value is displayed in
    HTML?

43. Which is safer for SQL values?
   - A. Building a query by concatenating user input
   - B. Using a prepared statement and `execute()`

44. Name one improvement listed in the README that would make this beginner
    project more suitable for production.

## Part 8: Code-reading challenge

Read this simplified code and answer the questions:

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $stmt = $pdo->prepare('INSERT INTO students (first_name) VALUES (?)');
    $stmt->execute([$name]);
    header('Location: list.php');
    exit();
}
```

45. Which request method enters the `if` block?

46. Where does `$name` come from?

47. Does the query create, read, update, or delete data?

48. Why is `exit()` placed after `header()`?

49. What file will the browser request next?

## Answer key

1. B  
2. B  
3. Create-B, Read-D, Update-A, Delete-C  
4. `index.php`  
5. `list.php`  
6. Apache and MySQL  
7. `crud_app`  
8. `http://localhost/crud/index.php`  
9. Browser opens `index.php`; user fills in the form; browser sends POST;
   PHP executes INSERT; PHP redirects to `list.php`  
10. POST sends form data in the request body rather than exposing it in the
    URL.  
11. The beginning of PHP code.  
12. It includes `db.php` once so the page can use the database connection.  
13. It contains values submitted by the form.  
14. It reads the student id from the URL.  
15. `null`  
16. It repeats the table-row HTML once for each student.  
17. It prints the value inside the HTML response.  
18. The first name, a space, and the last name.  
19. `db.php`  
20. The MySQL database.  
21. INSERT-B, SELECT-A, UPDATE-C, DELETE-D  
22. A placeholder for a value that will be supplied later.  
23. It keeps SQL instructions separate from user-controlled data and helps
    prevent SQL injection.  
24. `id`  
25. It automatically chooses the next id for a new row.  
26. The table defines `email` as `UNIQUE`.  
27. It sends the number `3` as the `id` query parameter to `edit.php`.  
28. `UPDATE`  
29. `DELETE`  
30. It redirects the browser to `list.php`.  
31. It asks the user to confirm before continuing.  
32. It lets PHP preserve session data between requests.  
33. To carry a one-time success or error message across a redirect.  
34. `list.php`  
35. So the message is shown once instead of on every refresh.  
36. They redirect the browser and stop the current script.  
37. The refresh becomes a new GET request for the list instead of resending the
    original form POST.  
38. It asks the browser to require a value before submitting.  
39. It enables basic browser validation for an email-shaped value.  
40. Every element with the `toast` class.  
41. Three seconds.  
42. It escapes special characters so stored text is not interpreted as HTML or
    JavaScript.  
43. B  
44. Examples include server-side validation, environment variables for
    credentials, CSRF protection, authentication, or tests.  
45. `POST`  
46. From `$_POST['name']`, submitted by the form.  
47. Create  
48. To stop the script so it does not continue sending output after the
    redirect.  
49. `list.php`

## Discussion prompts

- Which CRUD operation would be hardest to implement first, and why?
- What could happen if the app displayed database error messages to everyone?
- How would you change the delete link so deletion used a form and POST?
- Draw the request flow for editing a student, from clicking the link to
  seeing the updated list.
