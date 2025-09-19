<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard de l'Application de Vente</title>
  <!-- Inclure Chart.js depuis le CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      padding: 20px;
      background-color: #2196F3;
      color: white;
      margin: 0;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 20px;
    }

    .card {
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 400px;
    }

    canvas {
      max-width: 100%;
    }
  </style>
</head>
<body>
  <h1>Dashboard de l'Application de Vente</h1>

  <?php
    // Connexion à la base de données "full-shop" (à adapter selon vos paramètres)
    $connexion = mysqli_connect("localhost", "root", "", "full-shop");
    if (!$connexion) {
      die("Erreur de connexion à la base de données : " . mysqli_connect_error());
    }

    // Fonction pour récupérer les données des produits les plus vendus depuis la base de données
    function getTopSellingProductsData() {
      global $connexion;
      $query = "SELECT p.LIBELLE, SUM(d.QCOM) AS totalVentes FROM commande d JOIN produit p ON d.NPRO = p.NPRO GROUP BY p.LIBELLE ORDER BY totalVentes DESC";
      $result = mysqli_query($connexion, $query);
      $data = array();
      while ($row = mysqli_fetch_assoc($result)) {
        $data[] = array(
          'label' => $row['LIBELLE'],
          'data' => intval($row['totalVentes']),
        );
      }
      return $data;
    }

    // Récupérer les données des produits les plus vendus depuis la base de données
    $topSellingProductsData = getTopSellingProductsData();

    // Fonction pour générer des couleurs aléatoires au format rgba
    function genererCouleursAleatoires($count) {
      $couleurs = array();
      for ($i = 0; $i < $count; $i++) {
        $r = rand(0, 255);
        $g = rand(0, 255);
        $b = rand(0, 255);
        $couleurs[] = "rgba($r, $g, $b, 0.2)";
      }
      return $couleurs;
    }

    // Générer des couleurs aléatoires pour chaque partie du donut
    $couleursAleatoires = genererCouleursAleatoires(count($topSellingProductsData));

    // Attribuer les couleurs aux datasets
    foreach ($topSellingProductsData as $key => $dataset) {
      $topSellingProductsData[$key]['backgroundColor'] = $couleursAleatoires[$key];
    }

    // Convertir les données PHP en JSON pour le code JavaScript
    $topSellingProductsJSON = json_encode(array(
      'labels' => array_column($topSellingProductsData, 'label'),
      'datasets' => array(array(
        'data' => array_column($topSellingProductsData, 'data'),
        'backgroundColor' => array_column($topSellingProductsData, 'backgroundColor'),
      )),
    ));

    function getMonthlySalesData() {
      global $connexion;
      $query = "SELECT MONTH(DATECOM) AS mois, SUM(QCOM) AS totalVentes FROM commande GROUP BY mois";
      $result = mysqli_query($connexion, $query);
      $data = array_fill(0, 12, 0);
      while ($row = mysqli_fetch_assoc($result)) {
        $mois = intval($row['mois']);
        $data[$mois - 1] = intval($row['totalVentes']);
      }
      return $data;
    }

    // Récupérer les données des ventes mensuelles depuis la base de données
    $monthlySalesData = getMonthlySalesData();

    // Code pour le graphique des ventes mensuelles
    $monthlySalesJSON = json_encode(array(
      'labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jui', 'Jui', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
      'datasets' => array(array(
        'label' => 'Ventes par Mois',
        'data' => $monthlySalesData,
        'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
        'borderColor' => 'rgba(75, 192, 192, 1)',
        'borderWidth' => 1,
        'fill' => true,
      )),
    ));

    // Fonction pour récupérer les données du trafic quotidien depuis la base de données
    function getDailyTrafficData() {
      global $connexion;
      $query = "SELECT DAYOFWEEK(DATECOM) AS jour, SUM(QCOM) AS totalTrafic FROM commande GROUP BY jour";
      $result = mysqli_query($connexion, $query);
      $data = array_fill(0, 7, 0);
      while ($row = mysqli_fetch_assoc($result)) {
        $jour = intval($row['jour']);
        $data[$jour - 1] = intval($row['totalTrafic']);
      }
      return $data;
    }

    // Récupérer les données du trafic quotidien depuis la base de données
    $dailyTrafficData = getDailyTrafficData();

    // Code pour le graphique du trafic quotidien
    $dailyTrafficJSON = json_encode(array(
      'labels' => ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
      'datasets' => array(array(
        'label' => 'Trafic Quotidien',
        'data' => $dailyTrafficData,
        'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
        'borderColor' => 'rgba(54, 162, 235, 1)',
        'borderWidth' => 1,
        'fill' => true,
      )),
    ));

    // ...
  ?>

  <!-- Graphique des produits les plus vendus -->
  <div class="container">
    <div class="card">
      <h2>Produits les plus vendus</h2>
      <canvas id="graphiqueProduitsPlusVendus"></canvas>
    </div>

    <!-- Graphique des ventes mensuelles -->
    <div class="card">
      <h2>Ventes Mensuelles</h2>
      <canvas id="graphiqueVentesMensuelles"></canvas>
    </div>

    <!-- Graphique du trafic quotidien -->
    <div class="card">
      <h2>Trafic Quotidien</h2>
      <canvas id="graphiqueTraficQuotidien"></canvas>
    </div>


    <div class="card">
      <h2>Nombre de client</h2>
      <?php  
      // Requête SQL pour compter le nombre total de clients
      $query = "SELECT COUNT(*) AS totalClients FROM client";
      $result = mysqli_query($connexion, $query);

      if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $totalClients = $row['totalClients'];
      } else {
        $totalClients = 0;
}?><?php echo $totalClients; ?>
    </div>
    
  </div>

  <!-- Scripts pour les graphiques -->
  <script>
    // Graphique des produits les plus vendus
    var donneesProduitsPlusVendus = <?php echo $topSellingProductsJSON; ?>;
    var graphiqueProduitsPlusVendus = new Chart(document.getElementById('graphiqueProduitsPlusVendus'), {
      type: 'doughnut',
      data: donneesProduitsPlusVendus,
    });

    // Graphique des ventes mensuelles
    var donneesVentesMensuelles = <?php echo $monthlySalesJSON; ?>;
    var graphiqueVentesMensuelles = new Chart(document.getElementById('graphiqueVentesMensuelles'), {
      type: 'line',
      data: donneesVentesMensuelles,
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      },
    });

    // Graphique du trafic quotidien
    var donneesTraficQuotidien = <?php echo $dailyTrafficJSON; ?>;
    var graphiqueTraficQuotidien = new Chart(document.getElementById('graphiqueTraficQuotidien'), {
      type: 'bar',
      data: donneesTraficQuotidien,
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      },
    });

    var donneesProduitsPlusVendus = <?php echo $topSellingProductsJSON; ?>;
    var graphiqueProduitsPlusVendus = new Chart(document.getElementById('graphiqueProduitsPlusVendus'), {
      type: 'doughnut',
      data: donneesProduitsPlusVendus,
    });

  </script>

</body>
</html>
