<x-dashboard>
    <x-slot:title>{{ $title }}</x-slot>
    <h3>Detection History for Plant</h3>
    <!-- Success Notification -->
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Error Notification -->
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first() }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
    <div class="container mt-3">
        <!-- Top Row for Back and Upload Buttons -->
        <div class="row mb-3">
            <div class="col text-left">
                <a href="{{ route('user.plants') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="col text-right">
                <button class="btn btn-success" data-toggle="modal" data-target="#uploadModal" data-plant-id="{{ $plantId }}">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>
        </div>

        <div class="row">
            @foreach ($history as $item)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">{{ $item['category'] }}</h6>
                    </div>
                    <img src="{{ $item['image_url'] }}" class="card-img-top" alt="Plant Image">
                    <div class="card-body">
                        <p><strong>Detected on:</strong> {{ \Carbon\Carbon::parse($item['detection_date'])->format('d M, h:i A') }}</p>
                        <p><strong>Symptoms:</strong> {{ $item['symptoms'] }}</p>
                        <p><strong>Treatment:</strong> {{ $item['treatment'] }}</p>
                        <p><strong>Confidence Score:</strong> {{ number_format($item['confidence_score'] * 100, 2) }}%</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $history->links('pagination::bootstrap-4') }}
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Plant Image for Detection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('detection.predict') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="userId" value="{{ session('userId') }}">
                    <input type="hidden" name="plantId" value="{{ $plantId }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="image">Select Plant Image</label>
                            <input type="file" class="form-control" name="image" id="image" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Upload and Predict</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dashboard>