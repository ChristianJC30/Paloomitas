<?php
session_start();
session_destroy();
header("Location: ../index.html"); // Cambia la ruta si tienes otro archivo para login
exit;
