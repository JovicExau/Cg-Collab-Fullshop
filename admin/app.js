// Code Chart.js pour le graphique des ventes mensuelles
// Assure-toi que tu as défini la connexion à la base de données $conn

// Fonction pour récupérer les ventes mensuelles depuis la base de données
function getMonthlySalesData() {
  global $conn;
  $query = "SELECT MONTH(DATECOM) AS month, SUM(QCOM) AS totalSales FROM commande GROUP BY month";
  $result = mysqli_query($conn, $query);
  $data = array_fill(0, 12, 0); // Remplir le tableau avec des zéros pour les mois sans ventes
  while ($row = mysqli_fetch_assoc($result)) {
    $month = intval($row['month']);
    $data[$month - 1] = intval($row['totalSales']);
  }
  return $data;
}

// Récupérer les données de ventes mensuelles depuis la base de données
$monthlySalesData = getMonthlySalesData();

// Créer le graphique des ventes mensuelles
$monthlySales = array(
  'labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jui', 'Jui', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
  'datasets' => array(array(
    'label' => 'Ventes par Mois',
    'data' => $monthlySalesData,
    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
    'borderColor' => 'rgba(75, 192, 192, 1)',
    'borderWidth' => 1,
    'fill' => true,
  )),
);

$monthlySalesConfig = array(
  'type' => 'line',
  'data' => $monthlySales,
  'options' => array(
    'scales' => array(
      'y' => array('beginAtZero' => true),
    ),
  ),
);

// Convertir les données PHP en JSON pour le code JavaScript
$monthlySalesJSON = json_encode($monthlySalesConfig);

// Code Chart.js pour le graphique du trafic quotidien
// Assure-toi que tu as défini la connexion à la base de données $conn

// Fonction pour récupérer le trafic quotidien depuis la base de données
function getDailyTrafficData() {
  global $conn;
  $query = "SELECT DAYOFWEEK(DATECOM) AS day, SUM(QCOM) AS totalTraffic FROM commande GROUP BY day";
  $result = mysqli_query($conn, $query);
  $data = array_fill(0, 7, 0); // Remplir le tableau avec des zéros pour les jours sans trafic
  while ($row = mysqli_fetch_assoc($result)) {
    $day = intval($row['day']);
    $data[$day - 1] = intval($row['totalTraffic']);
  }
  return $data;
}

// Récupérer les données de trafic quotidien depuis la base de données
$dailyTrafficData = getDailyTrafficData();

// Créer le graphique du trafic quotidien
$dailyTraffic = array(
  'labels' => ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
  'datasets' => array(array(
    'label' => 'Trafic Quotidien',
    'data' => $dailyTrafficData,
    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
    'borderColor' => 'rgba(54, 162, 235, 1)',
    'borderWidth' => 1,
    'fill' => true,
  )),
);

$dailyTrafficConfig = array(
  'type' => 'bar',
  'data' => $dailyTraffic,
  'options' => array(
    'scales' => array(
      'y' => array('beginAtZero' => true),
    ),
  ),
);

// Convertir les données PHP en JSON pour le code JavaScript
$dailyTrafficJSON = json_encode($dailyTrafficConfig);

// Code Chart.js pour le graphique des produits les plus vendus
// Assure-toi que tu as défini la connexion à la base de données $conn

// Fonction pour récupérer les produits les plus vendus depuis la base de données
function getTopSellingProductsData() {
  global $conn;
  $query = "SELECT p.LIBELLE, SUM(d.QCOM) AS totalSales FROM detail d JOIN produit p ON d.NPRO = p.NPRO GROUP BY p.LIBELLE ORDER BY totalSales DESC LIMIT 5";
  $result = mysqli_query($conn, $query);
  $data = array();
  while ($row = mysqli_fetch_assoc($result)) {
    $data[] = array(
      'label' => $row['LIBELLE'],
      'data' => intval($row['totalSales']),
      'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
      'borderColor' => 'rgba(255, 99, 132, 1)',
      'borderWidth' => 1,
    );
  }
  return $data;
}

// Récupérer les données des produits les plus vendus depuis la base de données
$topSellingProductsData = getTopSellingProductsData();

// Créer le graphique des produits les plus vendus
$topSellingProducts = array(
  'labels' => array_column($topSellingProductsData, 'label'),
  'datasets' => array(array(
    'label' => 'Meilleures Ventes',
    'data' => array_column($topSellingProductsData, 'data'),
    'backgroundColor' => array_column($topSellingProductsData, 'backgroundColor'),
    'borderColor' => array_column($topSellingProductsData, 'borderColor'),
    'borderWidth' => array_column($topSellingProductsData, 'borderWidth'),
  )),
);

$topSellingProductsConfig = array(
  'type' => 'doughnut',
  'data' => $topSellingProducts,
);

// Convertir les données PHP en JSON pour le code JavaScript
$topSellingProductsJSON = json_encode($topSellingProductsConfig);
