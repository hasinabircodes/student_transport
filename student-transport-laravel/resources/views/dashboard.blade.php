@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                📊 Dashboard
                <small class="text-muted fs-6">Student Transport Vehicle Tracker</small>
            </h1>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Vehicle
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Vehicles</h5>
                        <h2 class="mb-0" id="totalVehicles">{{ $totalVehicles ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-truck fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Active Routes</h5>
                        <h2 class="mb-0" id="activeRoutes">{{ $activeRoutes ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-geo-alt fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Online Vehicles</h5>
                        <h2 class="mb-0" id="onlineVehicles">{{ $onlineVehicles ?? 0 }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-wifi fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Your Role</h5>
                        <h2 class="mb-0">{{ auth()->user()->role_display }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-person-badge fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">🚀 Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-list-ul fs-4 d-block"></i>
                            <span class="mt-2">View All Vehicles</span>
                        </a>
                    </div>
                    
                    <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('vehicles.map') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-map fs-4 d-block"></i>
                            <span class="mt-2">Live Map View</span>
                        </a>
                    </div>
                    
                    @if(auth()->user()->isAdmin())
                        <div class="col-md-6 col-lg-3 mb-3">
                            <a href="{{ route('vehicles.create') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-plus-square fs-4 d-block"></i>
                                <span class="mt-2">Add New Vehicle</span>
                            </a>
                        </div>
                        
                        <div class="col-md-6 col-lg-3 mb-3">
                            <button class="btn btn-outline-warning w-100 py-3" onclick="refreshData()">
                                <i class="bi bi-arrow-clockwise fs-4 d-block"></i>
                                <span class="mt-2">Refresh Data</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Vehicles -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">🚌 Recent Vehicles</h5>
                <a href="{{ route('vehicles.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div id="recentVehicles">
                    <div class="text-center py-4">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading vehicles...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">📊 System Status</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Database Connection</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>API Status</span>
                        <span class="badge bg-success" id="apiStatus">Online</span>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Last Update</span>
                        <span class="text-muted" id="lastUpdate">{{ now()->format('H:i:s') }}</span>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        Server Time: <span id="serverTime">{{ now()->format('Y-m-d H:i:s') }}</span>
                    </small>
                </div>
            </div>
        </div>
        
        <!-- User Info Card -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">👤 User Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <h6 class="mb-1">{{ auth()->user()->name }}</h6>
                    <p class="text-muted small mb-2">{{ auth()->user()->email }}</p>
                    <span class="badge bg-{{ auth()->user()->role === 'admin' ? 'danger' : 'secondary' }}">
                        {{ auth()->user()->role_display }}
                    </span>
                </div>
                
                <hr class="my-3">
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="mb-2">
                            <strong class="d-block">Member Since</strong>
                            <small class="text-muted">{{ auth()->user()->created_at->format('M Y') }}</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-2">
                            <strong class="d-block">Last Login</strong>
                            <small class="text-muted">{{ now()->format('M d') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load recent vehicles
    loadRecentVehicles();
    
    // Update server time every second
    updateServerTime();
    setInterval(updateServerTime, 1000);
    
    // Auto-refresh dashboard data every 30 seconds
    setInterval(function() {
        loadRecentVehicles();
        updateStats();
    }, 30000);
});

function loadRecentVehicles() {
    axios.get('/api/vehicles?limit=5')
        .then(response => {
            const vehicles = response.data.data || response.data;
            displayRecentVehicles(vehicles);
        })
        .catch(error => {
            console.error('Error loading vehicles:', error);
            document.getElementById('recentVehicles').innerHTML = `
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Unable to load vehicles. Please refresh the page.
                </div>
            `;
        });
}

function displayRecentVehicles(vehicles) {
    const container = document.getElementById('recentVehicles');
    
    if (!vehicles || vehicles.length === 0) {
        container.innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">No vehicles found</p>
            </div>
        `;
        return;
    }
    
    const vehiclesHtml = vehicles.map(vehicle => `
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-bus-front fs-4 text-primary"></i>
                </div>
                <div>
                    <h6 class="mb-0">${vehicle.van_no}</h6>
                    <small class="text-muted">
                        <i class="bi bi-geo-alt"></i> ${vehicle.route || 'No route assigned'}
                    </small>
                </div>
            </div>
            <div class="text-end">
                <div class="mb-1">
                    <span class="badge bg-${vehicle.latitude && vehicle.longitude ? 'success' : 'secondary'}">
                        ${vehicle.latitude && vehicle.longitude ? 'Located' : 'No GPS'}
                    </span>
                </div>
                <small class="text-muted">${vehicle.driver_name || 'No driver'}</small>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = vehiclesHtml;
}

function updateStats() {
    axios.get('/api/vehicles/stats')
        .then(response => {
            const stats = response.data;
            if (stats.total !== undefined) document.getElementById('totalVehicles').textContent = stats.total;
            if (stats.routes !== undefined) document.getElementById('activeRoutes').textContent = stats.routes;
            if (stats.online !== undefined) document.getElementById('onlineVehicles').textContent = stats.online;
            
            document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString();
        })
        .catch(error => {
            console.error('Error updating stats:', error);
            document.getElementById('apiStatus').textContent = 'Offline';
            document.getElementById('apiStatus').className = 'badge bg-danger';
        });
}

function updateServerTime() {
    const now = new Date();
    document.getElementById('serverTime').textContent = now.toLocaleString();
}

function refreshData() {
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    
    button.innerHTML = '<i class="bi bi-arrow-clockwise spin-animation"></i> Refreshing...';
    button.disabled = true;
    
    Promise.all([
        loadRecentVehicles(),
        updateStats()
    ]).finally(() => {
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        }, 1000);
    });
}
</script>

<style>
.spin-animation {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.btn:hover {
    transform: translateY(-1px);
}
</style>
@endpush
