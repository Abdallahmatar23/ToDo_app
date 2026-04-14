<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Todo List - Eraasoft</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/index.css">
</head>

<body>

    <!-- Navbar -->

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="mb-0">
                <i class="fas fa-list-check me-3"></i>Todo List Management
            </h1>
            <p class="mb-0 mt-2 opacity-75">Manage your tasks efficiently and stay organized</p>
        </div>
    </div>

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
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    Complete project documentation
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation me-1"></i>high
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    2024-01-15 10:30:00
                                </small>
                            </td>
                            <td>
                                <a href="update_task.html" class="btn btn-sm btn-warning action-btn">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="task_id" value="1">
                                    <button type="submit" class="btn btn-sm btn-danger action-btn">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    Review code pull requests
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-warning">
                                    <i class="fas fa-exclamation me-1"></i>medium
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    2024-01-15 11:45:00
                                </small>
                            </td>
                            <td>
                                <a href="update_task.html" class="btn btn-sm btn-warning action-btn">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="task_id" value="2">
                                    <button type="submit" class="btn btn-sm btn-danger action-btn">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    Update team meeting notes
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="fas fa-exclamation me-1"></i>low
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    2024-01-15 14:20:00
                                </small>
                            </td>
                            <td>
                                <a href="update_task.html" class="btn btn-sm btn-warning action-btn">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="task_id" value="3">
                                    <button type="submit" class="btn btn-sm btn-danger action-btn">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    Fix responsive design issues
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation me-1"></i>high
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    2024-01-15 16:00:00
                                </small>
                            </td>
                            <td>
                                <a href="update_task.html" class="btn btn-sm btn-warning action-btn">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="task_id" value="4">
                                    <button type="submit" class="btn btn-sm btn-danger action-btn">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    Prepare presentation slides
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-warning">
                                    <i class="fas fa-exclamation me-1"></i>medium
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    2024-01-16 09:15:00
                                </small>
                            </td>
                            <td>
                                <a href="update_task.html" class="btn btn-sm btn-warning action-btn">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="task_id" value="5">
                                    <button type="submit" class="btn btn-sm btn-danger action-btn">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>