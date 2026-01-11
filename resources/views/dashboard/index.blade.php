<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Dashboard']
    ]" />

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </h1>
            <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Overview of your inventory</p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="small mb-1" style="color: var(--text-secondary); font-weight: 300;">Total Items</p>
                            <h2 class="h3 mb-0 text-thin" style="font-weight: 300;">{{ $totalItems }}</h2>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(13, 110, 253, 0.1);">
                            <i class="bi bi-box-seam" style="font-size: 1.5rem; color: var(--active-color);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="small mb-1" style="color: var(--text-secondary); font-weight: 300;">Active Items</p>
                            <h2 class="h3 mb-0 text-thin" style="font-weight: 300;">{{ $itemsByStatus['active'] ?? 0 }}</h2>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(25, 135, 84, 0.1);">
                            <i class="bi bi-check-circle" style="font-size: 1.5rem; color: #198754;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="small mb-1" style="color: var(--text-secondary); font-weight: 300;">Low Stock</p>
                            <h2 class="h3 mb-0 text-thin" style="font-weight: 300;">{{ $lowStockCount }}</h2>
                            @if($lowStockCount > 0)
                                <a href="{{ route('items.index', ['low_stock' => 1]) }}" class="small text-decoration-none" style="color: var(--text-secondary);">Check products</a>
                            @endif
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(255, 193, 7, 0.1);">
                            <i class="bi bi-exclamation-triangle" style="font-size: 1.5rem; color: #ffc107;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="small mb-1" style="color: var(--text-secondary); font-weight: 300;">Expiring Soon</p>
                            <h2 class="h3 mb-0 text-thin" style="font-weight: 300;">{{ $expiringItems->count() }}</h2>
                            @if($expiringItems->count() > 0)
                                <a href="{{ route('items.index', ['expiring_soon' => 1]) }}" class="small text-decoration-none" style="color: var(--text-secondary);">Check products</a>
                            @endif
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: rgba(220, 53, 69, 0.1);">
                            <i class="bi bi-clock" style="font-size: 1.5rem; color: #dc3545;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Status Distribution</h3>
                    <div style="position: relative; height: 300px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Stock Trends</h3>
                    <div style="position: relative; height: 300px;">
                        <canvas id="stockTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Expiring Items List -->
    @if($expiringItems->count() > 0)
    <div class="card">
        <div class="card-body">
            <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Expiring Soon</h3>
            <div class="list-group list-group-flush">
                @foreach($expiringItems as $item)
                <div class="list-group-item d-flex align-items-center justify-content-between border-0 px-0 py-3" style="border-bottom: 1px solid var(--border-color) !important;">
                    <div>
                        <p class="small mb-1 fw-normal" style="color: var(--text-primary);">{{ $item->name }}</p>
                        <p class="small mb-0" style="color: var(--text-secondary);">Expires: {{ $item->expiration_date->format('M d, Y') }}</p>
                    </div>
                    <x-status-badge :status="$item->status" />
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script>
        // Light theme colors
        const getThemeColors = () => {
            return {
                text: 'rgba(33, 37, 41, 0.8)',
                textSecondary: 'rgba(108, 117, 125, 0.6)',
                grid: 'rgba(0, 0, 0, 0.05)'
            };
        };

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const colors = getThemeColors();
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Stock', 'Expiring', 'Unserviceable'],
                    datasets: [{
                        data: [
                            {{ $itemsByStatus['active'] ?? 0 }},
                            {{ $itemsByStatus['stock'] ?? 0 }},
                            {{ $itemsByStatus['expiring'] ?? 0 }},
                            {{ $itemsByStatus['unserviceable'] ?? 0 }}
                        ],
                        backgroundColor: [
                            'rgba(25, 135, 84, 0.3)',
                            'rgba(13, 110, 253, 0.3)',
                            'rgba(255, 193, 7, 0.3)',
                            'rgba(220, 53, 69, 0.3)'
                        ],
                        borderColor: [
                            'rgba(25, 135, 84, 0.5)',
                            'rgba(13, 110, 253, 0.5)',
                            'rgba(255, 193, 7, 0.5)',
                            'rgba(220, 53, 69, 0.5)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: colors.text,
                                font: {
                                    family: 'Inter',
                                    weight: 300
                                },
                                padding: 15
                            }
                        }
                    }
                }
            });
        }

        // Stock Trends Chart
        const trendsCtx = document.getElementById('stockTrendsChart');
        if (trendsCtx) {
            const trendsData = @json($stockTrends);
            const colors = getThemeColors();
            new Chart(trendsCtx, {
                type: 'line',
                data: {
                    labels: trendsData.map(t => t.month),
                    datasets: [{
                        label: 'Total Stock',
                        data: trendsData.map(t => t.total_stock),
                        borderColor: 'rgba(13, 110, 253, 0.8)',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: colors.textSecondary,
                                font: {
                                    family: 'Inter',
                                    weight: 300
                                }
                            },
                            grid: {
                                color: colors.grid
                            }
                        },
                        x: {
                            ticks: {
                                color: colors.textSecondary,
                                font: {
                                    family: 'Inter',
                                    weight: 300
                                }
                            },
                            grid: {
                                color: colors.grid
                            }
                        }
                    }
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
