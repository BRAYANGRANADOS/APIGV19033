<?php
require __DIR__ . '/vendor/autoload.php';

if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

$isLocal = isset($_ENV['DB_HOST']) || getenv('DB_HOST') === null;

if ($isLocal) {
    $host = $_ENV['DB_HOST'];
    $dbname = $_ENV['DB_NAME'];
    $user = $_ENV['DB_USER'];
    $pass = $_ENV['DB_PASS'];
    $basePath = $_ENV['BASE_PATH'];
} else {
    $host = getenv('DB_HOST');
    $dbname = getenv('DB_NAME');
    $user = getenv('DB_USER');
    $pass = getenv('DB_PASS');
    $basePath = '';
}

$app = Slim\Factory\AppFactory::create();
if ($basePath) {
    $app->setBasePath($basePath);
}
$app->addBodyParsingMiddleware();

function getDB($host, $dbname, $user, $pass) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

$app->post('/MarcasVehiculos', function ($request, $response, $args) use ($host, $dbname, $user, $pass) {
    $data = $request->getParsedBody();
    $pdo = getDB($host, $dbname, $user, $pass);
    
    $sql = "INSERT INTO MarcasVehiculos (IdMarca, DescripMarca, PaisMarca, SitioWebOficial) VALUES (:IdMarca, :DescripMarca, :PaisMarca, :SitioWebOficial)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':IdMarca', $data['IdMarca']);
    $stmt->bindParam(':DescripMarca', $data['DescripMarca']);
    $stmt->bindParam(':PaisMarca', $data['PaisMarca']);
    $sitioWeb = $data['SitioWebOficial'] ?? null;
    $stmt->bindParam(':SitioWebOficial', $sitioWeb);
    
    try {
        if ($stmt->execute()) {
            $response->getBody()->write(json_encode(['mensaje' => 'Marca agregada correctamente', 'IdMarca' => $data['IdMarca']]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $response->getBody()->write(json_encode(['error' => 'El IdMarca "' . $data['IdMarca'] . '" ya existe. Por favor usa un Id único.']));
        } else {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()]));
        }
        return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
    }
});

$app->get('/MarcasVehiculos/{IdMarca}', function ($request, $response, $args) use ($host, $dbname, $user, $pass) {
    $pdo = getDB($host, $dbname, $user, $pass);
    $sql = "SELECT * FROM MarcasVehiculos WHERE IdMarca = :IdMarca";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':IdMarca', $args['IdMarca']);
    $stmt->execute();
    $marca = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($marca) {
        $response->getBody()->write(json_encode($marca));
    } else {
        $response->getBody()->write(json_encode(['mensaje' => 'Marca no encontrada']));
        return $response->withStatus(404);
    }
    
    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/Vehiculos', function ($request, $response, $args) use ($host, $dbname, $user, $pass) {
    $data = $request->getParsedBody();
    $pdo = getDB($host, $dbname, $user, $pass);
    
    $sql = "INSERT INTO Vehiculos (Placa, ModeloVehiculo, Color, AnioFabricacion, Kilometraje, PrecioOriginal, IdMarca) VALUES (:Placa, :ModeloVehiculo, :Color, :AnioFabricacion, :Kilometraje, :PrecioOriginal, :IdMarca)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':Placa', $data['Placa']);
    $stmt->bindParam(':ModeloVehiculo', $data['ModeloVehiculo']);
    $stmt->bindParam(':Color', $data['Color']);
    $stmt->bindParam(':AnioFabricacion', $data['AnioFabricacion']);
    $stmt->bindParam(':Kilometraje', $data['Kilometraje']);
    $stmt->bindParam(':PrecioOriginal', $data['PrecioOriginal']);
    $stmt->bindParam(':IdMarca', $data['IdMarca']);
    
    try {
        if ($stmt->execute()) {
            $response->getBody()->write(json_encode(['mensaje' => 'Vehículo agregado correctamente', 'Placa' => $data['Placa']]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $response->getBody()->write(json_encode(['error' => 'La Placa "' . $data['Placa'] . '" ya existe o el IdMarca "' . $data['IdMarca'] . '" no existe.']));
        } else {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()]));
        }
        return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
    }
});

$app->get('/Vehiculos', function ($request, $response, $args) use ($host, $dbname, $user, $pass) {
    $pdo = getDB($host, $dbname, $user, $pass);
    $sql = "SELECT v.*, m.DescripMarca FROM Vehiculos v JOIN MarcasVehiculos m ON v.IdMarca = m.IdMarca";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $response->getBody()->write(json_encode($vehiculos));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();
