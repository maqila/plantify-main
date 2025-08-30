<x-dashboard>
    <x-slot:title>{{ $title }}</x-slot>
    <h3>Welcome to Your Dashboard, {{ session('username') }}!</h3>
    <div class="row">

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Plants</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $plantCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-leaf fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Detection</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $detectionCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-search fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Recent Month Detection</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $recentMonthDetection }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Detection Disease</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $nonHealthyDetections }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plus-square fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Chart Section -->
    <div class="row">
        <!-- Bar Chart for Detection Counts by Category -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Plant Detection Counts by Category</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="detectionBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Line Chart for Detection Activity Over Time -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Detection Activity Over Time</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="detectionLineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden fields to pass data to the JavaScript files -->
    <input type="hidden" id="categoryLabels" value='@json($categoryCounts->keys())'>
    <input type="hidden" id="categoryData" value='@json($categoryCounts->values())'>
    <input type="hidden" id="monthlyLabels" value='@json($monthlyActivity->keys())'>
    <input type="hidden" id="monthlyData" value='@json($monthlyActivity->values())'>

    <!-- Include the Chart.js library and custom JS files -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('/assets/js/bar-chart.js') }}"></script>
    <script src="{{ asset('/assets/js/line-chart.js') }}"></script>
</x-dashboard>
