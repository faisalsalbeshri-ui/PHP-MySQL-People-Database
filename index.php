<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>People Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card">
            <h1>People Database</h1>
            <p class="subtitle">Add a person, save the data in MySQL, and toggle the status instantly.</p>

            <form id="personForm" class="person-form">
                <label>
                    Name
                    <input id="name" name="name" type="text" maxlength="100" required placeholder="Enter name">
                </label>

                <label>
                    Age
                    <input id="age" name="age" type="number" min="1" max="120" required placeholder="Enter age">
                </label>

                <button type="submit">Submit</button>
            </form>

            <p id="message" class="message" aria-live="polite"></p>
        </section>

        <section class="card table-card">
            <h2>Saved Records</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="peopleTableBody">
                        <tr><td colspan="5">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>
