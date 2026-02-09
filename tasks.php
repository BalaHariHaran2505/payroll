<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'employee') {
    header("Location: ../auth/login.php");
    exit;
}

$uid = (int)$_SESSION['uid'];

/* ================= UPDATE TASK PROGRESS ================= */
if (isset($_POST['update_progress'])) {
    $task_id  = (int)$_POST['task_id'];
    $progress = (int)$_POST['progress'];

    mysqli_query($conn, "
        UPDATE tasks 
        SET progress = $progress,
            status = IF($progress >= 100, 'Completed', 'In Progress'),
            completed_at = IF($progress >= 100, CURDATE(), completed_at)
        WHERE task_id = $task_id
          AND assigned_to = $uid
    ");
}

/* ================= REQUEST EXTENSION ================= */
if (isset($_POST['request_extension'])) {
    $task_id = (int)$_POST['task_id'];
    $days    = (int)$_POST['request_days'];
    $reason  = mysqli_real_escape_string($conn, $_POST['request_reason']);

    mysqli_query($conn, "
        UPDATE tasks
        SET request_days = $days,
            request_reason = '$reason',
            request_status = 'pending'
        WHERE task_id = $task_id
          AND assigned_to = $uid
    ");
}

/* ================= FETCH TASKS ================= */
$tasks = mysqli_query($conn, "
    SELECT task_id, title, status, due_date, progress
    FROM tasks
    WHERE assigned_to = $uid
    ORDER BY due_date ASC
");

if (!$tasks) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="main">
    <h2 style="margin-bottom:20px;">My Tasks</h2>

    <?php if (mysqli_num_rows($tasks) == 0) { ?>
        <p>No tasks assigned.</p>
    <?php } ?>

    <?php while ($t = mysqli_fetch_assoc($tasks)) { ?>

        <div class="task-card">

            <h3><?= htmlspecialchars($t['title']) ?></h3>

            <span class="task-status <?= strtolower($t['status']) ?>">
                <?= $t['status'] ?>
            </span>

            <div class="task-meta">
                Due: <?= $t['due_date'] ?>
            </div>

            <!-- ===== UPDATE PROGRESS ===== -->
            <form method="POST">
                <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">

                <div class="task-progress">
                    <input type="number"
                           name="progress"
                           min="0"
                           max="100"
                           value="<?= $t['progress'] ?>"
                           required>
                    <button type="submit" name="update_progress">
                        Update
                    </button>
                </div>
            </form>

            <!-- ===== REQUEST EXTENSION ===== -->
            <form method="POST" class="task-extension">
                <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">

                <input type="number"
                       name="request_days"
                       min="1"
                       placeholder="Extra days"
                       required>

                <textarea name="request_reason"
                          placeholder="Reason for extension"
                          required></textarea>

                <button type="submit" name="request_extension">
                    Request Extension
                </button>
            </form>

        </div>

    <?php } ?>
</div>

</body>
</html>
