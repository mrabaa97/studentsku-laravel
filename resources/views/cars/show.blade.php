<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details - StudentsKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">StudentsKU</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h4>Car Details
                        <a href="{{ route('cars.index') }}" class="btn btn-secondary float-end">Back</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID:</th>
                            <td>{{ $car->id }}</td>
                        </tr>
                        <tr>
                            <th>Registration Number:</th>
                            <td>{{ $car->reg_number }}</td>
                        </tr>
                        <tr>
                            <th>Brand:</th>
                            <td>{{ $car->brand }}</td>
                        </tr>
                        <tr>
                            <th>Model:</th>
                            <td>{{ $car->model }}</td>
                        </tr>
                        <tr>
                            <th>Added By:</th>
                            <td>{{ $car->user->name }} ({{ $car->user->role }})</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $car->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
