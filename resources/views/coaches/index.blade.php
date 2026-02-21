<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" /><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('coaches.css')}}">
</head>
<body>
  @include('partials.nav')
   
<br><br>
   
    <div  class="container p-5">
        <div class="row row-cols-1 row-cols-xs-2 row-cols-sm-2 row-cols-lg-4 g-3">
            @foreach ($coaches as $coache )
            <div class="col">
                <div class="h  card h-100 shadow-sm">
                    <div class="text-center">
           

                        <div class="img-hover-zoom img-hover-zoom--colorize">
                            <img class="shadow" src="{{asset('/storage/coaches/'.$coache->img_certicate)}}"
                                alt="chris bumstand">
                        </div>

                    </div>
                    <div class="container p-4">
                        <div class="center-button">
                    <a href="{{route('coaching.create')}}">  <button class="btn btn-lg btn-dark ">Coaching personnel</button></a>
                    </div>
                </div>
                    <div class="card-body">
                        <div class="clearfix mb-3">
                        </div>
                        <div class="my-2 text-center">

                            <h1>{{$coache->coach_name}}</h1>

                        </div>
                        <div class="mb-3">

                            <h2 class="text-uppercase text-center role">{{$coache->certification}}</h2>

                        </div>
                        <div class="box">
                            <div>
                                <ul class="list-inline">
                                    
                                    
                                    <li class="list-inline-item"><i class="fab fa-instagram"></i></li>
                                    <li class="list-inline-item"><i class="fab fa-twitter"></i></li>
                                </ul>
                            
                            </div>
                           
                        </div>
                        
              
        
                    </div>
                 
                </div>
          </div>

          <div class="card" style="width: 18rem;">
              <h3>ABOUT COACH</h3>
             
              <p class="list-group-item ">{{$coache->Desription}}</p>
             
            
            <br>
   
            
          </div>
          @endforeach
         
</body>
</html>