<?php

include 'db.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = $conn->prepare('select project_name, project_description, status, start_date, end_date from tasks where id = ?');
    $sql->bind_param('i', $id);
    $sql->execute();
    $sql->bind_result($project_name, $project_description, $status, $start_date, $end_date);
    if(!$sql->fetch()){
        header('Location: dashboard.php');
    }
    $sql->close();
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $id = $_POST['id'];
    $project_name = $_POST['project_name'];
    $project_description = $_POST['project_description'];
    $status = $_POST['status'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = $conn->prepare('update tasks set project_name=?, project_description=?, status=?, start_date=?, end_date=? where id=?');
    $sql->bind_param('sssssi', $project_name, $project_description, $status, $start_date, $end_date, $id);
    if($sql->execute()){
        header('Location: dashboard.php');
        exit;
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Edit Project</title>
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
                        <span class="navbar-text me-3">Hello <?= htmlspecialchars($_SESSION['username']) ?></span>
                        <a href="logout.php" class="btn btn-outline-success">Logout</a>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <h3 class="text-center p-4">Edit Project</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
                <form action="" method="post">
                    <input type="hidden" name="id" value="<?= $id ?>" />
                    <div class="mb-3">
                        <label for="project_name" class="form-label">Project Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="project_name"
                            id="project_name"
                            value="<?= $project_name ?>"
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
                        ><?= $project_description ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status" required>
                            <?php foreach(['pending' => 'Pending', 'in-progress' => 'In Progress', 'completed' => 'Completed'] as $value => $label){ ?>
                                <option value="<?= $value ?>" <?= $value === $status ? 'selected' : '' ?>><?= $label ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="start_date"
                            id="start_date"
                            value="<?= $start_date ?>"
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
                            value="<?= $end_date ?>"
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
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>