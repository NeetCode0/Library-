<?= $this->extend('layout/app'); ?>
<?= $this->section('content'); ?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Tambah Buku
    </div>
    <div class="card-body">

        <form action="/books/store" method="post">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="titlle" class="form-control">
            </div>

            <div class="mb-3">
                <label>Author</label>
                <input type="text" name="author" class="form-control">
            </div>

            <div class="mb-3">
                <label>Publisher</label>
                <input type="text" name="publisher" class="form-control">
            </div>

            <div class="mb-3">
                <label>Year</label>
                <input type="number" name="year" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="/books" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

<?= $this->endSection(); ?>