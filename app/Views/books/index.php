<?php /** @var array $books */ ?>
<?= $this->extend('layout/app'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between mb-3">
    <h3>Daftar Buku</h3>
    <a href="/books/create" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Author</th>
                    <th>Publisher</th>
                    <th>Year</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $b): ?>
                <tr>
                    <td><?= $b['id']; ?></td>
                    <td><?= $b['titlle']; ?></td>
                    <td><?= $b['author']; ?></td>
                    <td><?= $b['publisher']; ?></td>
                    <td><?= $b['year']; ?></td>
                    <td>
                        <a href="/books/edit/<?= $b['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/books/delete/<?= $b['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?= $this->endSection(); ?>