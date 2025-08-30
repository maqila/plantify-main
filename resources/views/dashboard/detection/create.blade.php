<x-dashboard>
    <x-slot:title>Upload Plant Image for Detection</x-slot>
    <h3>Upload Plant Image for Detection</h3>

    <div class="container mt-3">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There were some errors with your input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Image Upload Form -->
        <form action="{{ route('plant.image.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="plantImage">Plant Image</label>
                <input type="file" name="image" id="plantImage" class="form-control" required>
            </div>

            <!-- Hidden fields for userId and plantId -->
            <input type="hidden" name="plantId" value="{{ $plantId }}">
            <input type="hidden" name="userId" value="{{ session('userId') }}">

            <button type="submit" class="btn btn-success mt-3">Upload and Predict</button>
        </form>
    </div>
</x-dashboard>
