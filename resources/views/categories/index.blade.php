<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Management Kategori</h3>

            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori</a>

                    <div>
                        <a href="/dashboard" class="btn btn-secondary">Dashboard</a>
                        <a href="{{ route('buku.index') }}" class="btn btn-info">Ke Buku</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-striped table-hover" id="myTable">
                    <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($categories as $category)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->nama }}</td>
                            <td>
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus kategori ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</x-layout>
