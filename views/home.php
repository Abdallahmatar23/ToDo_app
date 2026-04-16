<?php

// $pageTitle = 'Todo List - Eraasoft';
// $sheetPath = './assets/index.css';
// $icon = 'fas fa-list-check me-3';
// $title = 'Todo List Management';
// $description = 'Manage your tasks efficiently and stay organized';

// priority class (high=> bg-danger, medium => bg-warning, low => bg-success)
?>

<!-- Navbar -->

<!-- Page Header -->
<?php


$sql = "SELECT * FROM `tasks`;";
$result = mysqli_query($conn, $sql);

// var_dump($rows);
// while($rows = mysqli_fetch_assoc($result)){
//     echo $rows['id'];
// }
// die;
?>

<!-- Main Content -->
<div class="container main-content">
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th><i class="fas fa-hashtag me-2"></i>ID</th>
                        <th><i class="fas fa-tasks me-2"></i>Task</th>
                        <th><i class="fas fa-flag me-2"></i>Priority</th>
                        <th><i class="fas fa-calendar me-2"></i>Created At</th>
                        <th><i class="fas fa-cogs me-2"></i>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?= $row['title'] ?>
                                </div>
                            </td>
                            <td>
                                <?php $priority = $row['priority']; ?>
                                <span class="badge bg-<?= priorityState($priority) ?>">
                                    <i class="fas fa-exclamation me-1"></i><?= $priority ?>
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    <?= $row['created_at'] ?>
                                </small>
                            </td>
                            <td>
                                <a href="index.php?page=edit-task&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning action-btn">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form class="d-inline" action="index.php?page=delete-task-controller" method="post">
                                    <input type="hidden" name="task_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger action-btn">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Footer -->