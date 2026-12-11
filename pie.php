<?php
// ============================================================
//  pie.php  -  NUEVO
//  Pie común: muestra el estado de la sesión y carga el keep-alive (E3).
// ============================================================
?>
<footer>
    <p>&copy; 2026 TecnoShop - Programación Web II</p>
    <p class="estado-sesion">
        Última actividad: <?= date("H:i:s", $_SESSION["ultima_actividad"]) ?> ·
        La sesión expira tras <?= TIEMPO_INACTIVIDAD / 60 ?> minutos sin actividad
    </p>
</footer>
<script src="js/sesion.js"></script>
