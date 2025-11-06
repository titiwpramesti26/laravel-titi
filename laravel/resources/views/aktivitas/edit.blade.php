<body>
    @include('layout.header')

    <div class = "container mt-5 mb-5">
        <h2 class="text-center mb-4">Edit Activity</h2>

        <form action="{{ route('aktivitas.store') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_aktivitas" class="form-label">Activity Name</label>
                <input type="text" class="form-control" id="nama_aktivitas" name="nama_aktivitas" value="{{ $aktivitas->nama_aktivitas }}" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Description</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ $aktivitas->deskripsi }}</textarea
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Date</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $aktivitas->tanggal }}" required>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ $aktivitas->status ? 'checked' : '' }}>
                <label class="form-check-label" for="status">Completed</label>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
    
    @include('layout.footer')
</body>