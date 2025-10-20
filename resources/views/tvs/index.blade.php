<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Tvs</title>
    <style>
        /* Estilos generales */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: 50px;
            font-size: 2.5rem;
        }

        /* Contenedor de la lista */
        .tv-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
        }

        .tv-item {
            background-color: white;
            border-radius: 10px;
            margin: 15px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: calc(33% - 40px);
            text-align: center;
            transition: all 0.3s ease-in-out;
        }

        .tv-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .tv-item h3 {
            font-size: 1.5rem;
            color: #555;
            margin-bottom: 10px;
        }

        .tv-item p {
            font-size: 1.2rem;
            color: #777;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .btn-danger {
            background-color: #f44336;
        }

        .btn-danger:hover {
            background-color: #e53935;
        }

        /* Contenedor de los botones de búsqueda y agregar TV */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        /* Para pantallas pequeñas */
        @media (max-width: 768px) {
            .tv-item {
                width: calc(50% - 40px);
            }
        }

        @media (max-width: 480px) {
            .tv-item {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <h1>Listado de Tvs</h1>

    <div class="tv-list">
        @foreach ($tvs as $tv)
            <div class="tv-item">
                <h3>{{ $tv->brand }} {{ $tv->model }}</h3>
                <p><strong>Modelo:</strong> {{ $tv->model }}</p>

                <!-- Editar TV -->
                <a href="{{ route('tvs.edit', $tv->id) }}" class="btn">Edit</a>

                <!-- Eliminar TV -->
                <form action="{{ route('tvs.destroy', $tv->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Do you really want to delete this TV?')">Delete</button>
                </form>
            </div>
        @endforeach
    </div>

    <!-- Contenedor común para los botones y formulario de búsqueda -->
    <div class="action-buttons">
        <!-- Botón de agregar TV -->
        <a href="{{ route('tvs.create') }}" class="btn">Add a new TV</a>

        <!-- Formulario de búsqueda por ID -->
        <form action="{{ route('tvs.findById') }}" method="POST" style="display: flex; align-items: center;">
            @csrf
            <input type="text" name="id" placeholder="Look for a TV by ID" required style="padding: 10px; font-size: 1rem; margin-right: 10px;">
            <button type="submit" class="btn">Find</button>
        </form>
    </div>

</body>

</html>
