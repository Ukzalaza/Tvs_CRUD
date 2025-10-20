<!-- resources/views/tvs/edit.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar TV</title>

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

        .form-container {
            background-color: white;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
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
        }

        .btn:hover {
            background-color: #45a049;
        }

        .btn-secondary {
            background-color: #777;
            margin-left: 10px;
        }

        .btn-secondary:hover {
            background-color: #555;
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h1>Editar TV</h1>

    <div class="form-container">
        <form action="{{ route('tvs.update', $tv->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="brand">Marca:</label>
            <input type="text" name="brand" value="{{ old('brand', $tv->brand) }}" required>

            <label for="model">Modelo:</label>
            <input type="text" name="model" value="{{ old('model', $tv->model) }}" required>

            <div class="actions">
                <button type="submit" class="btn">Actualizar TV</button>
                <a href="{{ route('tvs.index') }}" class="btn btn-secondary">Back to the list</a>
            </div>
        </form>
    </div>

</body>
</html>
