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
                            <li class="nav-item">
                                <a class="nav-link " aria-current="page"
                                    href="{{ route('lowongan.index') }}">Lowongan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " aria-current="page"
                                    href="{{ route('pendaftar.index') }}">Pendaftar</a>
                            </li>
                            <li class="nav-item active">
                                <a class="nav-link" aria-current="page"
                                    href="{{ route('report.index') }}">Report</a>
                            </li>
                              <li class="nav-item">
                                <a class="nav-link" aria-current="page"
                                    href="{{ route('auth.logout') }}">Logout</a>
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
                        <h1>Report </h1>
                    </div>

                </div>
            </div>

            <div class="h5"> Report Summary Jumlah Pendaftar Per Departmen</div>
            <table class="table mt-2">
                <thead>
                    <tr>
                        <th scope="col">Departemen</th>
                        <th scope="col">Total</th>
                        <th scope="col">Pending</th>
                        <th scope="col">Approve</th>
                        <th scope="col">Reject</th>
                        <th scope="col">Sisa Kuota</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['quota'] }}</td>
                            <td>{{ $item['pending'] }}</td>
                            <td>{{ $item['approve'] }}</td>
                            <td>{{ $item['reject'] }}</td>
                            <td>{{ $item['quota'] - ($item['pending'] + $item['approve'] + $item['reject']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


            <div class="h5"> Report Status Pendaftar</div>
            <table class="table mt-2">
                <thead>
                    <tr>
                        <th scope="col">Status</th>
                        <th scope="col">Total</th>

                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pending</td>
                        <td>{{ $getCountPendaftar['P'] }}</td>
                    </tr>
                    <tr>
                        <td>Approve</td>
                        <td>{{ $getCountPendaftar['A'] }}</td>
                    </tr>
                    <tr>
                        <td>Reject</td>
                        <td>{{ $getCountPendaftar['P'] }}</td>
                    </tr>
                    <tr class="text-bold">
                        <td>Total</td>
                        <td>{{ $getCountPendaftar['total'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
