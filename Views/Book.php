<?php
$title = "Book";
include "template/header.php";
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <a href="/">Back To Home</a>
        <p>List Book</p>
        <?php if ($isLogin) : ?>
            <a href="/logout">Logout</a>
        <?php endif; ?>
    </div>
    <?php session_start(); ?>
    <?php if (!empty($_SESSION['ERROR'])) : ?>
        <div class="alert alert-danger"><?php echo $_SESSION['ERROR']; unset($_SESSION['ERROR']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['SUCCESS'])) : ?>
        <div class="alert alert-success"><?php echo $_SESSION['SUCCESS']; unset($_SESSION['SUCCESS']); ?></div>
    <?php endif; ?>
    <?php $highlightId = $_SESSION['CREATED_ID'] ?? null; if ($highlightId) { unset($_SESSION['CREATED_ID']); } ?>
    <div class="row mt-3">
        <div class="col-12">
            <!-- flash messages and highlight handled above -->
            <?php if (!empty($isLogin) && $_SESSION['role'] === 'admin') : ?>
                <a href="/create-book" class="btn btn-primary mb-2">Create Book</a>
            <?php endif; ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Qty</th>
                        <th>Category</th>
                        <?php if (!empty($isLogin) && $_SESSION['role'] === 'admin') : ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $book) : ?>
                        <?php $isNew = ($highlightId !== null && $highlightId == $book['id']); ?>
                        <tr <?= $isNew ? 'class="table-success"' : '' ?>>
                            <td><?= $book['id'] ?></td>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><?= $book['year'] ?></td>
                            <td><?= $book['qty'] ?></td>
                            <td><?= htmlspecialchars($book['category_name']) ?></td>
                            <?php if (!empty($isLogin) && $_SESSION['role'] === 'admin') : ?>
                                <td>
                                    <a href="/book/edit?id=<?= $book['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="/book/delete?id=<?= $book['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "template/footer.php" ?>