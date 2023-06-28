<h1> </h1>
<form action="{{route('exercice.store')}}" method="post" enctype="multipart/form-data">
 @csrf
 <div class="mb-3">
   <label for="" class="form-label">Name exercice</label>
   <input type="text"class="form-control" name="exercise_name" id="" aria-describedby="helpId" placeholder=""> 
</div>

<div class="mb-3">
    <label for="" class="form-label">categorie</label>
    <input type="text"class="form-control" name="categorie" id="" aria-describedby="helpId" placeholder="">
</div>

<div class="mb-3">
  <label for="" class="form-label">description</label>
  <textarea class="form-control" name="description" id="" rows="3"></textarea>
</div>

<div class="mb-3">
    <label for="" class="form-label">Choose file</label>
    <input type="file" class="form-control" name="image_url" >
</div>

<div class="mb-3">
    <label for="" class="form-label">Choose file</label>
    <input type="file" class="form-control" name="video_url" >
</div>

<div class="d-grid gap-2">
  <button type="submit" class="btn btn-primary">Button</button>
</div>
</form>