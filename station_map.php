
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT id, station_name, location, city,
               connector_type, charging_speed,
               availability, latitude, longitude
        FROM charging_stations
        WHERE latitude IS NOT NULL
        AND longitude IS NOT NULL";

$result = $conn->query($sql);

$stations = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EV Charging Station Map Finder</title>

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f7f6;
}

header {
    background: #087f5b;
    color: white;
    padding: 18px;
    text-align: center;
}

.container {
    max-width: 1100px;
    margin: 25px auto;
    padding: 15px;
}

#map {
    height: 500px;
    width: 100%;
    border-radius: 10px;
    border: 2px solid #ddd;
}

.actions {
    margin-bottom: 15px;
}

button {
    background: #087f5b;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #056344;
}

.info {
    background: white;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
}

input, select {
    padding: 11px;
    margin: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

input {
    width: 90%;
    max-width: 500px;
}

a {
    color: #087f5b;
}
</style>
</head>

<body>

<header>
    <h2>EV Charging Station Map Finder</h2>
    <p>Find charging stations near you</p>
</header>

<div class="container">

    <div class="info">
        <h3>Find Charging Stations</h3>
        <p>Green marker: Available</p>
        <p>Red marker: Unavailable</p>
    </div>

    <div class="actions">
        <button onclick="findMyLocation()">
            Find My Location
        </button>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <div class="info">

        <h3>Search Charging Stations</h3>

        <input
            type="text"
            id="stationSearch"
            placeholder="Search station name, city or location..."
        >

        <br>

        <select id="statusFilter">
            <option value="all">All Stations</option>
            <option value="Available">Available Only</option>
            <option value="Unavailable">Unavailable Only</option>
        </select>

        <select id="connectorFilter">
            <option value="all">All Connector Types</option>
            <option value="Type 1">Type 1</option>
            <option value="Type 2">Type 2</option>
            <option value="CCS">CCS</option>
            <option value="CHAdeMO">CHAdeMO</option>
            <option value="GB/T">GB/T</option>
        </select>

        <p id="resultCount"></p>

    </div>

    <div id="map"></div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

const stations = <?php
echo json_encode(
    $stations,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
);
?>;

// Initialize map
const map = L.map('map').setView([13.0827, 80.2707], 11);

// Load OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Escape popup text
function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

// Store markers
const stationMarkers = [];

// Create station markers once
stations.forEach(function(station) {

    const latitude = Number(station.latitude);
    const longitude = Number(station.longitude);

    if (!Number.isFinite(latitude) ||
        !Number.isFinite(longitude) ||
        latitude < -90 || latitude > 90 ||
        longitude < -180 || longitude > 180) {
        return;
    }

    const available = station.availability === 'Available';
    const markerColor = available ? 'green' : 'red';

    const marker = L.circleMarker(
        [latitude, longitude],
        {
            radius: 9,
            color: markerColor,
            fillColor: markerColor,
            fillOpacity: 0.8
        }
    );

    const popupContent = `
        <b>${escapeHTML(station.station_name)}</b><br>
        Location: ${escapeHTML(station.location)}<br>
        City: ${escapeHTML(station.city)}<br>
        Connector: ${escapeHTML(station.connector_type)}<br>
        Charging Speed: ${escapeHTML(station.charging_speed)}<br>
        Status: ${escapeHTML(station.availability)}<br><br>

        <a href="book_station.php?station_id=${encodeURIComponent(station.id)}">
            Book This Station
        </a>
    `;

    marker.bindPopup(popupContent);

    stationMarkers.push({
        station: station,
        marker: marker
    });

});

// Search and filter stations
function displayStations() {

    const search = document.getElementById('stationSearch')
        .value.toLowerCase().trim();

    const status = document.getElementById('statusFilter').value;

    const connector = document.getElementById('connectorFilter').value;

    let count = 0;

    stationMarkers.forEach(function(item) {

        const station = item.station;

        const searchableText = [
            station.station_name,
            station.location,
            station.city,
            station.connector_type
        ].join(' ').toLowerCase();

        const matchesSearch = searchableText.includes(search);

        const matchesStatus =
            status === 'all' || station.availability === status;

        const matchesConnector =
            connector === 'all' ||
            String(station.connector_type).toLowerCase() ===
            connector.toLowerCase();

        if (matchesSearch && matchesStatus && matchesConnector) {

            if (!map.hasLayer(item.marker)) {
                item.marker.addTo(map);
            }

            count++;

        } else {

            if (map.hasLayer(item.marker)) {
                map.removeLayer(item.marker);
            }

        }

    });

    document.getElementById('resultCount').textContent =
        count + ' charging station(s) found.';
}

// Search input
document.getElementById('stationSearch')
    .addEventListener('input', displayStations);

// Availability filter
document.getElementById('statusFilter')
    .addEventListener('change', displayStations);

// Connector filter
document.getElementById('connectorFilter')
    .addEventListener('change', displayStations);

// Initial display
displayStations();

// Find user's current location
function findMyLocation() {

    if (!navigator.geolocation) {
        alert('Location access is not supported by your browser.');
        return;
    }

    navigator.geolocation.getCurrentPosition(

        function(position) {

            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            map.setView([lat, lng], 15);

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup('Your Current Location')
                .openPopup();

        },

        function() {
            alert('Unable to get your location. Please allow location access.');
        }

    );
}

</script>

</body>
</html>
