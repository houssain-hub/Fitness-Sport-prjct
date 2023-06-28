<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<style>
  .card{-webkit-box-shadow: 0px 0px 20px 1px rgba(240, 241, 243, 0.708);
  -moz-box-shadow: 0px 0px 20px 1px rgba(240,241,243,1);
  box-shadow: 0px 0px 20px 1px rgb(219, 108, 100);
  border:1px solid #f0f1f3;
  width: 300px;
  margin: 50px auto;}
  footer {
  

  bottom: 0;
  width: 100%;
  
 

}

</style>

  </head>
<body>
 
 
  @include('partials.nav')
  <br> <br>
{{--filter--}}
  <a class="p-4 m-5" href="{{route('exercice.index')}}"><button class="btn btn-dark btn-lg" > ALL EXERCICES</button></a>
  
  <a class="p-4" href="{{route('exercice.index','chest')}}">  <button class="btn btn-dark btn-lg" > CHEST EXERCICES</button></a>

  <a class="p-4" href="{{route('exercice.index','back')}}"><button class="btn btn-dark btn-lg" > BACK EXERCICES</button></a>

<a class="p-4" href="{{route('exercice.index','shoulders')}}"><button class="btn btn-dark btn-lg" > SHOULDERS EXERCICES  </button></a>

<a class="p-4" href="{{route('exercice.index','legs')}}"><button class="btn btn-dark btn-lg" >LEGS EXERCICES</button></a>

<a class="p-4" href="{{route('exercice.index','armes')}}"><button class="btn btn-dark btn-lg" >ARMES</button></a>
{{--cards exercices--}}
    <div class="container p-4">
        <div class="row">
        @foreach ($exercices as $exercice)
         
        <div class="col-sm-4">
           
          <div class="card" style="width: 22rem;">
               
            <img src="{{asset('storage/exercices/'.$exercice->image_url)}}" class="card-img-top" alt="...">
               
            <div class="card-body">
                 
              <h5 class="card-title">{{ $exercice->exercise_name }}</h5>
                  <p class="card-text">{{ $exercice->description }}</p>
                  <p class="card-text">{{ $exercice->categorie }}</p>
                  
                 <a href="{{route('exercice.show',$exercice->exercice_id)}}"> <button class="btn btn-danger"><i class="fa-solid fa-dumbbell fa-beat-fade" style="color: #fcfcfc;"></i> Show exercice</button></a>
                
                </div>
              
              </div>
          </div>
      
      @endforeach
    </div>
  
  
  </div>
  @include('partials.footer')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.min.js" integrity="sha512-EKWWs1ZcA2ZY9lbLISPz8aGR2+L7JVYqBAYTq5AXgBkSjRSuQEGqWx8R1zAX16KdXPaCjOCaKE8MCpU0wcHlHA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>