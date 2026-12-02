<?php

session_start();
$_SESSION['task_id'] = 101;
?>

<!doctype html>
<html lang="en">

<head>
    <title>Task Session</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>

<body>
    <div class="container text-center my-5">
        <h3>Task Session</h3>
        <p>The task being worked on right now is: <strong><?= $_SESSION['task_id'] ?></strong></p>
        <a href="view_task.php" class="btn btn-primary">Go to Task Page</a>
        <a href="dashboard.php" class="btn btn-outline-secondary">Dashboard</a>
    </div>
</body>

</html>