<!-- resources/views/tvs/read.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TV details</title>

    <style>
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

        .tv-details {
            background-color: white;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        p {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-right: 10px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .btn-danger {
            background-color: #f44336;
        }

        .btn-secondary {
            background-color: #777;
            margin-left: 10px;
        }

         .btn-secondary:hover {
            background-color: #555;
        }

        .btn-danger:hover {
            background-color: #e53935;
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h1>Detalles de la TV</h1>

    <div class="tv-details">
        <p><strong>Brand:</strong> {{ $tv->brand }}</p>
        <p><strong>Model:</strong> {{ $tv->model }}</p>

        <div class="actions">
            <!-- Formulario de eliminación -->
            <form action="{{ route('tvs.destroy', $tv->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Do you really want to delete this TV?')">Delete</button>
            </form>

            <a href="{{ route('tvs.index') }}" class="btn btn-secondary">Back to the list</a>
        </div>
    </div>

</body>
</html>
