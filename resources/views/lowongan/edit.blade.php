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
                        <h1>Edit Lowongan</h1>
                    </div>

                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <form action="/lowongan/{{ $getDataById->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="dept_id" class="form-label">Department</label>
                            <select class="form-select text-black" aria-label="Default select example" name="dept_id">
                                @foreach ($getDepartment as $item)
                                    <option  value="{{ $item->id }}" {{ $item->id == $getDataById->dept_id ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="posisi" class="form-label">Posisi</label>
                            <input type="text" class="form-control" id="posisi" aria-describedby="posisi"
                                name="posisi" value="{{ $getDataById->posisi }}">
                        </div>
                        <div class="mb-3">
                            <label for="quota" class="form-label">Quota</label>
                            <input type="number" class="form-control" id="quota" aria-describedby="quota"
                                name="quota" value="{{ $getDataById->quota }}">
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control" id="deskripsi" aria-describedby="deskripsi"
                                name="deskripsi" value="{{ $getDataById->deskripsi }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
