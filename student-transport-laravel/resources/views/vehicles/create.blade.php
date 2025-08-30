@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle text-primary"></i>
                        Add New Vehicle
                    </h5>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Vehicles
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('vehicles.store') }}" method="POST" id="vehicleForm">
                    @csrf
                    
                    <div class="row">
                        <!-- Van Number -->
                        <div class="col-md-6 mb-3">
                            <label for="van_no" class="form-label">
                                <i class="bi bi-bus-front"></i>
                                Van Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('van_no') is-invalid @enderror" 
                                   id="van_no" 
                                   name="van_no" 
                                   value="{{ old('van_no') }}" 
                                   placeholder="e.g., VAN-001"
                                   required>
                            @error('van_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter a unique van number</div>
                        </div>
                        
                        <!-- Route -->
                        <div class="col-md-6 mb-3">
                            <label for="route" class="form-label">
                                <i class="bi bi-geo-alt"></i>
                                Route
                            </label>
                            <select class="form-select @error('route') is-invalid @enderror" 
                                    id="route" 
                                    name="route">
                                <option value="">Select Route</option>
                                <option value="Route A" {{ old('route') == 'Route A' ? 'selected' : '' }}>Route A</option>
                                <option value="Route B" {{ old('route') == 'Route B' ? 'selected' : '' }}>Route B</option>
                                <option value="Route C" {{ old('route') == 'Route C' ? 'selected' : '' }}>Route C</option>
                                <option value="Route D" {{ old('route') == 'Route D' ? 'selected' : '' }}>Route D</option>
                                <option value="Route E" {{ old('route') == 'Route E' ? 'selected' : '' }}>Route E</option>
                                <option value="Custom" {{ old('route') == 'Custom' ? 'selected' : '' }}>Custom Route</option>
                            </select>
                            @error('route')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Custom Route Input -->
                    <div class="row" id="customRouteRow" style="display: none;">
                        <div class="col-12 mb-3">
                            <label for="custom_route" class="form-label">
                                <i class="bi bi-pencil"></i>
                                Custom Route Name
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="custom_route" 
                                   name="custom_route" 
                                   placeholder="Enter custom route name">
                        </div>
                    </div>
                    
                    <!-- Driver Name -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="driver_name" class="form-label">
                                <i class="bi bi-person"></i>
                                Driver Name
                            </label>
                            <input type="text" 
                                   class="form-control @error('driver_name') is-invalid @enderror" 
                                   id="driver_name" 
                                   name="driver_name" 
                                   value="{{ old('driver_name') }}" 
                                   placeholder="Enter driver's full name">
                            @error('driver_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Driver Contact -->
                        <div class="col-md-6 mb-3">
                            <label for="driver_contact" class="form-label">
                                <i class="bi bi-telephone"></i>
                                Driver Contact
                            </label>
                            <input type="tel" 
                                   class="form-control @error('driver_contact') is-invalid @enderror" 
                                   id="driver_contact" 
                                   name="driver_contact" 
                                   value="{{ old('driver_contact') }}" 
                                   placeholder="e.g., +91-9876543210">
                            @error('driver_contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Location Section -->
                    <div class="card bg-light mb-4">
                        <div class="card-header bg-transparent">
                            <h6 class="mb-0">
                                <i class="bi bi-geo-alt-fill text-success"></i>
                                GPS Location (Optional)
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="latitude" class="form-label">
                                        <i class="bi bi-compass"></i>
                                        Latitude
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('latitude') is-invalid @enderror" 
                                           id="latitude" 
                                           name="latitude" 
                                           value="{{ old('latitude') }}" 
                                           step="any" 
                                           placeholder="e.g., 28.6139">
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="longitude" class="form-label">
                                        <i class="bi bi-compass"></i>
                                        Longitude
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('longitude') is-invalid @enderror" 
                                           id="longitude" 
                                           name="longitude" 
                                           value="{{ old('longitude') }}" 
                                           step="any" 
                                           placeholder="e.g., 77.2090">
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="btn-group w-100">
                                        <button type="button" class="btn btn-outline-info" onclick="getCurrentLocation()">
                                            <i class="bi bi-crosshair"></i>
                                            Use Current Location
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="openMapPicker()">
                                            <i class="bi bi-map"></i>
                                            Pick from Map
                                        </button>
                                        <button type="button" class="btn btn-outline-warning" onclick="clearLocation()">
                                            <i class="bi bi-x-circle"></i>
                                            Clear Location
                                        </button>
                                    </div>
                                    <div class="form-text mt-2">
                                        <i class="bi bi-info-circle"></i>
                                        Location helps track the vehicle on the map. You can add it later if not available now.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Notes -->
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="notes" class="form-label">
                                <i class="bi bi-sticky"></i>
                                Additional Notes
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Any additional information about this vehicle...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Cancel
                                </a>
                                <div>
                                    <button type="button" class="btn btn-outline-primary me-2" onclick="previewVehicle()">
                                        <i class="bi bi-eye"></i>
                                        Preview
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i>
                                        Add Vehicle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Map Picker Modal -->
<div class="modal fade" id="mapPickerModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-map"></i>
                    Pick Location from Map
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    Click on the map to select a location for the vehicle.
                </div>
                <div id="mapPicker" class="map-container"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="usePickedLocation()">Use This Location</button>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-eye"></i>
                    Vehicle Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Preview content will be populated by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Edit More</button>
                <button type="button" class="btn btn-primary" onclick="submitForm()">
                    <i class="bi bi-check-circle"></i>
                    Add Vehicle
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
.form-label {
    font-weight: 600;
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.card {
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.btn {
    transition: all 0.3s ease;
}

.map-container {
    height: 400px;
    width: 100%;
}

.location-picked {
    background-color: #d1ecf1 !important;
    border-color: #bee5eb !important;
}

.loading-spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #007bff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endpush

@push('scripts')
<script>
let mapPicker;
let pickedCoordinate;
let pickedMarker;

document.addEventListener('DOMContentLoaded', function() {
    setupCustomRouteToggle();
    setupFormValidation();
});

function setupCustomRouteToggle() {
    const routeSelect = document.getElementById('route');
    const customRouteRow = document.getElementById('customRouteRow');
    
    routeSelect.addEventListener('change', function() {
        if (this.value === 'Custom') {
            customRouteRow.style.display = 'block';
            document.getElementById('custom_route').required = true;
        } else {
            customRouteRow.style.display = 'none';
            document.getElementById('custom_route').required = false;
            document.getElementById('custom_route').value = '';
        }
    });
    
    // Check initial value
    if (routeSelect.value === 'Custom') {
        customRouteRow.style.display = 'block';
        document.getElementById('custom_route').required = true;
    }
}

function setupFormValidation() {
    const form = document.getElementById('vehicleForm');
    
    form.addEventListener('submit', function(e) {
        // Handle custom route
        const routeSelect = document.getElementById('route');
        const customRoute = document.getElementById('custom_route');
        
        if (routeSelect.value === 'Custom' && customRoute.value.trim()) {
            routeSelect.value = customRoute.value.trim();
        }
        
        // Validate coordinates
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;
        
        if ((lat && !lng) || (!lat && lng)) {
            e.preventDefault();
            alert('Please provide both latitude and longitude, or leave both empty.');
            return false;
        }
    });
}

function getCurrentLocation() {
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    
    button.innerHTML = '<span class="loading-spinner"></span> Getting location...';
    button.disabled = true;
    
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by this browser.');
        button.innerHTML = originalText;
        button.disabled = false;
        return;
    }
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            document.getElementById('latitude').value = position.coords.latitude.toFixed(6);
            document.getElementById('longitude').value = position.coords.longitude.toFixed(6);
            
            // Add visual feedback
            document.getElementById('latitude').classList.add('location-picked');
            document.getElementById('longitude').classList.add('location-picked');
            
            setTimeout(() => {
                document.getElementById('latitude').classList.remove('location-picked');
                document.getElementById('longitude').classList.remove('location-picked');
            }, 2000);
            
            button.innerHTML = originalText;
            button.disabled = false;
        },
        function(error) {
            let message = 'Unable to get location. ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message += 'Location access denied by user.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message += 'Location information unavailable.';
                    break;
                case error.TIMEOUT:
                    message += 'Location request timed out.';
                    break;
            }
            alert(message);
            button.innerHTML = originalText;
            button.disabled = false;
        },
        {
            timeout: 10000,
            enableHighAccuracy: true
        }
    );
}

function openMapPicker() {
    const modal = new bootstrap.Modal(document.getElementById('mapPickerModal'));
    modal.show();
    
    // Initialize map when modal is shown
    document.getElementById('mapPickerModal').addEventListener('shown.bs.modal', function() {
        if (!mapPicker) {
            initializeMapPicker();
        }
    }, { once: true });
}

function initializeMapPicker() {
    const currentLat = document.getElementById('latitude').value || 28.6139;
    const currentLng = document.getElementById('longitude').value || 77.2090;
    
    mapPicker = new ol.Map({
        target: 'mapPicker',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM()
            })
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat([currentLng, currentLat]),
            zoom: 12
        })
    });
    
    // Add existing marker if coordinates exist
    if (document.getElementById('latitude').value && document.getElementById('longitude').value) {
        addMarkerToMap([currentLng, currentLat]);
    }
    
    // Add click handler
    mapPicker.on('singleclick', function(event) {
        const coordinate = ol.proj.toLonLat(event.coordinate);
        pickedCoordinate = coordinate;
        addMarkerToMap(coordinate);
    });
}

