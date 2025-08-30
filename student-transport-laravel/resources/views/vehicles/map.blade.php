@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                🗺️ Live Vehicle Map
                <small class="text-muted fs-6">Real-time vehicle tracking</small>
            </h1>
            <div class="btn-group">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-list-ul"></i> List View
                </a>
                <button class="btn btn-success" onclick="refreshMap()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Map Controls -->
<div class="row mb-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body py-2">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <select class="form-select form-select-sm" id="routeFilter">
                            <option value="">All Routes</option>
                            <option value="Route A">Route A</option>
                            <option value="Route B">Route B</option>
                            <option value="Route C">Route C</option>
                            <option value="Route D">Route D</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="showOnlyLocated" checked>
                            <label class="form-check-label small" for="showOnlyLocated">
                                Located only
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-end">
                            <small class="text-muted me-3">
                                <i class="bi bi-clock"></i>
                                Last updated: <span id="lastUpdate">--:--:--</span>
                            </small>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autoRefresh" checked>
                                <label class="form-check-label small" for="autoRefresh">
                                    Auto refresh
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body py-2">
                <div class="row text-center">
                    <div class="col-4">
                        <small class="text-muted d-block">Total</small>
                        <strong id="totalVehicles">0</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-success d-block">Located</small>
                        <strong class="text-success" id="locatedVehicles">0</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-warning d-block">Offline</small>
                        <strong class="text-warning" id="offlineVehicles">0</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map and Vehicle List -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">🗺️ Vehicle Locations</h6>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" onclick="map.getView().setZoom(10)">
                        <i class="bi bi-zoom-out"></i>
                    </button>
                    <button class="btn btn-outline-secondary" onclick="centerMap()">
                        <i class="bi bi-bullseye"></i> Center
                    </button>
                    <button class="btn btn-outline-secondary" onclick="map.getView().setZoom(15)">
                        <i class="bi bi-zoom-in"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="map" class="map-container"></div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="card-title mb-0">🚌 Vehicle List</h6>
            </div>
            <div class="card-body p-0" style="max-height: 600px; overflow-y: auto;">
                <div id="vehicleList">
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted small">Loading vehicles...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Vehicle Info Modal -->
<div class="modal fade" id="vehicleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-bus-front"></i>
                    <span id="modalVehicleTitle">Vehicle Details</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalVehicleContent">
                <!-- Content will be populated by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                @if(auth()->user()->isAdmin())
                    <a href="#" id="modalEditButton" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Vehicle
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
.map-container {
    height: 600px;
    width: 100%;
}

.vehicle-list-item {
    border-bottom: 1px solid #dee2e6;
    padding: 12px 16px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.vehicle-list-item:hover {
    background-color: #f8f9fa;
}

.vehicle-list-item:last-child {
    border-bottom: none;
}

.vehicle-status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
}

.status-located {
    background-color: #198754;
}

.status-offline {
    background-color: #6c757d;
}

.ol-popup {
    position: absolute;
    background-color: white;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #cccccc;
    bottom: 12px;
    left: -50px;
    min-width: 280px;
}

.ol-popup:after, .ol-popup:before {
    top: 100%;
    border: solid transparent;
    content: " ";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
}

.ol-popup:after {
    border-top-color: white;
    border-width: 10px;
    left: 48px;
    margin-left: -10px;
}

.ol-popup:before {
    border-top-color: #cccccc;
    border-width: 11px;
    left: 48px;
    margin-left: -11px;
}

.ol-popup-closer {
    text-decoration: none;
    position: absolute;
    top: 2px;
    right: 8px;
}

.ol-popup-closer:after {
    content: "✖";
}

.pulse-animation {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
</style>
@endpush

@push('scripts')
<script>
let map;
let vectorSource;
let vectorLayer;
let popup;
let popupOverlay;
let autoRefreshInterval;
let currentVehicles = [];

document.addEventListener('DOMContentLoaded', function() {
    initializeMap();
    loadVehicles();
    setupEventListeners();
    startAutoRefresh();
});

function initializeMap() {
    // Initialize vector source and layer for markers
    vectorSource = new ol.source.Vector();
    vectorLayer = new ol.layer.Vector({
        source: vectorSource,
        style: createVehicleStyle
    });
    
    // Create popup
    const container = document.createElement('div');
    container.id = 'popup';
    container.className = 'ol-popup';
    
    const closer = document.createElement('a');
    closer.href = '#';
    closer.className = 'ol-popup-closer';
    closer.onclick = function() {
        popupOverlay.setPosition(undefined);
        closer.blur();
        return false;
    };
    
    const content = document.createElement('div');
    content.id = 'popup-content';
    
    container.appendChild(closer);
    container.appendChild(content);
    document.body.appendChild(container);
    
    popupOverlay = new ol.Overlay({
        element: container,
        autoPan: true,
        autoPanAnimation: {
            duration: 250
        }
    });
    
    // Initialize map
    map = new ol.Map({
        target: 'map',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM()
            }),
            vectorLayer
        ],
        overlays: [popupOverlay],
        view: new ol.View({
            center: ol.proj.fromLonLat([77.2090, 28.6139]), // Delhi coordinates
            zoom: 12
        })
    });
    
    // Add click handler for popups
    map.on('singleclick', function(event) {
        const feature = map.forEachFeatureAtPixel(event.pixel, function(feature) {
            return feature;
        });
        
        if (feature) {
            const vehicle = feature.get('vehicle');
            showPopup(event.coordinate, vehicle);
        } else {
            popupOverlay.setPosition(undefined);
        }
    });
}

