<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@include('partials.nav')

<div class="container p-4)">
  <br><br>
<h1 class="p-4"> ADD NEW EXERCICES</h1>
<form action="{{route('exercice.store')}}" method="post"   enctype="multipart/form-data">
 @csrf
 <div class="mb-3">
   <label for="" class="form-label">Name exercice</label>
   <input type="text"class="form-control" name="exercise_name" id="" aria-describedby="helpId" placeholder=""> 
</div>

<div class="mb-3">
  <label for="" class="form-label">Categorie</label>
  <select class="form-select form-select-lg" name="categorie" id="">
    <option selected>Select one</option>
    <option value="chest">CHEST</option>
    <option value="back">BACK</option>
    <option value="shoulders">SHOULDERS</option>
    <option value="legs">LEGS</option>
    <option value="armes">SHOULDERS</option>
    <option value="abdominal">ADOMINAL</option>
  </select>
</div>

<div class="mb-3">
  <label for="" class="form-label">description</label>
  <textarea class="form-control" name="description" id="" rows="3"></textarea>
</div>

<div class="mb-3">
    <label for="" class="form-label">Execice image</label>
    <input type="file" class="form-control" name="image_url" >
</div>

<div class="mb-3">
    <label for="" class="form-label">Exercice video</label>
    <input type="file" class="form-control" name="video_url" >
</div>

<div class="d-grid gap-2">
  <button type="submit" class="btn btn-danger">Add new exercice</button>
</div>
</form>
</div>

@include('partials.footer')