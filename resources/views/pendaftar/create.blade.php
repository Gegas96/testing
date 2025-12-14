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
                        <h1>Create Pendaftar</h1>
                    </div>

                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <form action="/pendaftar" method="POST">
                        @csrf
                        @method('POST')
                        <div class="mb-3">
                            <label for="id_lowongan" class="form-label">lowongan</label>
                            <select class="form-select text-black" aria-label="Default select example"
                                name="id_lowongan">
                                @foreach ($getLowongan as $item)
                                    <option value="{{ $item->id }}">{{ $item->posisi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-control" name="gender">
                                <option value="male">Male</option>
                                <option value="female">FeMale</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="dob" class="form-label">Dob</label>
                            <input type="date" class="form-control" id="dob" name="dob">
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address">
                        </div>
                        <div class="mb-3">
                            <label for="no_telp" class="form-label">No Telp</label>
                            <input type="text" class="form-control" id="no_telp" name="no_telp">
                        </div>
                        <div class="mb-3">
                            <label for="university" class="form-label">University</label>
                            <input type="text" class="form-control" id="university" name="university">
                        </div>
                        <div class="mb-3">
                            <label for="major" class="form-label">Major</label>
                            <input type="text" class="form-control" id="major" name="major">
                        </div>
                        <div class="mb-3">
                            <label for="ipk" class="form-label">IPK</label>
                            <input type="text" class="form-control" id="ipk" name="ipk">
                        </div>
                        <div class="mb-3">
                            <label for="path_cv" class="form-label">Path CV</label>
                            <input type="text" class="form-control" id="path_cv" name="path_cv">
                        </div>


                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
