<!DOCTYPE html>
<html>
<head>
<title>AI Healthcare Map</title>

<link rel="stylesheet"
 href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
body{
    font-family: Arial;
    background:#f4f6f8;
    text-align:center;
}

#map{
    height:500px;
    width:95%;
    margin:auto;
    margin-top:20px;
    border:2px solid #333;
}

button{
    padding:12px 25px;
    font-size:16px;
    cursor:pointer;
}
</style>
</head>

<body>

<h2>🤖 AI Based Nearby Hospital Finder</h2>

<button onclick="getLocation()">Use My Current Location</button>

<div id="map"></div>

<script>
let map;

function getLocation(){

    if(!navigator.geolocation){
        alert("Geolocation not supported");
        return;
    }

    navigator.geolocation.getCurrentPosition(showMap);
}

function showMap(position){

    let lat = position.coords.latitude;
    let lng = position.coords.longitude;

    map = L.map('map').setView([lat,lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
        attribution:'© OpenStreetMap'
    }).addTo(map);

    /* 🔵 Patient Marker */
    L.marker([lat,lng],{
        icon: L.icon({
            iconUrl:'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
            iconSize:[32,32]
        })
    }).addTo(map).bindPopup("Patient Location").openPopup();

    /* 🤖 AI Hospital Data (Demo) */
    let hospitals = [
        {name:"City Hospital", lat:lat+0.01, lng:lng+0.01},
        {name:"Care Clinic", lat:lat-0.008, lng:lng+0.006},
        {name:"AIIMS Nearby", lat:lat+0.006, lng:lng-0.01}
    ];

    hospitals.forEach(h => {
        L.marker([h.lat,h.lng],{
            icon: L.icon({
                iconUrl:'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                iconSize:[32,32]
            })
        }).addTo(map)
        .bindPopup("🏥 "+h.name);
    });
}
</script>

</body>
</html>
