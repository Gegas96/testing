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
                                    <a class="nav-link " aria-current="page"
                                        href="{{ route('lowongan.index') }}">Lowongan</a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page"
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
                        <h1>Pendaftaran</h1>
                    </div>
                    <div class="col-md-6 d-flex  justify-content-end">
                        <a class="btn btn-primary" href="{{ route('pendaftar.create') }}">
                            Tambah
                        </a>
                    </div>
                </div>
            </div>

            <table class="table mt-2">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">LOWONGAN</th>
                        <th scope="col">NAME</th>
                        <th scope="col">GENDER</th>
                        <th scope="col">DOB</th>
                        <th scope="col">ADDRESS</th>
                        <th scope="col">NO TELP</th>
                        <th scope="col">UNIV</th>
                        <th scope="col">MAJOR</th>
                        <th scope="col">IPK</th>
                        <th scope="col">STATUS</th>
                        <th scope="col">PATH CV</th>
                            @if (auth()->user()->role != 'guest')

                        <th>ACTION</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $getData as $data)
                        <tr>
                            <th scope="row">{{ $data->id }}</th>
                            <td>{{ $data->lowongan->posisi }} ({{ $data->id_lowongan }})</td>
                            <td>{{ $data->name }}</td>
                            <td>{{ $data->gender }}</td>
                            <td>{{ $data->dob }}</td>
                            <td>{{ $data->address }}</td>
                            <td>{{ $data->no_telp }}</td>
                            <td>{{ $data->university }}</td>
                            <td>{{ $data->major }}</td>
                            <td>{{ $data->ipk }}</td>
                            <td class="text-bold">{{ $data->status }}</td>
                            <td>{{ $data->path_cv }}</td>
                            @if (auth()->user()->role != 'guest')

                            <td class="{{ $data->status == 'P' ? '' : 'd-none' }}">
                                <a class="btn btn-primary" href="{{ route('pendaftar.approve', $data->id) }}">Approve</a>
                                <a class="btn btn-danger" href="{{ route('pendaftar.reject', $data->id) }}">Reject</a>
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</body>

</html>
