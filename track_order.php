<?php
include "config.php";

$order_id = $_GET['id'] ?? 0;

$order = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM orders WHERE id='$order_id'"));

$status = $order['status'] ?? "Order Placed";

$lat = $order['latitude'] ?? 10.7905;
$lng = $order['longitude'] ?? 78.7047;

$steps = ["Order Placed","Packed","Shipped","Out for Delivery","Delivered"];

$index = array_search($status, $steps);
if($index === false) $index = 0;

$positions = [0,25,50,75,95];
$truck_pos = $positions[$index];

/* ETA */
$eta = [
"Order Placed"=>"📦 Preparing your order",
"Packed"=>"📦 Packed",
"Shipped"=>"🚚 On the way",
"Out for Delivery"=>"🚚 Arriving Today!",
"Delivered"=>"📦 Delivered"
];

$eta_message = $eta[$status] ?? "Processing...";
?>

<!DOCTYPE html>
<html>
<head>
<title>Track Order</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
body{font-family:Arial;background:#f5f5f5;padding:30px;}
.container{background:#fff;padding:25px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.2);}

.tracking{position:relative;display:flex;justify-content:space-between;margin-top:30px;}
.step{flex:1;text-align:center;padding:10px;border-bottom:4px solid #ddd;}
.step.active{border-color:#4caf50;color:#4caf50;font-weight:bold;}

.truck{position:absolute;bottom:-18px;font-size:22px;transform:scaleX(-1);left:0;transition:left 1.5s;}

#map{height:400px;margin-top:30px;border-radius:10px;}
</style>
</head>

<body>

<div class="container">

<h2>📦 Track Order</h2>

<p><b>Status:</b> <?php echo $status; ?></p>
<p><?php echo $eta_message; ?></p>

<!-- TRACK BAR -->
<div class="tracking">
<?php
foreach($steps as $i=>$step){
$active = ($i <= $index) ? "active" : "";
echo "<div class='step $active'>$step</div>";
}
?>
<div class="truck" data-pos="<?php echo $truck_pos; ?>">🚚</div>
</div>

<!-- MAP -->
<div id="map"></div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

/* MOVE TRUCK ON BAR */
window.onload = function(){
let truck = document.querySelector(".truck");
truck.style.left = truck.getAttribute("data-pos") + "%";
}

/* ================= MAP ================= */

var customer = [<?php echo $lat; ?>, <?php echo $lng; ?>];

/* FIXED HUBS */
var mumbai = [19.0760,72.8777];
var chennai = [13.0827,80.2707];

/* ROUTE LOGIC */
var status = "<?php echo $status; ?>";
var route = [];

if(status === "Order Placed"){
    route = [mumbai];
}
else if(status === "Packed"){
    route = [mumbai, chennai];
}
else if(status === "Shipped"){
    route = [mumbai, chennai, [
        (chennai[0] + customer[0]) / 2,
        (chennai[1] + customer[1]) / 2
    ]];
}
else{
    route = [mumbai, chennai, customer];
}

/* CREATE MAP */
var map = L.map('map');
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
maxZoom:19
}).addTo(map);

/* DRAW ROUTE */
var polyline = L.polyline(route,{
color:"blue",
weight:6
}).addTo(map);

map.fitBounds(polyline.getBounds());

/* 🚚 TRUCK ICON */
var truckIcon = L.icon({
iconUrl: "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(`...svg...`),
iconSize: [44,44],
iconAnchor: [22,22]
});

/* ✅ ADD HERE */
if(route.length < 2){
    var truck = L.marker(route[0], {icon: truckIcon}).addTo(map);
}
else{
    var truck = L.marker(route[0], {icon: truckIcon}).addTo(map);

    /* ANIMATION ONLY IF NEEDED */
    var i = 0;

    function moveTruck(){
        if(i >= route.length-1) return;

        var start = route[i];
        var end = route[i+1];
        var progress = 0;

        var interval = setInterval(function(){
            progress += 0.02;

            var lat = start[0] + (end[0]-start[0])*progress;
            var lng = start[1] + (end[1]-start[1])*progress;

            truck.setLatLng([lat,lng]);

            if(progress >= 1){
                clearInterval(interval);
                i++;
                moveTruck();
            }

        },30);
    }

    moveTruck();
}

/* ICON FIX (NO GIRL IMAGE) */
var truckIcon = L.icon({
  iconUrl: "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(`
    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">
      <rect x="8" y="24" width="30" height="18" rx="2" fill="#1e88e5"/>
      <rect x="38" y="28" width="12" height="14" rx="2" fill="#42a5f5"/>
      <rect x="13" y="28" width="16" height="8" rx="1" fill="#ffffff" opacity="0.9"/>
      <circle cx="20" cy="46" r="5" fill="#263238"/>
      <circle cx="44" cy="46" r="5" fill="#263238"/>
      <circle cx="20" cy="46" r="2" fill="#b0bec5"/>
      <circle cx="44" cy="46" r="2" fill="#b0bec5"/>
    </svg>
  `),
  iconSize: [44, 44],
  iconAnchor: [22, 22]
});

/* MARKERS */
L.marker(mumbai).addTo(map).bindPopup("📦 Hub");
L.marker(chennai).addTo(map).bindPopup("🚚 Dispatch");
L.marker(customer).addTo(map).bindPopup("📍 Customer");

/* TRUCK */
var truck = L.marker(route[0],{icon:truckIcon}).addTo(map);

/* SMOOTH ANIMATION */
var i = 0;

function moveTruck(){

if(i >= route.length-1) return;

var start = route[i];
var end = route[i+1];

var progress = 0;

var interval = setInterval(function(){

progress += 0.02;

var lat = start[0] + (end[0]-start[0])*progress;
var lng = start[1] + (end[1]-start[1])*progress;

truck.setLatLng([lat,lng]);

if(progress >= 1){
clearInterval(interval);
i++;
moveTruck();
}

},30);

}

moveTruck();

</script>

</body>
</html>