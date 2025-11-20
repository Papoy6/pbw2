<x-layout>
    <div class="container">
        <div class="row p-log-3">
            <div class="col">
                <form action="/buku" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h1>ubah Buku</h1>
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul', $buku->judul) }}" id="judul" name="judul">
                        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control @error('penulis') is-invalid @enderror"
                            value="{{ old('penulis', $buku->penulis) }}" id="Penulis" name="penulis">
                        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select form-select-md mb-3 @error('kategori') is-invalid @enderror" 
                        id="kategori" name="kategori">
                            @foreach ($categories as $category )
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $buku->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="sampul" class="form-label">Sampul buku</label>
                        @if ($buku->sampul)
                            <img src="{{  asset('storage/' . $buku->sampul) }}"
                            class="img-preview img-fluid mb-3 d-block" width="250px">
                        @else
                            <img class="img-preview img-fluid mb-3" width="250px">
                        @endif

                        <input type="hidden" name="sampulLama" value="{{ $buku->sampul }}">
                        <input class="form-control @error('sampul') is-invalid @enderror" type="file" 
                            value="{{ $buku->sampul }}" id="sampul" name="sampul" onchange="previewImage()">
                        @error('sampul') 
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        function previewimage() {
            const image = document.querySelector('#sampul');
            const imgPreview = document.querySelector('.img-preview');
            imgPreview.style.display = 'block';
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function (oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
</x-layout>