function addMarkerToMap(coordinate) {
    // Remove existing marker
    if (pickedMarker) {
        mapPicker.removeLayer(pickedMarker);
    }
    
    // Add new marker
    const vectorSource = new ol.source.Vector({
        features: [
            new ol.Feature({
                geometry: new ol.geometry.Point(ol.proj.fromLonLat(coordinate))
            })
        ]
    });
    
    pickedMarker = new ol.layer.Vector({
        source: vectorSource,
        style: new ol.style.Style({
            image: new ol.style.Icon({
                anchor: [0.5, 1],
                src: 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(`
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="red">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                        <circle cx="12" cy="9" r="2.5" fill="white"/>
                    </svg>
                `)
            })
        })
    });
    
    mapPicker.addLayer(pickedMarker);
}

function usePickedLocation() {
    if (pickedCoordinate) {
        document.getElementById('latitude').value = pickedCoordinate[1].toFixed(6);
        document.getElementById('longitude').value = pickedCoordinate[0].toFixed(6);
        
        // Add visual feedback
        document.getElementById('latitude').classList.add('location-picked');
        document.getElementById('longitude').classList.add('location-picked');
        
        setTimeout(() => {
            document.getElementById('latitude').classList.remove('location-picked');
            document.getElementById('longitude').classList.remove('location-picked');
        }, 2000);
        
        bootstrap.Modal.getInstance(document.getElementById('mapPickerModal')).hide();
    } else {
        alert('Please click on the map to select a location first.');
    }
}

