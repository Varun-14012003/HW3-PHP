<?php

include 'db.php';
$result = $conn->query('select * from tasks');
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Dashboard</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <nav class="navbar bg-body-tertiary">
                <div class="container">
                    <span class="navbar-brand">Project Management System</span>
                    <div class="d-flex align-items-center">
                        <span class="navbar-text me-3">Hello <?= ($_SESSION['username']) ?></span>
                        <a href="task_session_functionality.php" class="btn btn-outline-primary me-2">Task Session</a>
                        <a href="logout.php" class="btn btn-outline-success">Logout</a>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <h3 class="text-center p-4">Welcome, <?= ($_SESSION['username']) ?>!</h3>
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="m-0">Current Projects</h4>
                    <a href="insert.php" class="btn btn-primary">Add Project</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Status</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Edit</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; while($row = $result->fetch_assoc()){ ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $row['project_name'] ?></td>
                                <td><?= $row['project_description'] ?></td>
                                <td><?= $row['status'] ?></td>
                                <td><?= $row['start_date'] ?></td>
                                <td><?= $row['end_date'] ?></td>
                                <td><a href="edit.php?id=<?= $row['id'] ?>">Edit</a></td>
                                <td><a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this project?')">Delete</a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>