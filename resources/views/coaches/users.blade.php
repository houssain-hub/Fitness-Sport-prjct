<h1> </h1>
<form action="{{route('exercice.store')}}" method="post" enctype="multipart/form-data">
 @csrf
 <div class="mb-3">
   <label for="" class="form-label">Full name</label>
   <input type="text"class="form-control" name="exercise_name" id="" aria-describedby="helpId" placeholder=""> 
</div>

<div class="mb-3">
    <label for="" class="form-label">Email</label>
    <input type="text"class="form-control" name="categorie" id="" aria-describedby="helpId" placeholder="">
</div>

<div class="mb-3">
  <label for="" class="form-label">number phone</label>
  <textarea class="form-control" name="description" id="" rows="3"></textarea>
</div>



<div class="d-grid gap-2">
  <button type="submit" class="btn btn-primary">passe request</button>
</div>
</form>