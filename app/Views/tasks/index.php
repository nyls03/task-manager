<?= $this->extend('layouts/main') ?>


<?= $this->section('content') ?>
<?php $searchValue = $search ?? ''; ?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="col-md-6">
        <h2 class="fw-bold mb-0">Tasks</h2>
        <p class="text-muted small mb-0">Organize your tasks effectively</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <form method="get" action="/tasks" class="d-flex align-items-center gap-2">
            
            <input type="text" name="search" class="form-control"
                style="width: 260px;" placeholder="Search tasks by title & description"
                value="<?= esc($searchValue) ?>">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
            
            <?php if ($searchValue !== ''): ?>
                </--clear for search bar--/>
                <a href="/tasks" class="btn btn-outline-danger">Clear</a>
            <?php endif; ?>
        </form>
        <a href="/tasks/create" class="btn btn-primary">+ New Task</a>
    </div>
</div>


<?php if (!empty($tasks)): ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?= esc($task['title']) ?></td>
                    <td>
                        <span class="badge bg-<?= match ($task['status']) {
                                                    'completed' => 'success',
                                                    'in-progress' => 'warning',
                                                    default => 'secondary',
                                                } ?>"><?= esc($task['status']) ?></span>
                    </td>
                    <td><?= $task['due_date'] ? date('M d, Y', strtotime($task['due_date'])) : '-' ?></td>
                    <td>
                        <a href="/tasks/show/<?= $task['id'] ?>"
                            class="btn btn-sm btn-success"
                            aria-label="View task"
                            title="View"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top">
                            <i class="fa-solid fa-eye"></i>
                            <span class="visually-hidden">View</span>
                        </a>
                        <a href="/tasks/edit/<?= $task['id'] ?>"
                            class="btn btn-sm btn-primary"
                            aria-label="Edit task"
                            title="Edit"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top">
                            <i class="fa-regular fa-pen-to-square"></i>
                            <span class="visually-hidden">Edit</span>
                        </a>
                        <form action="/tasks/delete/<?= $task['id'] ?>" method="post"
                            class="d-inline" onsubmit="return confirm('Delete this task?')">
                            <?= csrf_field() ?>
                            <button type="submit"
                                class="btn btn-sm btn-danger"
                                aria-label="Delete task"
                                title="Delete"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top">
                                <i class="fa-solid fa-trash"></i>
                                <span class="visually-hidden">Delete</span>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="mt-4 d-flex justify-content-center">
        <?= $pager->links() ?>
    </div>
<?php else: ?>

    
    <?php if ($searchValue !== ''): ?>

        </--Clear kun wa result--/>
        <div class="alert alert-info text-center py-5">
            <span class="text-muted small">
                No tasks found matching "<strong><?= esc($searchValue) ?></strong>".
                <a href="/tasks" class="ms-2">Clear</a>
            </span>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            No tasks yet. <a href="/tasks/create">Create your first task</a>.
        </div>
    <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>

