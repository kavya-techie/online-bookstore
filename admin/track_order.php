<?php
include "config.php";

/* ---------- SAFE INPUT ---------- */
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* Defaults */
$status = "Order Placed";
$lat = 10.7905;
$lng = 78.7047;

if ($order_id > 0) {
    $stmt = $conn->prepare("SELECT status, latitude, longitude FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['status'])) $status = $row['status'];
        if (is_numeric($row['latitude']))  $lat = (float)$row['latitude'];
        if (is_numeric($row['longitude'])) $lng = (float)$row['longitude'];
    }
    $stmt->close();
}

/* ---------- TRACK STEPS ---------- */
$steps = ["Order Placed","Packed","Shipped","Out for Delivery","Delivered"];
$index = array_search($status, $steps);
if ($index === false) $index = 0;

$positions = [0, 25, 50, 75, 95];
$truck_pos = $positions[$index] ?? 0;

$eta = [
    "Order Placed"       => "📦 Preparing your order",
    "Packed"             => "📦 Packed",
    "Shipped"            => "🚚 On the way",
    "Out for Delivery"   => "🚚 Arriving Today!",
    "Delivered"          => "📦 Delivered"
];
$eta_message = $eta[$status] ?? "Processing...";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Track Order</title>

<!-- MapLibre (WebGL map) -->
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css">
<script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>

<!-- Three.js for 3D truck model -->
<script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
<script src="https://unpkg.com/three@0.160.0/examples/js/loaders/GLTFLoader.js"></script>

