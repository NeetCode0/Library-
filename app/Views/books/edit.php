<?php /** @var array $book */ ?>
<?= $this->extend('layout/app'); ?>
<?= $this->section('content'); ?>

<div class="card shadow">
    <div class="card-header bg-warning">
        Edit Buku
    </div>
    <div class="card-body">

        <form action="/books/update/<?= $book['id']; ?>" method="post">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="titlle" class="form-control" value="<?= $book['titlle']; ?>">
            </div>

            <div class="mb-3">
                <label>Author</label>
                <input type="text" name="author" class="form-control" value="<?= $book['author']; ?>">
            </div>

            <div class="mb-3">
                <label>Publisher</label>
                <input type="text" name="publisher" class="form-control" value="<?= $book['publisher']; ?>">
            </div>

            <div class="mb-3">
                <label>Year</label>
                <input type="number" name="year" class="form-control" value="<?= $book['year']; ?>">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/books" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

<?= $this->endSection(); ?>