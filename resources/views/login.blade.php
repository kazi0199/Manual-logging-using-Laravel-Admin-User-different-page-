<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
        <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

    <h1 style="color:black; background-color: aqua; font-size: 40px; font-weight: bold; margin:30px;">Login</h1>


    <div class="container">
      <div class="col-md-2"></div>
      <div class="col-md-10">

        <form action="{{route('login_match')}}" method="post">
          @csrf

          <label>Email</label>
          <input type="email" name="email" required><br><br>
          
          <label>Password</label>
          <input type="text" name="password" required><br><br>
          
          <input type="submit" class="btn btn-primary" value="Submit" ><br><br>

        </form>

    
        <a class="btn btn-secondary" href="{{url('register')}}">Register</a>

      </div>
    </div>


</body>
</html>