<style>
  body{font-family:Arial;background:#f5f5f5;padding:30px;}
  .container{background:#fff;padding:25px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.2);}

  .tracking{position:relative;display:flex;justify-content:space-between;margin-top:20px;gap:6px;}
  .step{flex:1;text-align:center;padding:10px;border-bottom:4px solid #ddd;font-size:14px}
  .step.active{border-color:#4caf50;color:#4caf50;font-weight:bold;}
  .truckbar{position:absolute;bottom:-18px;font-size:22px;transform:scaleX(-1);left:0;transition:left 1.2s;}

  #map{height:430px;margin-top:25px;border-radius:10px;overflow:hidden;}
  .meta{color:#444;margin:6px 0 0 0}
</style>
</head>

<body>
<div class="container">
  <h2>📦 Track Order</h2>

  <p class="meta"><b>Status:</b> <?php echo htmlspecialchars($status); ?></p>
  <p class="meta"><?php echo htmlspecialchars($eta_message); ?></p>

  <!-- TRACK BAR -->
  <div class="tracking">
    <?php foreach($steps as $i=>$step): ?>
      <div class="step <?php echo ($i <= $index) ? "active" : ""; ?>">
        <?php echo htmlspecialchars($step); ?>
      </div>
    <?php endforeach; ?>
    <div class="truckbar" data-pos="<?php echo (int)$truck_pos; ?>">🚚</div>
  </div>

  <!-- 3D MAP -->
  <div id="map"></div>
</div>

<script>
/* Move truck emoji on the status bar */
window.addEventListener("load", () => {
  const barTruck = document.querySelector(".truckbar");
  barTruck.style.left = barTruck.getAttribute("data-pos") + "%";
});

/* ================== MAPLIBRE + 3D TRUCK (GLB) ==================
   MapLibre coordinates are [lng, lat]
*/
const statusIndex = <?php echo (int)$index; ?>;

// Customer from DB (flip to [lng, lat])
const customer = [<?php echo $lng; ?>, <?php echo $lat; ?>];

// Example hubs
const mumbai  = [72.8777, 19.0760];
const chennai = [80.2707, 13.0827];

// Full route (line always shown)
const fullRoute = [mumbai, chennai, customer];

/* Decide where the 3D truck should be / move */
let moveStart = mumbai;
let moveEnd   = mumbai;
let shouldMove = false;

// 0-1 (Order Placed/Packed): keep truck at Mumbai
if (statusIndex === 2) { // Shipped
  moveStart = mumbai; moveEnd = chennai; shouldMove = true;
}
if (statusIndex === 3) { // Out for Delivery
  moveStart = chennai; moveEnd = customer; shouldMove = true;
}
if (statusIndex >= 4) { // Delivered
  moveStart = customer; moveEnd = customer; shouldMove = false;
}

let currentLng = moveStart[0];
let currentLat = moveStart[1];
let currentBear = 0;

/* Helpers */
const d2r = d => d * Math.PI / 180;
function lerp(a,b,t){ return a + (b-a)*t; }
function bearingRad(a, b){
  // a,b are [lng,lat]
  const lon1 = d2r(a[0]), lat1 = d2r(a[1]);
  const lon2 = d2r(b[0]), lat2 = d2r(b[1]);
  const y = Math.sin(lon2-lon1) * Math.cos(lat2);
  const x = Math.cos(lat1)*Math.sin(lat2) - Math.sin(lat1)*Math.cos(lat2)*Math.cos(lon2-lon1);
  return Math.atan2(y, x);
}
currentBear = bearingRad(moveStart, moveEnd);

/* Create WebGL map */
const map = new maplibregl.Map({
  container: 'map',
  style: 'https://demotiles.maplibre.org/style.json', // free demo style (no token)
  center: chennai,
  zoom: 4.4,
  pitch: 60,
  bearing: -10,
  antialias: true
});
map.addControl(new maplibregl.NavigationControl(), 'top-left');

map.on('load', () => {
  // Fit map to full route
  const bounds = new maplibregl.LngLatBounds();
  fullRoute.forEach(p => bounds.extend(p));
  map.fitBounds(bounds, { padding: 60, duration: 600 });

  // Draw route line
  map.addSource('route', {
    type: 'geojson',
    data: {
      type: 'Feature',
      geometry: { type: 'LineString', coordinates: fullRoute }
    }
  });

  map.addLayer({
    id: 'route-line',
    type: 'line',
    source: 'route',
    paint: {
      'line-color': '#0d47a1',
      'line-width': 5
    }
  });

  // Simple markers (no images)
  new maplibregl.Marker({ color: '#6a1b9a' }).setLngLat(mumbai).setPopup(new maplibregl.Popup().setText("📦 Hub (Mumbai)")).addTo(map);
  new maplibregl.Marker({ color: '#1565c0' }).setLngLat(chennai).setPopup(new maplibregl.Popup().setText("🚚 Dispatch (Chennai)")).addTo(map);
  new maplibregl.Marker({ color: '#2e7d32' }).setLngLat(customer).setPopup(new maplibregl.Popup().setText("📍 Customer")).addTo(map);

  /* ---------- 3D TRUCK LAYER ---------- */
  const truckLayer = {
    id: 'truck-3d',
    type: 'custom',
    renderingMode: '3d',

    onAdd: function(map, gl){
      this.map = map;
      this.camera = new THREE.Camera();
      this.scene = new THREE.Scene();

      // Lights
      this.scene.add(new THREE.AmbientLight(0xffffff, 0.9));
      const dir = new THREE.DirectionalLight(0xffffff, 0.8);
      dir.position.set(200, 300, 400);
      this.scene.add(dir);

      // Renderer (shares MapLibre GL context)
      this.renderer = new THREE.WebGLRenderer({
        canvas: map.getCanvas(),
        context: gl
      });
      this.renderer.autoClear = false;

      this.model = null;

      // 3D Truck model from a website (CDN)
      // If this URL is blocked, download the .glb and host locally, then change modelUrl.
      const modelUrl =
        "https://cdn.jsdelivr.net/gh/KhronosGroup/glTF-Sample-Models@master/2.0/CesiumMilkTruck/glTF-Binary/CesiumMilkTruck.glb";

      const loader = new THREE.GLTFLoader();
      loader.load(
        modelUrl,
        (gltf) => {
          this.model = gltf.scene;

          // Orientation tweak for this model
          this.model.rotation.x = Math.PI / 2;

          this.scene.add(this.model);
        },
        undefined,
        (err) => {
          console.error("Truck GLB failed to load:", err);
          // Fallback cube (still proves 3D movement works)
          const geo = new THREE.BoxGeometry(1, 2, 1);
          const mat = new THREE.MeshStandardMaterial({ color: 0xff6f00 });
          this.model = new THREE.Mesh(geo, mat);
          this.scene.add(this.model);
        }
      );
    },

    render: function(gl, matrix){
      const m = new THREE.Matrix4().fromArray(matrix);
      this.camera.projectionMatrix = m;

      // Avoid GL state conflicts
      this.renderer.resetState();

      if (this.model) {
        const mc = maplibregl.MercatorCoordinate.fromLngLat(
          { lng: currentLng, lat: currentLat },
          0
        );

        // Convert meters to mercator units (for scale)
        const scale = mc.meterInMercatorCoordinateUnits();

        // Position in mercator coordinates
        this.model.position.set(mc.x, mc.y, mc.z);

        // Size: change multiplier to make truck bigger/smaller
        const s = scale * 35;
        this.model.scale.set(s, s, s);

        // Rotate toward direction of travel
        this.model.rotation.y = -currentBear;
      }

      this.renderer.render(this.scene, this.camera);
      this.map.triggerRepaint();
    }
  };

  map.addLayer(truckLayer);

  /* ---------- Animate truck movement ---------- */
  if (!shouldMove) return;

  let t = 0;
  let last = performance.now();

  function animate(now){
    const dt = Math.min(50, now - last);
    last = now;

    // speed: increase to move faster
    t += dt * 0.00025;  // ~4 seconds per leg (adjust)

    if (t >= 1) t = 1;

    currentLng = lerp(moveStart[0], moveEnd[0], t);
    currentLat = lerp(moveStart[1], moveEnd[1], t);
    currentBear = bearingRad(moveStart, moveEnd);

    if (t < 1) requestAnimationFrame(animate);
  }
  requestAnimationFrame(animate);
});
</script>

</body>
</html>