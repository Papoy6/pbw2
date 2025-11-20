<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Edit Kategori</h3>

            <div class="card-body">

                <div class="mb-3">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="/dashboard" class="btn btn-info ms-2">Dashboard</a>
                    <a href="{{ route('buku.index') }}" class="btn btn-primary ms-2">Ke Buku</a>
                </div>

                <form method="POST" action="{{ route('categories.update', $category->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama" value="{{ $category->nama }}" required>
                    </div>

                    <button type="submit" class="btn btn-warning">Update</button>
                </form>

            </div>
        </div>
    </div>
</x-layout>
