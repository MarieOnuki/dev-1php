<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Japanese Regions</title>
    <style>
    table {
      border-collapse: collapse;
      margin-bottom: 30px;
    }
    th, td {
      border: 1px solid black;
      padding: 8px 12px;
      text-align: left;
    }
    h2 {
      font-size: 2em;
      font-weight: bold;
      margin-bottom: 5px;
    }
  </style>
</head>
    <body>
        <div class="container">
            <h2>Chugoku Resion</h2>
            <?php
            $regions = [
                "Hokkaido" => [
                  "Hokkaido" => "Sapporo"
                ],
                "Chubu" => [
                  "Ishikawa" => "Kanazawa",
                  "Shizuoka" => "Fuji",
                  "Toyama" => "Toyama",
                  "Aichi" => "Nagoya"
                ],
                "Chugoku" => [
                  "Hiroshima" => "Hiroshima",
                  "Yamaguchi" => "Yamaguchi",
                  "Okayama" => "Okayama",
                  "Shimane" => "Matsue",
                  "Tottori" => "Tottori"
                ]
              ];
            echo"<table class=table-bordered>";
            echo "<thead class=table border-dark><tr><th>regions</th><th>City</th></tr></thead><tbody>";

            $prefectures= ["Hiroshima" => "Hirosshima" , "Yamaguchi" => "Yamaguchi" , "Okayama" => "Okayama", "Shimane" => "Matsue" , "Tottori" => "Tottori"];

            foreach ($regions as $resion_name => $$prefecture_city) {
                echo "<h2>$region_name</h2>";
                echo "<table>";
                echo "<tr><th>Prefecture</th><th>City</th></tr>";
                foreach ($prefecture_city_list as $prefecture => $city) {
                echo "<tr><td>$prefecture</td><td>$city</td></tr>";
                }
                echo "</table>";
            }
            ?>
        </div>
    </body>
</html>