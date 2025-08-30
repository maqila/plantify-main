<x-dashboard>
    <x-slot:title>{{ session('title', 'Detection') }}</x-slot>
    <h3>Welcome to Detection</h3>

    <!-- Success Notification -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Error Notification -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- New Scan Button -->
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newScanModal">
            <i class="fas fa-upload"></i> New Scan
        </button>
    </div>

    <div class="container mt-3">
        <!-- Check if plants exist -->
        @if ($plants && $plants->isNotEmpty())
            <div class="row">
                @foreach ($plants as $plant)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card shadow h-100">
                            <!-- Card Header -->
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-success">{{ $plant['nama'] }}</h6>
                            </div>

                            <!-- Image Section -->
                            <img src="{{ $plant['image_url'] }}" class="card-img-top" alt="Plant Image"
                                style="height: 150px; object-fit: cover;">

                            <!-- Card Body with Details -->
                            <div class="card-body">
                                <p>Category: <span class="fw-bold">{{ $plant['category'] ?? 'Unknown' }}</span></p>
                                <p>Detected on:
                                    {{ \Carbon\Carbon::parse($plant['detection_date'])->format('d M, h:i A') }}</p>
                            </div>

                            <!-- Card Footer -->
                            <div class="card-footer text-center">
                                <a href="{{ route('detection.history', ['plantId' => $plant['plant_id']]) }}"
                                    class="btn btn-primary btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="d-flex justify-content-center mt-4">
                {{ $plants->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="alert alert-info text-center">
                <h5>No plants detected yet!</h5>
                <p>Start by adding your first plant.</p>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newScanModal">
                    <i class="fas fa-plus"></i> Add Plant
                </button>
            </div>
        @endif
    </div>

    <!-- Modal for New Scan -->
    <div class="modal fade" id="newScanModal" tabindex="-1" role="dialog" aria-labelledby="newScanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newScanModalLabel">Create New Plant</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="createPlantForm" action="{{ route('plant.create') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="plantName">Plant Name</label>
                            <input type="text" name="nama" id="plantName" class="form-control"
                                placeholder="Enter Plant Name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dashboard>
