<?php
session_start();
if (!isset($_SESSION['user_id'])) {
header('Location: index.php?error=' . urlencode('Please login first'));
exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="css/styles.css">
<title>Dashboard</title>
</head>
<body>
<header>
  <h1>🌿 Aqua Spray Dashboard</h1>
  <a href="logout.php" class="logout" aria-label="Log out">Log out</a>

</header>

<main>

  <!-- LIVE SENSOR CARDS -->
  <section class="cards" aria-label="Live sensor readings">

    <div class="card">
      <h3>Soil Moisture Sensor 1</h3>
      <p id="soil-1">--%</p>
    </div>

    <div class="card">
      <h3>Soil Moisture Sensor 2</h3>
      <p id="soil-2">--%</p>
    </div>

    <div class="card">
      <h3>Soil Moisture Sensor 3</h3>
      <p id="soil-3">--%</p>
    </div>

    <div class="card">
      <h3>Soil Moisture Sensor 4</h3>
      <p id="soil-4">--%</p>
    </div>

  </section>

  <!-- WATER USAGE GRAPH -->
  <section class="chart-section">
    <h2>💧 Water Usage Overview</h2>
    <canvas id="waterChart"></canvas>
    <div class="water-usage-display">
      <p><strong>Current Irrigation Session:</strong> <span id="current-water">-- L</span></p>
      <p><strong>Total Water Used Today:</strong> <span id="total-water">-- L</span></p>
    </div>
  </section>

</main>

<script src="testscript.js"></script>
</body>
</html>