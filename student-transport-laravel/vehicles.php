<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Management - Student Transport System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- OpenLayers CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v7.5.2/ol.css" type="text/css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Glassmorphism Effects */
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .glass-intense {
            backdrop-filter: blur(25px);
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* Navigation */
        .navbar {
            backdrop-filter: blur(30px);
            background: rgba(255, 255, 255, 0.1) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        /* Page Header */
        .page-header {
            padding: 120px 0 50px;
            text-align: center;
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: slideInDown 1s ease;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            animation: slideInUp 1s ease;
        }

        /* Statistics Cards */
        .stats-grid {
            margin-bottom: 3rem;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-icon {
            font-size: 2.5rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1rem;
        }

        /* Controls Section */
        .controls-section {
            margin-bottom: 2rem;
        }

        .search-control {
            position: relative;
        }

        .search-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            color: white;
            padding: 12px 20px 12px 50px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            outline: none;
            color: white;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
        }

        .filter-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            color: white;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            outline: none;
            color: white;
        }

        .filter-select option {
            background: #2a2a2a;
            color: white;
        }

        .btn-add {
            background: var(--success-gradient);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            padding: 12px 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
        }

        /* Vehicle Grid */
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .vehicle-card {
            position: relative;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            overflow: hidden;
            cursor: pointer;
        }

        .vehicle-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .vehicle-card:hover::before {
            opacity: 1;
        }

        .vehicle-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }

        .vehicle-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .vehicle-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            margin: 0;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .status-active {
            background: var(--success-gradient);
            color: white;
        }

        .status-maintenance {
            background: var(--warning-gradient);
            color: #333;
        }

        .status-inactive {
            background: var(--secondary-gradient);
            color: white;
        }

        .vehicle-details {
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .detail-icon {
            margin-right: 0.8rem;
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .vehicle-actions {
            display: flex;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }

        .btn-action {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-edit {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-edit:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            color: white;
        }

        .btn-view {
            background: var(--success-gradient);
            color: white;
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: white;
        }

        /* Map Container */
        .map-container {
            height: 300px;
            border-radius: 15px;
            overflow: hidden;
            margin-top: 1rem;
            background: #f8f9fa;
            position: relative;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .map-container .ol-viewport {
            border-radius: 15px;
        }

        .vehicle-map {
            width: 100%;
            height: 100%;
            border-radius: 15px;
        }

        .map-container .ol-control {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }

        .map-container .ol-zoom button {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
        }

        .map-container .ol-zoom button:hover {
            background: rgba(255, 255, 255, 0.3) !important;
        }

        /* Global Map Container */
        .global-map-container {
            height: 500px;
            border-radius: 20px;
            overflow: hidden;
            margin: 2rem 0;
            background: #f8f9fa;
            border: 2px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .global-map-container .ol-viewport {
            border-radius: 20px;
        }

        #globalMap {
            width: 100%;
            height: 100%;
            border-radius: 20px;
        }

        .map-toggle-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .map-toggle-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .location-btn {
            position: absolute;
            bottom: 70px;
            right: 15px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #333;
            padding: 12px;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .location-btn:hover {
            background: rgba(255, 255, 255, 1);
            transform: scale(1.1);
        }

        .location-btn.active {
            background: #007bff;
            color: white;
        }

        .location-btn.loading {
            animation: spin 1s linear infinite;
        }

        /* Vehicle Popup */
        .ol-popup {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            font-family: 'Poppins', sans-serif;
            min-width: 200px;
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
            border-top-color: rgba(255, 255, 255, 0.95);
            border-width: 10px;
            left: 48px;
            margin-left: -10px;
        }

        .ol-popup:before {
            border-top-color: rgba(255, 255, 255, 0.3);
            border-width: 11px;
            left: 48px;
            margin-left: -11px;
        }

        .ol-popup-closer {
            text-decoration: none;
            position: absolute;
            top: 8px;
            right: 8px;
            color: #666;
            font-weight: bold;
        }

        .ol-popup-closer:hover {
            color: #333;
        }

        .popup-content h6 {
            margin: 0 0 10px 0;
            color: #333;
            font-weight: 600;
        }

        .popup-content p {
            margin: 5px 0;
            color: #666;
            font-size: 0.9rem;
        }

        .popup-content .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .popup-content .status-active {
            background: #28a745;
            color: white;
        }

        .popup-content .status-maintenance {
            background: #ffc107;
            color: #333;
        }

        .popup-content .status-inactive {
            background: #dc3545;
            color: white;
        }

        /* Animations */
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .fade-in {
            animation: fadeIn 0.8s ease;
        }

        .pulse {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Loading States */
        .loading {
            text-align: center;
            padding: 3rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2.5rem;
            }
            
            .vehicles-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .vehicle-card {
                padding: 1.5rem;
            }
            
            .controls-section .row > div {
                margin-bottom: 1rem;
            }
        }

        /* Ripple Effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Back Button */
        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 15px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-bus-front me-2"></i>
                Student Transport System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="vehicles.php">Vehicles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <a href="index.php" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Back to Home
            </a>
            <h1 class="page-title">Vehicle Management</h1>
            <p class="page-subtitle">Monitor and manage your entire fleet in real-time</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Statistics Grid -->
        <div class="row stats-grid">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="glass stat-card fade-in">
                    <i class="bi bi-truck stat-icon pulse"></i>
                    <div class="stat-number" id="totalVehicles">15</div>
                    <div class="stat-label">Total Vehicles</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="glass stat-card fade-in" style="animation-delay: 0.2s;">
                    <i class="bi bi-check-circle stat-icon pulse"></i>
                    <div class="stat-number" id="activeVehicles">12</div>
                    <div class="stat-label">Active Now</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="glass stat-card fade-in" style="animation-delay: 0.4s;">
                    <i class="bi bi-tools stat-icon pulse"></i>
                    <div class="stat-number" id="maintenanceVehicles">2</div>
                    <div class="stat-label">In Maintenance</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="glass stat-card fade-in" style="animation-delay: 0.6s;">
                    <i class="bi bi-geo-alt stat-icon pulse"></i>
                    <div class="stat-number" id="routesCount">8</div>
                    <div class="stat-label">Active Routes</div>
                </div>
            </div>
        </div>

        <!-- Controls Section -->
        <div class="glass-intense controls-section p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="search-control">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" class="search-input" id="searchInput" placeholder="Search vehicles...">
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <select class="filter-select" id="typeFilter">
                        <option value="">All Types</option>
                        <option value="bus">Bus</option>
                        <option value="van">Van</option>
                        <option value="car">Car</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3 mb-md-0">
                    <select class="filter-select" id="sortFilter">
                        <option value="">Default Sort</option>
                        <option value="distance">By Distance</option>
                        <option value="name">By Name</option>
                        <option value="status">By Status</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-add w-100" onclick="addNewVehicle()">
                        <i class="bi bi-plus-lg me-2"></i>Add Vehicle
                    </button>
                </div>
            </div>
        </div>

        <!-- Vehicles Grid -->
        <div class="glass-intense p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-white mb-0">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Live Vehicle Tracking
                </h4>
                <button class="map-toggle-btn" onclick="toggleMapView()">
                    <i class="bi bi-map me-2"></i>
                    <span id="mapToggleText">Show Map</span>
                </button>
            </div>
            
            <!-- Global Map Container -->
            <div class="global-map-container" id="globalMapContainer" style="display: none;">
                <div id="globalMap"></div>
                <!-- Map Popup -->
                <div id="popup" class="ol-popup">
                    <a href="#" id="popup-closer" class="ol-popup-closer"></a>
                    <div id="popup-content" class="popup-content"></div>
                </div>
                <!-- My Location Button -->
                <button class="location-btn" id="locationBtn" onclick="toggleUserLocation()" title="Show My Location">
                    <i class="bi bi-geo-alt-fill"></i>
                </button>
            </div>
        </div>

        <div class="vehicles-grid" id="vehiclesGrid">
            <!-- Loading State -->
            <div class="loading" id="loading">
                <div class="loading-spinner"></div>
                <p>Loading vehicles...</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- OpenLayers JS -->
    <script src="https://cdn.jsdelivr.net/npm/ol@v7.5.2/dist/ol.js"></script>
    <script>
        // Sample vehicle data with real coordinates (New York area)
        const vehicles = [
            {
                id: 1,
                name: "School Bus Alpha",
                type: "bus",
                status: "active",
                driver: "John Smith",
                route: "Route A - Downtown",
                capacity: 45,
                currentLocation: "Main St & 5th Ave",
                lastUpdate: "2 mins ago",
                speed: "35 km/h",
                fuel: "78%",
                lat: 40.7128,
                lng: -74.0060
            },
            {
                id: 2,
                name: "Transport Van Beta",
                type: "van",
                status: "active",
                driver: "Sarah Johnson",
                route: "Route B - Suburbs",
                capacity: 12,
                currentLocation: "Oak Ridge Elementary",
                lastUpdate: "1 min ago",
                speed: "42 km/h",
                fuel: "65%",
                lat: 40.7580,
                lng: -73.9855
            },
            {
                id: 3,
                name: "School Bus Gamma",
                type: "bus",
                status: "maintenance",
                driver: "Mike Wilson",
                route: "Route C - Uptown",
                capacity: 50,
                currentLocation: "Service Center",
                lastUpdate: "30 mins ago",
                speed: "0 km/h",
                fuel: "45%",
                lat: 40.7831,
                lng: -73.9712
            },
            {
                id: 4,
                name: "Mini Van Delta",
                type: "van",
                status: "active",
                driver: "Lisa Brown",
                route: "Route D - West Side",
                capacity: 8,
                currentLocation: "Westfield Academy",
                lastUpdate: "5 mins ago",
                speed: "28 km/h",
                fuel: "92%",
                lat: 40.7505,
                lng: -73.9934
            },
            {
                id: 5,
                name: "School Bus Epsilon",
                type: "bus",
                status: "inactive",
                driver: "David Martinez",
                route: "Route E - East Side",
                capacity: 42,
                currentLocation: "Depot Parking",
                lastUpdate: "2 hours ago",
                speed: "0 km/h",
                fuel: "100%",
                lat: 40.7282,
                lng: -73.9942
            },
            {
                id: 6,
                name: "Transport Van Zeta",
                type: "van",
                status: "active",
                driver: "Jennifer Davis",
                route: "Route F - North District",
                capacity: 15,
                currentLocation: "Lincoln Middle School",
                lastUpdate: "3 mins ago",
                speed: "38 km/h",
                fuel: "71%",
                lat: 40.7614,
                lng: -73.9776
            }
        ];

        let filteredVehicles = [...vehicles];
        let globalMap = null;
        let vehicleMaps = {};
        let isMapVisible = false;
        let userLocation = null;
        let userLocationMarker = null;

        // OpenLayers Map Functions
        function initializeGlobalMap() {
            try {
                // Create the global map
                globalMap = new ol.Map({
                    target: 'globalMap',
                    layers: [
                        new ol.layer.Tile({
                            source: new ol.source.OSM()
                        })
                    ],
                    view: new ol.View({
                        center: ol.proj.fromLonLat([-74.0060, 40.7128]), // NYC center
                        zoom: 11
                    })
                });

                // Create popup overlay
                const popup = new ol.Overlay({
                    element: document.getElementById('popup'),
                    positioning: 'bottom-center',
                    stopEvent: false,
                    offset: [0, -50]
                });
                globalMap.addOverlay(popup);

                // Add popup close functionality
                document.getElementById('popup-closer').onclick = function() {
                    popup.setPosition(undefined);
                    return false;
                };

                // Add click handler for vehicle markers
                globalMap.on('click', function(event) {
                    const feature = globalMap.forEachFeatureAtPixel(event.pixel, function(feature) {
                        return feature;
                    });

                    if (feature) {
                        const vehicle = feature.get('vehicle');
                        const isUserLocation = feature.get('isUserLocation');
                        
                        if (vehicle) {
                            const coordinate = event.coordinate;
                            const content = `
                                <h6>${vehicle.name}</h6>
                                <p><strong>Driver:</strong> ${vehicle.driver}</p>
                                <p><strong>Route:</strong> ${vehicle.route}</p>
                                <p><strong>Status:</strong> <span class="status-badge status-${vehicle.status}">${vehicle.status}</span></p>
                                <p><strong>Speed:</strong> ${vehicle.speed}</p>
                                <p><strong>Fuel:</strong> ${vehicle.fuel}</p>
                                <p><strong>Last Update:</strong> ${vehicle.lastUpdate}</p>
                            `;
                            document.getElementById('popup-content').innerHTML = content;
                            popup.setPosition(coordinate);
                        } else if (isUserLocation) {
                            const coordinate = event.coordinate;
                            const content = `
                                <h6><i class="bi bi-person-circle me-2"></i>My Location</h6>
                                <p><strong>Coordinates:</strong> ${ol.proj.toLonLat(coordinate)[1].toFixed(6)}, ${ol.proj.toLonLat(coordinate)[0].toFixed(6)}</p>
                                <p><strong>Accuracy:</strong> ±${userLocation.accuracy}m</p>
                                <p><em>Your current position</em></p>
                            `;
                            document.getElementById('popup-content').innerHTML = content;
                            popup.setPosition(coordinate);
                        }
                    }
                });

                // Add markers after map is loaded
                setTimeout(() => {
                    updateGlobalMapMarkers();
                }, 500);

                console.log('Global map initialized successfully');
            } catch (error) {
                console.error('Error initializing global map:', error);
            }
        }

        function updateGlobalMapMarkers() {
            if (!globalMap) {
                console.warn('Global map not initialized');
                return;
            }

            try {
                // Remove existing vehicle layers
                const layers = globalMap.getLayers().getArray();
                layers.forEach(layer => {
                    if (layer.get('name') === 'vehicles') {
                        globalMap.removeLayer(layer);
                    }
                });

                // Create features for each vehicle
                const features = filteredVehicles.map(vehicle => {
                    const feature = new ol.Feature({
                        geometry: new ol.geom.Point(ol.proj.fromLonLat([vehicle.lng, vehicle.lat])),
                        vehicle: vehicle
                    });

                    // Set style based on vehicle status
                    const color = getVehicleColor(vehicle);
                    
                    feature.setStyle(new ol.style.Style({
                        image: new ol.style.Circle({
                            radius: 10,
                            fill: new ol.style.Fill({
                                color: color
                            }),
                            stroke: new ol.style.Stroke({
                                color: 'white',
                                width: 3
                            })
                        }),
                        text: new ol.style.Text({
                            text: getVehicleIcon(vehicle),
                            font: '14px sans-serif',
                            fill: new ol.style.Fill({
                                color: 'white'
                            })
                        })
                    }));

                    return feature;
                });

                // Create vector layer for vehicles
                const vectorLayer = new ol.layer.Vector({
                    name: 'vehicles',
                    source: new ol.source.Vector({
                        features: features
                    })
                });

                globalMap.addLayer(vectorLayer);
                console.log(`Updated global map with ${features.length} vehicles`);
            } catch (error) {
                console.error('Error updating global map markers:', error);
            }
        }

        function initializeVehicleMap(vehicle) {
            const mapId = `map-${vehicle.id}`;
            const mapElement = document.getElementById(mapId);
            
            if (!mapElement) {
                console.warn(`Map element not found for vehicle ${vehicle.id}`);
                return;
            }

            try {
                // Create individual map for vehicle
                const map = new ol.Map({
                    target: mapId,
                    layers: [
                        new ol.layer.Tile({
                            source: new ol.source.OSM()
                        })
                    ],
                    view: new ol.View({
                        center: ol.proj.fromLonLat([vehicle.lng, vehicle.lat]),
                        zoom: 15
                    }),
                    controls: ol.control.defaults({
                        zoom: true,
                        attribution: false
                    })
                });

                // Add vehicle marker
                const feature = new ol.Feature({
                    geometry: new ol.geom.Point(ol.proj.fromLonLat([vehicle.lng, vehicle.lat]))
                });

                const color = getVehicleColor(vehicle);
                
                feature.setStyle(new ol.style.Style({
                    image: new ol.style.Circle({
                        radius: 8,
                        fill: new ol.style.Fill({
                            color: color
                        }),
                        stroke: new ol.style.Stroke({
                            color: 'white',
                            width: 2
                        })
                    })
                }));

                const vectorLayer = new ol.layer.Vector({
                    source: new ol.source.Vector({
                        features: [feature]
                    })
                });

                map.addLayer(vectorLayer);
                vehicleMaps[vehicle.id] = map;
                
                console.log(`Vehicle map initialized for ${vehicle.name}`);
            } catch (error) {
                console.error(`Error initializing vehicle map for ${vehicle.name}:`, error);
            }
        }

        function getVehicleColor(vehicle) {
            switch (vehicle.status) {
                case 'active': return '#28a745';
                case 'maintenance': return '#ffc107';
                case 'inactive': return '#dc3545';
                default: return '#6c757d';
            }
        }

        function getVehicleIcon(vehicle) {
            switch (vehicle.type) {
                case 'bus': return 'B';
                case 'van': return 'V';
                case 'car': return 'C';
                default: return 'V';
            }
        }

        function toggleMapView() {
            const container = document.getElementById('globalMapContainer');
            const toggleText = document.getElementById('mapToggleText');
            
            if (isMapVisible) {
                container.style.display = 'none';
                toggleText.textContent = 'Show Map';
                isMapVisible = false;
            } else {
                container.style.display = 'block';
                toggleText.textContent = 'Hide Map';
                isMapVisible = true;
                
                // Initialize map if not already done
                if (!globalMap) {
                    setTimeout(() => {
                        initializeGlobalMap();
                    }, 300);
                } else {
                    // Resize map after showing
                    setTimeout(() => {
                        globalMap.updateSize();
                        updateGlobalMapMarkers();
                    }, 300);
                }
            }
        }

        // Geolocation Functions
        function toggleUserLocation() {
            const locationBtn = document.getElementById('locationBtn');
            
            if (userLocation) {
                // If location already exists, center map on it
                centerMapOnUserLocation();
                return;
            }

            if (!navigator.geolocation) {
                alert('Geolocation is not supported by this browser.');
                return;
            }

            // Show loading state
            locationBtn.classList.add('loading');
            locationBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i>';

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude,
                        accuracy: Math.round(position.coords.accuracy)
                    };
                    
                    addUserLocationToMap();
                    centerMapOnUserLocation();
                    
                    // Update button state
                    locationBtn.classList.remove('loading');
                    locationBtn.classList.add('active');
                    locationBtn.innerHTML = '<i class="bi bi-geo-alt-fill"></i>';
                    
                    console.log('User location detected:', userLocation);
                },
                function(error) {
                    locationBtn.classList.remove('loading');
                    locationBtn.innerHTML = '<i class="bi bi-geo-alt-fill"></i>';
                    
                    let errorMessage = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = "Location access denied by user.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = "Location information is unavailable.";
                            break;
                        case error.TIMEOUT:
                            errorMessage = "Location request timed out.";
                            break;
                        default:
                            errorMessage = "An unknown error occurred.";
                            break;
                    }
                    alert('Error getting location: ' + errorMessage);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000 // 5 minutes
                }
            );
        }

        function addUserLocationToMap() {
            if (!globalMap || !userLocation) return;

            // Remove existing user location marker
            removeUserLocationFromMap();

            // Create user location feature
            const userFeature = new ol.Feature({
                geometry: new ol.geom.Point(ol.proj.fromLonLat([userLocation.lng, userLocation.lat])),
                isUserLocation: true
            });

            // Style for user location marker
            userFeature.setStyle(new ol.style.Style({
                image: new ol.style.Circle({
                    radius: 12,
                    fill: new ol.style.Fill({
                        color: '#007bff'
                    }),
                    stroke: new ol.style.Stroke({
                        color: 'white',
                        width: 3
                    })
                }),
                text: new ol.style.Text({
                    text: '📍',
                    font: '16px sans-serif',
                    fill: new ol.style.Fill({
                        color: 'white'
                    })
                })
            }));

            // Create accuracy circle
            const accuracyFeature = new ol.Feature({
                geometry: new ol.geom.Circle(
                    ol.proj.fromLonLat([userLocation.lng, userLocation.lat]), 
                    userLocation.accuracy
                )
            });

            accuracyFeature.setStyle(new ol.style.Style({
                fill: new ol.style.Fill({
                    color: 'rgba(0, 123, 255, 0.1)'
                }),
                stroke: new ol.style.Stroke({
                    color: 'rgba(0, 123, 255, 0.3)',
                    width: 1
                })
            }));

            // Create user location layer
            userLocationMarker = new ol.layer.Vector({
                name: 'userLocation',
                source: new ol.source.Vector({
                    features: [accuracyFeature, userFeature]
                })
            });

            globalMap.addLayer(userLocationMarker);
        }

        function removeUserLocationFromMap() {
            if (!globalMap || !userLocationMarker) return;

            globalMap.removeLayer(userLocationMarker);
            userLocationMarker = null;
        }

        function centerMapOnUserLocation() {
            if (!globalMap || !userLocation) return;

            const view = globalMap.getView();
            const userCoord = ol.proj.fromLonLat([userLocation.lng, userLocation.lat]);
            
            view.animate({
                center: userCoord,
                zoom: 15,
                duration: 1000
            });
        }

        function calculateDistanceToVehicles() {
            if (!userLocation) return;

            filteredVehicles.forEach(vehicle => {
                const distance = calculateDistance(
                    userLocation.lat, userLocation.lng,
                    vehicle.lat, vehicle.lng
                );
                vehicle.distanceFromUser = distance;
            });

            // Sort vehicles by distance
            filteredVehicles.sort((a, b) => (a.distanceFromUser || 0) - (b.distanceFromUser || 0));
        }

        function calculateDistance(lat1, lng1, lat2, lng2) {
            const R = 6371; // Earth's radius in kilometers
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLng/2) * Math.sin(dLng/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            const distance = R * c;
            return Math.round(distance * 100) / 100; // Round to 2 decimal places
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.getElementById('loading').style.display = 'none';
                renderVehicles(filteredVehicles);
                updateStatistics();
                // Don't initialize global map immediately - wait for user to click toggle
            }, 1500); // Simulate loading time

            // Event listeners
            document.getElementById('searchInput').addEventListener('input', handleSearch);
            document.getElementById('statusFilter').addEventListener('change', handleFilter);
            document.getElementById('typeFilter').addEventListener('change', handleFilter);
            document.getElementById('sortFilter').addEventListener('change', handleFilter);

            // Add ripple effect to buttons
            addRippleEffect();
        });

        function renderVehicles(vehiclesToRender) {
            const grid = document.getElementById('vehiclesGrid');
            
            if (vehiclesToRender.length === 0) {
                grid.innerHTML = `
                    <div class="col-12 text-center py-5">
                        <div class="glass p-5">
                            <i class="bi bi-search" style="font-size: 4rem; color: rgba(255,255,255,0.5); margin-bottom: 1rem;"></i>
                            <h3 class="text-white mb-3">No vehicles found</h3>
                            <p class="text-white-50">Try adjusting your search criteria or filters</p>
                        </div>
                    </div>
                `;
                return;
            }

            grid.innerHTML = vehiclesToRender.map(vehicle => `
                <div class="vehicle-card glass fade-in" onclick="viewVehicleDetails(${vehicle.id})">
                    <div class="vehicle-header">
                        <h3 class="vehicle-title">${vehicle.name}</h3>
                        <span class="status-badge status-${vehicle.status}">${vehicle.status}</span>
                    </div>
                    
                    <div class="vehicle-details">
                        <div class="detail-item">
                            <i class="bi bi-person-fill detail-icon"></i>
                            <span>Driver: ${vehicle.driver}</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-map detail-icon"></i>
                            <span>${vehicle.route}</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-people-fill detail-icon"></i>
                            <span>Capacity: ${vehicle.capacity} students</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-geo-alt detail-icon"></i>
                            <span>${vehicle.currentLocation}</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-clock detail-icon"></i>
                            <span>Updated: ${vehicle.lastUpdate}</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-speedometer detail-icon"></i>
                            <span>Speed: ${vehicle.speed}</span>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-fuel-pump detail-icon"></i>
                            <span>Fuel: ${vehicle.fuel}</span>
                        </div>
                        ${vehicle.distanceFromUser ? `
                        <div class="detail-item">
                            <i class="bi bi-geo detail-icon"></i>
                            <span>Distance: ${vehicle.distanceFromUser} km away</span>
                        </div>
                        ` : ''}
                    </div>

                    <div class="map-container">
                        <div id="map-${vehicle.id}" class="vehicle-map"></div>
                    </div>
                    
                    <div class="vehicle-actions">
                        <button class="btn-action btn-edit" onclick="event.stopPropagation(); editVehicle(${vehicle.id})">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </button>
                        <button class="btn-action btn-view" onclick="event.stopPropagation(); trackVehicle(${vehicle.id})">
                            <i class="bi bi-geo-alt me-1"></i>Track
                        </button>
                    </div>
                </div>
            `).join('');

            // Initialize individual vehicle maps
            setTimeout(() => {
                vehiclesToRender.forEach(vehicle => {
                    initializeVehicleMap(vehicle);
                });
            }, 100);
        }

        function handleSearch() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            filterVehicles();
        }

        function handleFilter() {
            filterVehicles();
        }

        function filterVehicles() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;
            const sortFilter = document.getElementById('sortFilter').value;

            filteredVehicles = vehicles.filter(vehicle => {
                const matchesSearch = vehicle.name.toLowerCase().includes(searchTerm) ||
                                    vehicle.driver.toLowerCase().includes(searchTerm) ||
                                    vehicle.route.toLowerCase().includes(searchTerm);
                                    
                const matchesStatus = !statusFilter || vehicle.status === statusFilter;
                const matchesType = !typeFilter || vehicle.type === typeFilter;

                return matchesSearch && matchesStatus && matchesType;
            });

            // Calculate distances if user location is available
            if (userLocation) {
                calculateDistanceToVehicles();
            }

            // Apply sorting
            switch(sortFilter) {
                case 'distance':
                    if (userLocation) {
                        filteredVehicles.sort((a, b) => (a.distanceFromUser || 999) - (b.distanceFromUser || 999));
                    }
                    break;
                case 'name':
                    filteredVehicles.sort((a, b) => a.name.localeCompare(b.name));
                    break;
                case 'status':
                    const statusOrder = { 'active': 1, 'maintenance': 2, 'inactive': 3 };
                    filteredVehicles.sort((a, b) => statusOrder[a.status] - statusOrder[b.status]);
                    break;
                default:
                    // Default sort - restore original order
                    break;
            }

            renderVehicles(filteredVehicles);
            updateStatistics();
            
            // Re-initialize global map if visible
            if (isMapVisible) {
                setTimeout(() => {
                    updateGlobalMapMarkers();
                    if (userLocation) {
                        addUserLocationToMap();
                    }
                }, 100);
            }
        }

        function updateStatistics() {
            document.getElementById('totalVehicles').textContent = vehicles.length;
            document.getElementById('activeVehicles').textContent = vehicles.filter(v => v.status === 'active').length;
            document.getElementById('maintenanceVehicles').textContent = vehicles.filter(v => v.status === 'maintenance').length;
            document.getElementById('routesCount').textContent = new Set(vehicles.map(v => v.route)).size;
        }

        function viewVehicleDetails(vehicleId) {
            const vehicle = vehicles.find(v => v.id === vehicleId);
            if (vehicle) {
                alert(`Vehicle Details:\n\nName: ${vehicle.name}\nDriver: ${vehicle.driver}\nRoute: ${vehicle.route}\nStatus: ${vehicle.status}\nCapacity: ${vehicle.capacity} students\nCurrent Location: ${vehicle.currentLocation}\nLast Update: ${vehicle.lastUpdate}\nSpeed: ${vehicle.speed}\nFuel: ${vehicle.fuel}`);
            }
        }

        function editVehicle(vehicleId) {
            alert(`Edit functionality would open for Vehicle ID: ${vehicleId}`);
        }

        function trackVehicle(vehicleId) {
            const vehicle = vehicles.find(v => v.id === vehicleId);
            if (vehicle) {
                alert(`Real-time tracking activated for ${vehicle.name}\n\nCurrent Location: ${vehicle.currentLocation}\nCoordinates: ${vehicle.lat}, ${vehicle.lng}\nSpeed: ${vehicle.speed}\nLast Update: ${vehicle.lastUpdate}`);
            }
        }

        function addNewVehicle() {
            alert('Add New Vehicle functionality would open a form here');
        }

        function addRippleEffect() {
            document.querySelectorAll('.btn-action, .btn-add, .btn-back').forEach(button => {
                button.addEventListener('click', function(e) {
                    let ripple = document.createElement('span');
                    let rect = this.getBoundingClientRect();
                    let size = Math.max(rect.width, rect.height);
                    let x = e.clientX - rect.left - size / 2;
                    let y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        }

        // Simulate real-time updates
        setInterval(() => {
            vehicles.forEach(vehicle => {
                if (vehicle.status === 'active') {
                    // Simulate speed changes
                    const baseSpeed = parseInt(vehicle.speed);
                    const newSpeed = Math.max(0, baseSpeed + Math.random() * 10 - 5);
                    vehicle.speed = Math.round(newSpeed) + ' km/h';
                    
                    // Update last update time
                    const minutes = Math.floor(Math.random() * 5) + 1;
                    vehicle.lastUpdate = `${minutes} min${minutes > 1 ? 's' : ''} ago`;
                }
            });
            
            // Re-render if no filters are active
            if (filteredVehicles.length === vehicles.length) {
                renderVehicles(filteredVehicles);
            } else {
                // Update only filtered vehicles
                filteredVehicles.forEach(vehicle => {
                    if (vehicleMaps[vehicle.id]) {
                        // Update individual maps if needed
                        const map = vehicleMaps[vehicle.id];
                        // Could add real-time position updates here
                    }
                });
            }
            
            // Update global map markers if visible
            if (isMapVisible && globalMap) {
                updateGlobalMapMarkers();
            }
        }, 30000); // Update every 30 seconds

        // Add smooth scrolling and navbar effects
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.15)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.1)';
            }
        });
    </script>
</body>
</html>
