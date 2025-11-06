<body>
    @include('layout.header')

    <div class="container mt-5 mb-5">
        <h2 class="text-center mb-4">Activity Details</h2>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $aktivitas->nama_aktivitas }}</h5>
                <p class="card-text"><strong>Description:</strong> {{ $aktivitas->deskripsi }}</p>
                <p class="card-text"><strong>Date:</strong> {{ $aktivitas->tanggal }}</p>
                <p class="card-text"><strong>Status:</strong> {{ $aktivitas->status ? 'Selesai' : 'Belum Selesai' }}</p>
                <a href="{{ route('aktivitas') }}" class="btn btn-primary">Back to Activities</a>
            </div>

    @include('layout.footer')
</body>