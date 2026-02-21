<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

@include('partials.nav')

<div class="container ">
  <br><br>
<h1 class="p-4"> ADD NEW MEALS</h1>
<form action="{{route('meals.store')}}" method="post" enctype="multipart/form-data">
 @csrf
 <div class="mb-3">
   <label for="" class="form-label">video meals</label>
   <input type="file"class="form-control" name="image_meals" id="" aria-describedby="helpId" placeholder=""> 
</div>

<div class="mb-3">
    <label for="" class="form-label">meal name</label>
    <input type="text"class="form-control" name="meal_name" id="" aria-describedby="helpId" placeholder="">
</div>

<div class="mb-3">
  <label for="" class="form-label">Ingrediant</label>
  <textarea class="form-control" name="recipe" id="" rows="3"></textarea>
</div>

<div class="d-grid gap-2">
  <button type="submit" class="btn btn-danger">Add new meal</button>
</div>
</form>
</div>

