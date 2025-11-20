<x-layout>
    <div class="container mt-5">
        <h2>Edit Kategori</h2>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" 
                       name="name"
                       id="name"
                       class="form-control @error('name')is-invalid @enderror"
                       value="{{ old('name', $category->name) }}">
                       
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Kategori</button>
        </form>
    </div>
</x-layout>