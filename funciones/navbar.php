<div class="navbar">
    <div class="marca">🐾 SafePaws</div>
    <div>
        <a href="menu.php">Inicio</a>
        <a href="consulta_mascotas.php">Consultar Mascotas</a>
        <a href="registro_mascotas.php">Ingresar Mascota</a>
        <a href="registro_adoptante.php">Registrar Adoptante</a>
        <a href="reporte_adopciones.php">Reporte Adopciones</a>
        <a class="salir" href="logout.php">Salir (<?php echo htmlspecialchars($_SESSION['nombre_admin']); ?>)</a>
    </div>
</div>
