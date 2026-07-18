# People Database Toggle

A simple PHP and MySQL web application that stores a person's name and age, displays all saved records, and toggles each status value between `0` and `1` without reloading the page.

## Live Website

`https://faisal-web-database.freehosting.dev/`

## Features

- Add a name and age through an HTML form.
- Store submitted data in a MySQL database.
- Display all records in a table.
- Toggle the status between `0` and `1`.
- Update the displayed status immediately using JavaScript Fetch API.
- Validate user input and use prepared SQL statements.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- InfinityFree
- phpMyAdmin
- GitHub

## Database Table

Run the following SQL command in phpMyAdmin:

```sql
CREATE TABLE people (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);
```

## Project Files

- `index.php`: Main webpage and form.
- `style.css`: Page design.
- `script.js`: Adds records and toggles status without refreshing.
- `api.php`: Handles list, add, and toggle requests.
- `db.php`: Creates the database connection.
- `config.example.php`: Example database configuration.
- `database.sql`: SQL table creation command.

## Deployment Steps

1. Create an InfinityFree hosting account.
2. Create a MySQL database.
3. Open phpMyAdmin and create the `people` table using `database.sql`.
4. Copy `config.example.php` to `config.php` and enter the real database credentials.
5. Upload the project files to the `htdocs` folder in InfinityFree File Manager.
6. Open the website URL and test adding a record and toggling its status.

## Security Note

The real `config.php` file contains database credentials and must not be uploaded to a public GitHub repository. It is excluded through `.gitignore`.
