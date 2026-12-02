<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
    <title>View Task</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>

<body>
    <div class="container text-center my-5">
        <h3>Active Task</h3>
        <?php if (isset($_SESSION['task_id'])) { ?>
            <p>The active task on this page is: <strong><?= $_SESSION['task_id'] ?></strong></p>
        <?php } else { ?>
            <p>No active task. Open task_session_functionality.php first.</p>
        <?php } ?>
        <a href="task_session_functionality.php" class="btn btn-secondary">Back</a>
        <a href="dashboard.php" class="btn btn-outline-secondary">Dashboard</a>
    </div>
</body>

</html>