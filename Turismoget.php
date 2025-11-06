<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Turístico (GET)</title>
    <style>
        /* Estilo global */
        body {
            font-family: Arial, sans-serif;
            background-image: url('img/background.jpeg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Formulario centrado */
        form {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }

        h2 {
            color: #004d99;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
            text-align: left;
        }

        input[type="text"], input[type="email"], input[type="date"], select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"], input[type="reset"] {
            padding: 10px 20px;
            margin-top: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"] {
            background-color: #004d99;
            color: white;
        }

        input[type="reset"] {
            background-color: #ff6666;
            color: white;
        }

        textarea {
            resize: vertical;
        }
    </style>
</head>
<body>

    <form action="registro_turistico_get.php" method="get">
        <h2>Formulario de Registro Turístico</h2>

        <!-- Campo de texto -->
        <label for="nombre">Nombre del sitio turístico:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Ej: Mitad del Mundo, Quilotoa, Baños de Agua Santa" required><br>

        <!-- Área de texto -->
        <label for="descripcion">Descripción del sitio turístico:</label>
        <textarea id="descripcion" name="descripcion" rows="4" placeholder="Breve reseña histórica o características del lugar." required></textarea><br>

        <!-- Lista desplegable -->
        <label for="provincia">Provincia:</label>
        <select id="provincia" name="provincia" required>
            <option value="">Seleccione una provincia</option>
            <option value="Pichincha">Pichincha</option>
            <option value="Cotopaxi">Cotopaxi</option>
            <option value="Tungurahua">Tungurahua</option>
            <option value="Imbabura">Imbabura</option>
            <option value="Loja">Loja</option>
            <option value="Manabí">Manabí</option>
            <option value="Azuay">Azuay</option>
        </select><br>

        <!-- Botones de opción -->
        <label>Tipo de turismo:</label><br>
        <input type="radio" name="tipo" value="Natural" required> Natural
        <input type="radio" name="tipo" value="Cultural"> Cultural
        <input type="radio" name="tipo" value="Aventura"> Aventura
        <input type="radio" name="tipo" value="Gastronómico"> Gastronómico<br>

        <!-- Casillas de verificación -->
        <label>Servicios disponibles:</label><br>
        <input type="checkbox" name="servicios[]" value="Guía turística"> Guía turística
        <input type="checkbox" name="servicios[]" value="Hospedaje"> Hospedaje
        <input type="checkbox" name="servicios[]" value="Alimentación"> Alimentación
        <input type="checkbox" name="servicios[]" value="Transporte"> Transporte<br>

        <!-- Campo de correo electrónico -->
        <label for="correo">Correo de contacto o responsable:</label>
        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required><br>

        <!-- Campo de fecha -->
        <label for="fecha">Fecha de registro:</label>
        <input type="date" id="fecha" name="fecha" required><br>

        <!-- Botones -->
        <input type="submit" value="Registrar">
        <input type="reset" value="Limpiar formulario">
    </form>

</body>
</html>
