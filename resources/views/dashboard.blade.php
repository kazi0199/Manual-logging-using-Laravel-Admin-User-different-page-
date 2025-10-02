<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
        <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
    
    

<div class="col-md-4">
 @if (auth()->check())

 <a class="btn btn-danger" href="{{route('login')}}">Logout</a>
 
 <h1 style="color:black; background-color: rgb(209, 255, 4); font-size: 40px; font-weight: bold; text-align: center; margin: 40px;"><a class="btn btn-success" href="{{route('login')}}">
  {{auth()->user()->name}}
 </a></h1>

 @else

    <a style="margin:30px;" class="btn btn-success" href="{{url('login')}}">Login</a>

    <a  style="margin:30px;"  class="btn btn-info" href="{{url('register')}}">Register</a>

 @endif
</div>
    
    <h1 style="color:black; background-color: rgb(0, 255, 76); font-size: 40px; font-weight: bold; text-align: center;  margin: 50px;">You Are Successfully Logged In.</h1>

 

</body>
</html>