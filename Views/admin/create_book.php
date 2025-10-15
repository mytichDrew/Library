<?php
session_start();
$title = "Create Book";
require_once "views/template/header.php";

// Ambil data dari controller
$categories = $data['categories'] ?? [];
$books = $data['books'] ?? [];
$createdId = $data['created_id'] ?? null;
?>

<div class="container my-5">
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📚 Create New Book</h5>
            <a href="/dashboard" class="btn btn-light btn-sm fw-bold">← Back to Dashboard</a>
        </div>

        <div class="card-body">

            <!-- Alert -->
            <?php if (!empty($_SESSION['ERROR'])) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['ERROR']; unset($_SESSION['ERROR']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['SUCCESS'])) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $_SESSION['SUCCESS']; unset($_SESSION['SUCCESS']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Form Create Book -->
            <form method="POST" action="/create-book" class="row g-3">
                <div class="col-md-6">
                    <label for="category_id" class="form-label fw-semibold">Choose Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?= htmlspecialchars($category['id']) ?>">
                                <?= htmlspecialchars($category['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="title" class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter book title..." required>
                </div>

                <div class="col-md-6">
                    <label for="author" class="form-label fw-semibold">Author</label>
                    <input type="text" name="author" class="form-control" placeholder="Enter author name..." required>
                </div>

                <div class="col-md-3">
                    <label for="year" class="form-label fw-semibold">Year</label>
                    <input type="number" name="year" class="form-control" placeholder="Year of publication..." required>
                </div>

                <div class="col-md-3">
                    <label for="qty" class="form-label fw-semibold">Quantity</label>
                    <input type="number" name="qty" class="form-control" placeholder="Number of copies..." required>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success px-4">+ Add Book</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Books List -->
    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📖 Book List</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Author</th>
                        <th scope="col">Year</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Category</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                No books found. Try adding a new one!
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($books as $book) : ?>
                            <tr class="<?= ($createdId && $createdId == $book['id']) ? 'table-success' : '' ?>">
                                <td><?= htmlspecialchars($book['id']) ?></td>
                                <td><?= htmlspecialchars($book['title']) ?></td>
                                <td><?= htmlspecialchars($book['author']) ?></td>
                                <td><?= htmlspecialchars($book['year']) ?></td>
                                <td><?= htmlspecialchars($book['qty']) ?></td>
                                <td><?= htmlspecialchars($book['category_name']) ?></td>
                                <td class="text-center">
                                    <a href="/book/edit?id=<?= $book['id'] ?>" class="btn btn-warning btn-sm me-1">✏️ Edit</a>
                                    <a href="/book/delete?id=<?= $book['id'] ?>" 
                                       onclick="return confirm('Are you sure you want to delete this book?')" 
                                       class="btn btn-danger btn-sm">🗑️ Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once "views/template/footer.php"; ?>
