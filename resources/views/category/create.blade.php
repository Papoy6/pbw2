<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <label>Nama Kategori</label>
    <input type="text" name="name" class="form-control">
    <button type="submit" class="btn btn-primary mt-2">Submit</button>
</form>