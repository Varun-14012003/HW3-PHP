<?php

include 'db.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $project_name = $_POST['project_name'];
    $project_description = $_POST['project_description'];
    $status = $_POST['status'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = $conn->prepare('insert into tasks(project_name, project_description, status, start_date, end_date) values (?,?,?,?,?)');
    $sql->bind_param('sssss', $project_name, $project_description, $status, $start_date, $end_date);
    if($sql->execute()){
        header('Location: dashboard.php');
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Add Project</title>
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
                    <a class="navbar-brand" href="dashboard.php">Project Management System</a>
                    <div class="d-flex align-items-center">
                        <span class="navbar-text me-3">Hello <?= $_SESSION['username'] ?></span>
                        <a href="logout.php" class="btn btn-outline-success">Logout</a>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <h3 class="text-center p-4">Add Project</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="project_name" class="form-label">Project Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="project_name"
                            id="project_name"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="project_description" class="form-label">Description</label>
                        <textarea
                            class="form-control"
                            name="project_description"
                            id="project_description"
                            rows="3"
                            required
                        ></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status" required>
                            <option value="" selected disabled>Select one</option>
                            <option value="pending">Pending</option>
                            <option value="in-progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="start_date"
                            id="start_date"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="end_date"
                            id="end_date"
                            required
                        />
                    </div>
                    <div class="container text-center">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </main>
        <footer>
        </footer>