function createVehicleStyle(feature) {
    const vehicle = feature.get('vehicle');
    const hasLocation = vehicle.latitude && vehicle.longitude;
    const color = hasLocation ? '#198754' : '#6c757d';
    
    return new ol.style.Style({
        image: new ol.style.Circle({
            radius: 8,
            fill: new ol.style.Fill({
                color: color
            }),
            stroke: new ol.style.Stroke({
                color: '#ffffff',
                width: 2
            })
        }),
        text: new ol.style.Text({
            text: vehicle.van_no,
            fill: new ol.style.Fill({
                color: '#000000'
            }),
            stroke: new ol.style.Stroke({
                color: '#ffffff',
                width: 3
            }),
            offsetY: -20,
            font: 'bold 12px Arial'
        })
    });
}

function loadVehicles() {
    const route = document.getElementById('routeFilter').value;
    const onlyLocated = document.getElementById('showOnlyLocated').checked;
    
    const params = new URLSearchParams();
    if (route) params.append('route', route);
    if (onlyLocated) params.append('located', '1');
    
    axios.get(`/api/vehicles?${params.toString()}`)
        .then(response => {
            const vehicles = response.data.data || response.data;
            currentVehicles = vehicles;
            updateMap(vehicles);
            updateVehicleList(vehicles);
            updateStats(vehicles);
            updateLastUpdateTime();
        })
        .catch(error => {
            console.error('Error loading vehicles:', error);
            document.getElementById('vehicleList').innerHTML = `
                <div class="text-center py-3">
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        Error loading vehicles
                    </div>
                    <button class="btn btn-sm btn-outline-danger mt-2" onclick="loadVehicles()">
                        Retry
                    </button>
                </div>
            `;
        });
}

function updateMap(vehicles) {
    // Clear existing markers
    vectorSource.clear();
    
    // Add vehicle markers
    vehicles.forEach(vehicle => {
        if (vehicle.latitude && vehicle.longitude) {
            const coordinate = ol.proj.fromLonLat([vehicle.longitude, vehicle.latitude]);
            
            const feature = new ol.Feature({
                geometry: new ol.geometry.Point(coordinate),
                vehicle: vehicle
            });
            
            vectorSource.addFeature(feature);
        }
    });
    
    // Fit map to show all vehicles if there are any located vehicles
    const locatedVehicles = vehicles.filter(v => v.latitude && v.longitude);
    if (locatedVehicles.length > 0) {
        const extent = vectorSource.getExtent();
        if (extent && !ol.extent.isEmpty(extent)) {
            map.getView().fit(extent, {
                padding: [50, 50, 50, 50],
                maxZoom: 15
            });
        }
    }
}

