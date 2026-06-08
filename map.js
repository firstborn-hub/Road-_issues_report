const map = L.map('map').setView([-6.7924,39.2083], 12);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19
}
).addTo(map);


// Sample Issue 1

L.marker([-6.7924,39.2083])
.addTo(map)
.bindPopup(`
<b>Pothole</b><br>
Location: Ubungo<br>
Status: Pending
`);


// Sample Issue 2

L.marker([-6.7750,39.2300])
.addTo(map)
.bindPopup(`
<b>Streetlight</b><br>
Location: Mwenge<br>
Status: In Progress
`);


// Sample Issue 3

L.marker([-6.8150,39.2800])
.addTo(map)
.bindPopup(`
<b>Drainage</b><br>
Location: Kariakoo<br>
Status: Resolved
`);