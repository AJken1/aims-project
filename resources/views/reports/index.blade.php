<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('items.index')],
        ['label' => 'Reports']
    ]" />

    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h3 mb-1 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">
            <i class="bi bi-graph-up me-2"></i>
            Reports
        </h1>
        <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Export inventory data</p>
    </div>

    <!-- Export Options -->
    <div class="card">
        <div class="card-body">
            <h3 class="h6 mb-4 text-thin" style="font-weight: 300;">Export Options</h3>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border h-100" style="border-color: var(--border-color) !important;">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="h6 mb-1 fw-normal" style="font-weight: 300;">CSV Export</h5>
                                    <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Download inventory data as CSV file</p>
                                </div>
                                <div class="ms-3">
                                    <i class="bi bi-file-earmark-spreadsheet" style="font-size: 2rem; color: var(--active-color); opacity: 0.5;"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('reports.export.csv') }}" class="btn btn-primary">
                                    <i class="bi bi-download me-2"></i>Export CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border h-100" style="border-color: var(--border-color) !important;">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="h6 mb-1 fw-normal" style="font-weight: 300;">PDF Export</h5>
                                    <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Download inventory data as PDF file</p>
                                </div>
                                <div class="ms-3">
                                    <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: var(--active-color); opacity: 0.5;"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('reports.export.pdf') }}" class="btn btn-primary">
                                    <i class="bi bi-download me-2"></i>Export PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