function clearLocation() {
    document.getElementById('latitude').value = '';
    document.getElementById('longitude').value = '';
}

function previewVehicle() {
    const vanNo = document.getElementById('van_no').value || 'Not specified';
    const route = document.getElementById('route').value === 'Custom' 
        ? document.getElementById('custom_route').value || 'Custom route'
        : document.getElementById('route').value || 'Not assigned';
    const driverName = document.getElementById('driver_name').value || 'Not assigned';
    const driverContact = document.getElementById('driver_contact').value || 'Not provided';
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    const notes = document.getElementById('notes').value || 'No additional notes';
    
    const hasLocation = latitude && longitude;
    
    const previewContent = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="border-bottom pb-2">Vehicle Information</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Van Number:</strong></td>
                        <td>${vanNo}</td>
                    </tr>
                    <tr>
                        <td><strong>Route:</strong></td>
                        <td>${route}</td>
                    </tr>
                    <tr>
                        <td><strong>Driver Name:</strong></td>
                        <td>${driverName}</td>
                    </tr>
                    <tr>
                        <td><strong>Driver Contact:</strong></td>
                        <td>${driverContact}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="border-bottom pb-2">Location Information</h6>
                ${hasLocation ? `
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Latitude:</strong></td>
                            <td>${latitude}</td>
                        </tr>
                        <tr>
                            <td><strong>Longitude:</strong></td>
                            <td>${longitude}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td><span class="badge bg-success">Located</span></td>
                        </tr>
                    </table>
                ` : `
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-geo-alt-slash" style="font-size: 2rem;"></i>
                        <p class="mt-2">No GPS location set</p>
                    </div>
                `}
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <h6 class="border-bottom pb-2">Additional Notes</h6>
                <p class="text-muted">${notes}</p>
            </div>
        </div>
    `;
    
    document.getElementById('previewContent').innerHTML = previewContent;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function submitForm() {
    bootstrap.Modal.getInstance(document.getElementById('previewModal')).hide();
    document.getElementById('vehicleForm').submit();
}
</script>
@endpush
