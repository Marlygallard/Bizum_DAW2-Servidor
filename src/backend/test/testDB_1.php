<?php

// 1. Configuración de la Conexión
// ---------------------------------

// ¡El Host NO es 'localhost'!
// Es el nombre del servicio de la base de datos en docker-compose.yml
$serverName = getenv('DB_HOST1');

// El usuario 'sa' (super admin)
$username = getenv('DB_USER');

// Leemos la contraseña desde la variable de entorno que inyectamos
// a través de docker-compose.yml
$password = getenv('DB_PASSWORD');

// Base de datos a la que nos conectamos (podemos usar 'master' para probar)
$databaseName = "master";

$TSC = "TrustServerCertificate=yes";

// 2. Intentar la Conexión
// ---------------------------------
try {
    // Usamos el driver PDO (PHP Data Objects) para sqlsrv
    $conn = new PDO("sqlsrv:Server=$serverName;Database=$databaseName;$TSC;", $username, $password);

    // Configurar PDO para que lance excepciones en caso de error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h1>✅ ¡Conexión Exitosa!</h1>";
    echo "<p>Conectado a SQL Server (<b>$serverName</b>) como usuario <b>$username</b>.</p>";

    // 3. Ejecutar una Consulta de Prueba
    // ---------------------------------

    $query = "SELECT @@VERSION AS sql_version";
    $stmt = $conn->query($query);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<h3>Resultado de la consulta (SELECT @@VERSION):</h3>";
    echo "<pre>" . htmlspecialchars($row['sql_version']) . "</pre>";
} catch (PDOException $e) {
    // 4. Manejo de Errores
    // ---------------------------------
    echo "<h1>❌ ¡Error de Conexión!</h1>";
    echo "<p>No se pudo conectar a la base de datos. Detalles:</p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

// 5. Probar que las extensiones están cargadas
// ---------------------------------
echo "<hr><h2>Extensiones de PHP Cargadas</h2>";
if (extension_loaded('sqlsrv')) {
    echo "<p>✅ Extensión 'sqlsrv' está cargada.</p>";
} else {
    echo "<p>❌ Extensión 'sqlsrv' NO está cargada.</p>";
}

if (extension_loaded('pdo_sqlsrv')) {
    echo "<p>✅ Extensión 'pdo_sqlsrv' está cargada.</p>";
} else {
    echo "<p>❌ Extensión 'pdo_sqlsrv' NO está cargada.</p>";
}
