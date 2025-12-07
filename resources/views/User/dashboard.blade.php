<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ Auth::guard('student')->user()->name }} Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

   </head>
  <body>
<div class="conatiner-fluid">
    <div class="row">

           @if(Auth::guard('student')->user()->role_id == 2)
           <nav class="navbar navbar-expand-lg bg-success">
            <div class="container-fluid">
              <a class="navbar-brand  mx-2 px-2 text-light " href="#">{{ Auth::guard('student')->user()->name }} Dashboard</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                  <li class="nav-item">
                    <a class="nav-link active border border-2 rounded-3 mx-2 px-2 text-light" aria-current="page" href="{{ route('user') }}">Home</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link border border-2 rounded-3 mx-2 px-2 text-light bg-danger" href="{{ route('logout') }}">Logout</a>
                  </li>


                </ul>

              </div>
            </div>
          </nav>
           @endif
        </div>

    <div class="row ">
        <div class="col-sm-2 bg-success pt-4" style="height: 200vh;">

           @if(Auth::guard('student')->user()->role_id == 2)
           <div class="row text-start ps-4">
           <div class="row mb-4">
            <a class=" border border-2 rounded-3 text-light btn w-75 " href="{{ route('test.list') }}"> Online Test </a>
        </div>
      <div class="row mb-4">
            <a class=" border border-2 rounded-3 text-light btn w-75 " href="{{ route('test.result') }}">Result</a>
        </div>
         {{--  <div class="row mb-4">
            <a class=" border border-2 rounded-3 text-light btn w-75 " href="">Update Profile</a>
        </div>
        <div class="row mb-4">
            <a class=" border border-2 rounded-3 text-light btn w-75 " href="">Change Password</a>
        </div> --}}



    </div>
           @endif
        </div>
        <div class="col-sm-10">
         <div class="row">
            <div class="col-sm-10 mx-auto my-3 ">
                @yield('main')

            </div>
         </div>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>
