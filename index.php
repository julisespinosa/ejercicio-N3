<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Restaurante</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Restaurante</h1>
    
    <form method="post">
      <label>Desayunos vendidos:</label>
      <input type="number" name="desayunos" id="desayunos" min="0" required value="<?php echo isset($_POST['desayunos']) ? $_POST['desayunos'] : ''; ?>">

      <label>Almuerzos vendidos:</label>
      <input type="number" name="almuerzos" id="almuerzos" min="0" required value="<?php echo isset($_POST['almuerzos']) ? $_POST['almuerzos'] : ''; ?>">

      <button type="submit">Calcular</button>
     
      <button type="button" onclick="limpiarCampos()">Limpiar</button>
    </form>

    <?php
   
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $precioDesayuno = 4500;
        $precioAlmuerzo = 6800;
        $costoDesayuno = 1850;
        $costoAlmuerzo = 3800;

        
        $desayunos = max(0, intval($_POST["desayunos"] ?? 0));
        $almuerzos = max(0, intval($_POST["almuerzos"] ?? 0));

        
        $ventaTotal = ($desayunos * $precioDesayuno) + ($almuerzos * $precioAlmuerzo);
        $costoTotal = ($desayunos * $costoDesayuno) + ($almuerzos * $costoAlmuerzo);
        $ganancia = $ventaTotal - $costoTotal;

       
        echo "<div class='resultados'>";
        echo "<h2>Resultados del Día</h2>";
        echo "<p><strong>Venta Total:</strong> " . number_format($ventaTotal, 0, ',', '.') . "</p>";
        echo "<p><strong>Ganancia:</strong> " . number_format($ganancia, 0, ',', '.') . "</p>";

        
        if ($ganancia > 300000) {
            echo "<span class='reinvertir'>Reinvertir Ganancia</span>";
        }
        echo "</div>";
    }
    ?>
  </div>

  
  <script>
    function limpiarCampos() {
     
      document.getElementById('desayunos').value = '';
      document.getElementById('almuerzos').value = '';
      
      
      let resultadosDiv = document.querySelector('.resultados');
      if (resultadosDiv) {
        resultadosDiv.innerHTML = '';  
      }
    }
  </script>
</body>
</html>

