<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Multi-Step Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <style>
    .step {
      display: none;
    }
    .active-step {
      display: block;
    }
    .text-danger {
      font-size: 0.875em;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row mt-5">
      <h3 class="text-center mb-3">Multi-Step Registration Form</h3>
      <div class="col-sm-4 mx-auto card shadow">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
      <div class="alert alert-danger">

              @foreach ($errors->all() as $error)
                  <div>{{ $error }}</div>
              @endforeach

      </div>
  @endif

        <form method="POST" action="{{ route('register.submit') }}" class="form-group p-4" enctype="multipart/form-data">
          @csrf

         {{-- STEP 1 --}}
<div id="step1" class="step active-step">
    <h5 class="text-center">Step 1: Basic Info</h5>

    <div class="mb-3">
      <label>Full Name</label>
      <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
      @error('name')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>
    <div class="mb-3">
        <label>Gender</label>
        <select name="gender" class="form-select">
          <option value="">Choose...</option>
          <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
          <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
          <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        @error('gender')
          <div class="text-danger">{{ $message }}</div>
        @enderror
      </div>

    <div class="text-center">
      <button type="button" class="btn btn-primary" onclick="nextStep(2)">Next</button>
    </div>
  </div>

  {{-- STEP 2 --}}
  <div id="step2" class="step">
    <h5 class="text-center">Step 2: Details</h5>

    <div class="mb-3">
      <label>Experience (in years)</label>
      <input type="number" name="experience" class="form-control" value="{{ old('experience') }}">
      @error('experience')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label>Skill</label>
      <input type="text" name="skill" class="form-control" value="{{ old('skill') }}">
      @error('skill')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="">Choose...</option>
        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
      </select>
      @error('status')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="profile">Upload Profile</label>
      <input type="file" name="profile" class="form-control">
      @error('profile')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="d-flex justify-content-evenly">
      <button type="button" class="btn btn-secondary" onclick="nextStep(1)">Previous</button>
      <button type="button" class="btn btn-primary" onclick="nextStep(3)">Next</button>
    </div>
  </div>

  {{-- STEP 3 --}}
  <div id="step3" class="step">
    <h5 class="text-center">Step 3: Contact & Login</h5>

    <div class="mb-3">
      <label>Mobile</label>
      <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}">
      @error('mobile')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      @error('email')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
      @error('password')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label>Confirm Password</label>
      <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Note</label>
      <textarea name="note" class="form-control">{{ old('note') }}</textarea>
      @error('note')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="d-flex justify-content-evenly">
      <button type="button" class="btn btn-secondary" onclick="nextStep(2)">Previous</button>
      <button type="submit" class="btn btn-success">Register</button>
    </div>
  </div>


        </form>

        <div class="row pb-4 text-center"><small>If You have already an Account  <a href="{{ route('login') }}"><small>Login</small></a></small></div>
      </div>




    </div>
  </div>

  <script>
    function nextStep(step) {
      document.querySelectorAll('.step').forEach(el => el.classList.remove('active-step'));
      document.getElementById('step' + step).classList.add('active-step');
    }
  </script>
</body>
</html>
