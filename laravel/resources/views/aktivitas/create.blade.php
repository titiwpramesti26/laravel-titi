<body>
    @include('layout.header')

    <div class = "container mt-5">
        <h2 class="text-center mb-4">Add New Activity</h2>

        <form action="{{ route('aktivitas.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_aktivitas" class="form-label">Activity Name</label>
                <input type="text" class="form-control" id="nama_aktivitas" name="nama_aktivitas" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Description</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Date</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
    
    @include('layout.footer')
</body>