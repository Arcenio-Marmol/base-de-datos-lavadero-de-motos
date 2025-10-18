<?php
session_start();
include 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lavadero de Motos - Sistema de Gestión</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #070040ff 0%, #080060ff 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 1200px;
            width: 90%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .header h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 16px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .menu-card {
            background: linear-gradient(135deg, #00191bff 0%, #00405dff 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: block;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .menu-card h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .menu-card p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .menu-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .info-section {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
        }
        
        .info-section h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .info-section p {
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Lavadero de Motos</h1>
            <p>Sistema de Gestión</p>
        </div>
        
        <div class="menu-grid">
            <a href="clientes.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Clientes</h2>
                <p>Registrar y gestionar clientes</p>
            </a>
            
            <a href="motos.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Motos</h2>
                <p>Registrar motos de clientes</p>
            </a>
            
            <a href="servicios.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Servicios</h2>
                <p>Gestionar tipos de servicios</p>
            </a>
            
            <a href="empleados.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Empleados</h2>
                <p>Gestionar personal del lavadero</p>
            </a>
            
            <a href="lavados.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Registrar Lavado</h2>
                <p>Registrar nuevos lavados</p>
            </a>
            
            <a href="insumos.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Insumos</h2>
                <p>Gestionar inventario</p>
            </a>
            
            <a href="reportes.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Reportes</h2>
                <p>Ver ingresos y ganancias</p>
            </a>
            
            <a href="turnos.php" class="menu-card">
                <div class="menu-icon"></div>
                <h2>Turnos</h2>
                <p>Gestionar turnos de empleados</p>
            </a>
        </div>
        
        <div class="info-section">
            <h3>📋 Información del Sistema</h3>
            <p>
                Este sistema permite gestionar eficientemente todas las operaciones del lavadero de motos.
                Desde aquí puedes: registrar clientes, motos, servicios, empleados, insumos y llevar control
                de los lavados realizados, además de generar reportes de ingresos y ganancias.
            </p>
        </div>
    </div>
</body>
</html>