function updateVehicleList(vehicles) {
    const container = document.getElementById('vehicleList');
    
    if (vehicles.length === 0) {
        container.innerHTML = `
            <div class="text-center py-4">
                <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                <p class="text-muted mt-2">No vehicles found</p>
            </div>
        `;
        return;
    }
    
    const vehiclesHtml = vehicles.map(vehicle => {
        const hasLocation = vehicle.latitude && vehicle.longitude;
        const statusClass = hasLocation ? 'status-located' : 'status-offline';
        const statusText = hasLocation ? 'Located' : 'Offline';
        
        return `
            <div class="vehicle-list-item" onclick="focusVehicle(${vehicle.id})">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold mb-1">
                            <span class="vehicle-status-dot ${statusClass}"></span>
                            ${vehicle.van_no}
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-geo-alt"></i> ${vehicle.route || 'No route'}
                        </small>
                        ${vehicle.driver_name ? `<br><small class="text-muted">
                            <i class="bi bi-person"></i> ${vehicle.driver_name}
                        </small>` : ''}
                    </div>
                    <div class="text-end">
                        <span class="badge bg-${hasLocation ? 'success' : 'secondary'} mb-1">
                            ${statusText}
                        </span>
                        ${hasLocation ? `<br><small class="text-muted">
                            ${vehicle.latitude.toFixed(4)}, ${vehicle.longitude.toFixed(4)}
                        </small>` : ''}
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    container.innerHTML = vehiclesHtml;
}

function updateStats(vehicles) {
    const total = vehicles.length;
    const located = vehicles.filter(v => v.latitude && v.longitude).length;
    const offline = total - located;
    
    document.getElementById('totalVehicles').textContent = total;
    document.getElementById('locatedVehicles').textContent = located;
    document.getElementById('offlineVehicles').textContent = offline;
}

function updateLastUpdateTime() {
    const now = new Date();
    document.getElementById('lastUpdate').textContent = now.toLocaleTimeString();
}

function showPopup(coordinate, vehicle) {
    const hasLocation = vehicle.latitude && vehicle.longitude;
    const content = document.getElementById('popup-content');
    
    content.innerHTML = `
        <div class="popup-vehicle-info">
            <h6 class="mb-2">
                <i class="bi bi-bus-front text-primary"></i>
                ${vehicle.van_no}
            </h6>
            <p class="mb-1">
                <strong>Route:</strong> ${vehicle.route || 'Not assigned'}
            </p>
            <p class="mb-1">
                <strong>Driver:</strong> ${vehicle.driver_name || 'Not assigned'}
            </p>
            ${hasLocation ? `
                <p class="mb-2">
                    <strong>Location:</strong><br>
                    <small class="text-muted">
                        ${vehicle.latitude.toFixed(6)}, ${vehicle.longitude.toFixed(6)}
                    </small>
                </p>
            ` : `
                <p class="mb-2 text-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    No GPS data available
                </p>
            `}
            <div class="mt-2">
                <button class="btn btn-sm btn-primary" onclick="showVehicleModal(${vehicle.id})">
                    View Details
                </button>
            </div>
        </div>
    `;
    
    popupOverlay.setPosition(coordinate);
}

function focusVehicle(vehicleId) {
    const vehicle = currentVehicles.find(v => v.id === vehicleId);
    if (vehicle && vehicle.latitude && vehicle.longitude) {
        const coordinate = ol.proj.fromLonLat([vehicle.longitude, vehicle.latitude]);
        map.getView().setCenter(coordinate);
        map.getView().setZoom(16);
        showPopup(coordinate, vehicle);
    }
}

function showVehicleModal(vehicleId) {
    const vehicle = currentVehicles.find(v => v.id === vehicleId);
    if (!vehicle) return;
    
    document.getElementById('modalVehicleTitle').textContent = `Vehicle ${vehicle.van_no}`;
    
    const hasLocation = vehicle.latitude && vehicle.longitude;
    const content = `
        <div class="row">
            <div class="col-md-6">
                <h6>Vehicle Information</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Van Number:</strong></td>
                        <td>${vehicle.van_no}</td>
                    </tr>
                    <tr>
                        <td><strong>Route:</strong></td>
                        <td>${vehicle.route || 'Not assigned'}</td>
                    </tr>
                    <tr>
                        <td><strong>Driver:</strong></td>
                        <td>${vehicle.driver_name || 'Not assigned'}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span class="badge bg-${hasLocation ? 'success' : 'secondary'}">
                                ${hasLocation ? 'Located' : 'No GPS'}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Location Information</h6>
                ${hasLocation ? `
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Latitude:</strong></td>
                            <td>${vehicle.latitude.toFixed(6)}</td>
                        </tr>
                        <tr>
                            <td><strong>Longitude:</strong></td>
                            <td>${vehicle.longitude.toFixed(6)}</td>
                        </tr>
                        <tr>
                            <td><strong>Last Updated:</strong></td>
                            <td>${new Date(vehicle.updated_at).toLocaleString()}</td>
                        </tr>
                    </table>
                ` : `
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-geo-alt-slash" style="font-size: 2rem;"></i>
                        <p class="mt-2">No GPS data available</p>
                    </div>
                `}
            </div>
        </div>
    `;
    
    document.getElementById('modalVehicleContent').innerHTML = content;
    
    @if(auth()->user()->isAdmin())
        document.getElementById('modalEditButton').href = `/vehicles/${vehicle.id}/edit`;
    @endif
    
    new bootstrap.Modal(document.getElementById('vehicleModal')).show();
    
    // Close popup
    popupOverlay.setPosition(undefined);
}

function centerMap() {
    if (currentVehicles.length === 0) return;
    
    const locatedVehicles = currentVehicles.filter(v => v.latitude && v.longitude);
    if (locatedVehicles.length === 0) {
        // Center on Delhi if no vehicles located
        map.getView().setCenter(ol.proj.fromLonLat([77.2090, 28.6139]));
        map.getView().setZoom(12);
    } else {
        const extent = vectorSource.getExtent();
        if (extent && !ol.extent.isEmpty(extent)) {
            map.getView().fit(extent, {
                padding: [50, 50, 50, 50],
                maxZoom: 15
            });
        }
    }
}

function refreshMap() {
    loadVehicles();
}

function setupEventListeners() {
    document.getElementById('routeFilter').addEventListener('change', loadVehicles);
    document.getElementById('showOnlyLocated').addEventListener('change', loadVehicles);
    document.getElementById('autoRefresh').addEventListener('change', function() {
        if (this.checked) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });
}

function startAutoRefresh() {
    stopAutoRefresh(); // Clear existing interval
    autoRefreshInterval = setInterval(loadVehicles, 30000); // Refresh every 30 seconds
}

function stopAutoRefresh() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
        autoRefreshInterval = null;
    }
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    stopAutoRefresh();
});
</script>
@endpush
