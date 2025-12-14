<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>

    <div class="container ">
        <div class="row ">
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Test</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                            @if (auth()->user()->role != 'guest')
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page"
                                        href="{{ route('lowongan.index') }}">Lowongan</a>
                                </li>
                            @endif

                            <li class="nav-item">
                                <a class="nav-link" aria-current="page"
                                    href="{{ route('pendaftar.index') }}">Pendaftar</a>
                            </li>
                            @if (auth()->user()->role != 'guest')
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page"
                                        href="{{ route('report.index') }}">Report</a>
                                </li>
                            @endif

                            <li class="nav-item">
                                <a class="nav-link" aria-current="page" href="{{ route('auth.logout') }}">Logout</a>
                            </li>


                        </ul>

                    </div>
                </div>
            </nav>
        </div>


        <div class="">
            <div class="mt-2 mb-3 ">
                <div class="col-12 row">
                    <div class="col-md-6">
                        <h1>Lowongan</h1>
                    </div>
                    <div class="col-md-6 d-flex  justify-content-end">
                        <a class="btn btn-primary" href="{{ route('lowongan.create') }}">
                            Tambah
                        </a>
                    </div>
                </div>
            </div>
            <table class="table mt-2">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">DEPT ID</th>
                        <th scope="col">POSISI</th>
                        <th scope="col">QUOTA</th>
                        <th scope="col">DESKRIPSI</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($getData as $data)
                        <tr>
                            <th scope="row">{{ $data->id }}</th>
                            <td>{{ $data->departemen->name }} ({{ $data->dept_id }})</td>
                            <td>{{ $data->posisi }}</td>
                            <td>{{ $data->quota }}</td>
                            <td>{{ $data->deskripsi }}</td>
                            <td>
                                <button class="btn btn-primary" onclick="onEdit({{ $data->id }})">Edit</button>
                                <a href="{{ route('lowongan.delete-data', $data->id) }}"
                                    class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function onEdit(id) {
            window.location.href = `/lowongan/${id}/edit`;
        }
    </script>
</body>

</html>
