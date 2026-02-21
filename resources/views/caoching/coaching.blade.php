<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fitness|Coaching</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style></style>
</head>
<body>
    
@include('partials.nav')
<br><br><br>
<h1 class="text-center">coaching</h1>
<hr>
<div class="container ">
    <div class="row justify-content-center">
      <div class="col-md-6 card card-body">
<form class="p-4" action="{{route('coaching.store')}}" method="post" enctype="multipart/form-data">
 @csrf
 <div class="mb-3">
   <label for="" class="form-label">Full name</label>
   <input type="text"class="form-control" name="nom_patient" id="" aria-describedby="helpId" placeholder=""> 
</div>

<div class="mb-1">
    <label for="" class="form-label">number phone</label>
    <input type="text" class="form-control" name="telephone" id="" aria-describedby="helpId" placeholder="">
</div>

<div class="mb-3">
  <label for="" class="form-label">Email</label>
  <input type="text" class="form-control" name="email" >
</div>

<div class="mb-3">
    <label for="coches" class="form-label">Choose Coach</label>
    <select class="form-select form-select-lg text-danger" name="coach" >
        <option selected>Select one</option>
        <option value="Chris Bumstand">Chris Bumstand</option>
        <option value="Habbat Abelilah">Habbat Abelilah</option>
        <option value="Analis Cruzx">Analis Cruzx</option>
        <option value="Natalie">Natalie</option>
    </select>
</div>

<div class="mb-3">
    <label for="" class="form-label">Weight</label>
    <input type="text" class="form-control" name="Weight" >
  </div>

  <div class="mb-3">
    <label for="" class="form-label">Height</label>
    <input type="text" class="form-control" name="Height" >
  </div>

  <div class="mb-3">
    <label for="" class="form-label">Age</label>
    <input type="number" class="form-control" name="age" >
  </div>

<div class="d-grid gap-2">
  <button type="submit" class="btn btn-danger">Coaching</button>
</div>
</form>
</div>
</div>
</div>

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>


</body>
</html>