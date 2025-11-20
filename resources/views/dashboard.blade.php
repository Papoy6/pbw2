<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Dashboard</h3>

            <div class="card-body">
                <h4>Selamat Datang di Dashboard!</h4>
                <p class="text-muted">Pilih menu berikut untuk melanjutkan:</p>

                <div class="mt-3 d-flex gap-3">

                    <!-- Tombol ke Management Buku -->
                    <a href="{{ route('buku.index') }}" 
                       class="btn btn-primary">
                        📚 Management Buku
                    </a>

                    <!-- Tombol ke Management Kategori -->
                    <a href="{{ route('categories.index') }}" 
                       class="btn btn-success">
                        🏷️ Management Kategori
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-layout>
