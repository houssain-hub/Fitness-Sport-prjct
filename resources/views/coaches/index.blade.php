<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" /><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
     <style>

@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
@import url("https://use.fontawesome.com/releases/v5.13.0/css/all.css");
:root {
    --font3: 'Roboto', sans-serif;
}

.h1,
h1 {
    font-size: 1.5rem;
}

.container-fluid {
    max-width: 1400px;
}

.card {
    background: #fff;
    box-shadow: 0 6px 10px rgba(0, 0, 0, .08), 0 0 6px rgba(0, 0, 0, .05);
    border: 1;
    border-radius: 1rem;
}

.img-hover-zoom--colorize img {
    border-radius: 50%;
    width: 150px;
    height: auto;
    margin-top: 20px;
    padding: 1px;
    transition: transform .5s;
    filter: grayscale(100%);
}

.img-hover-zoom--colorize:hover img {
    filter: grayscale(0);
    transform: scale(1.05);
}

.card h5 {
    overflow: hidden;
    height: 80px;
    font-weight: 300;
    font-size: 1rem;
}

.card h5 a {
    color: black;
    text-decoration: none;
}

.role {
    color: #7a7a7a;
}

.box {
    display: flex;
    align-items: center;
    justify-content: center;
}

.fab {
    font-size: 1.5rem;
    color: darkgray;
    transition: transform .5s;
}

.fab:hover {
    color: black;
    transform: scale(1.1);
}

.card h2 {
    font-size: 1rem;
}


/* MEDIA */

@media only screen and (min-width: 1200px) {
    .img-hover-zoom--colorize img {
        width: 200px;
    }
}

@media only screen and (min-width: 1200px) {
    .h1,
    h1 {
        font-size: 2rem;
    }
}


        </style>   
</head>
<body>
  @include('partials.nav')
   
<br><br>
   
    <div  class="container p-5">
        <div class="row row-cols-1 row-cols-xs-2 row-cols-sm-2 row-cols-lg-4 g-3">
            @foreach ($coaches as $coache )
            <div class="col">
                <div class="h card h-100 shadow-sm">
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
            <ul class="list-group list-group-flush ">
             
              <li class="list-group-item ">{{$coache->Desription}}</li>
             
            </ul>
            <br>
    {{--<h4>contact coach</h4> <a class="" href=""><i class="fa-brands fa-whatsapp lg" style="color: #218c23;"></i></a>--}}
            
          </div>
          @endforeach
         
</body>
</html>