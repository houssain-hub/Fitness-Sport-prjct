<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
 <link rel="stylesheet" href="{{asset('public/meals.css')}}">
<style>
  body {
  background: #c0baba16;
  font: 13px 'Open Sans', sans-serif;
  color: #222;
}
.recipe-card {
  -webkit-box-shadow: 0px 0px 20px 1px rgba(240, 241, 243, 0.708);
  -moz-box-shadow: 0px 0px 20px 1px rgba(240,241,243,1);
  box-shadow: 0px 0px 20px 1px rgb(219, 108, 100);
  border:1px solid #f0f1f3;
  width: 300px;
  margin: 50px auto;
}
.recipe-card__body {    
    padding: 20px;
}


.recipe-card__nav {
 
  li {
    display: inline-block;
    margin-right: 30px
  }
  h3 {
    margin: 0;
    padding: 0;
  }
}

@media (min-width:600px) {
  .recipe-card {
    width: 600px
  }
  .recipe-card__ingredients {
    column-count: 2
 
}
}

video::-webkit-media-controls-play-button {
  background-color: #f00;
  border-radius: 50%;
}
video::-webkit-media-controls-volume-slider {
  background-color: #f00;
  padding-top: 0;
  margin-top: 20px;
  padding-bottom: 0;
}
video::-webkit-media-controls-mute-button {
  background-color: #f00;
  border-radius: 50%;
}
video::-webkit-media-controls-fullscreen-button {
  background-color: #f00;
  border-radius: 50%;
}
.video-wrapper video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}
video{
    width: 100%;
    height: auto;
}

</style>

</head>
<body>
  @include('partials.nav')
  <br><br>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
  @foreach ($meals as $meal )
  <div class='recipe-card p-20'>
    <div lass="video-wrapper"><video width="350px" src=" {{asset('storage/meals/'.$meal->image_meals)}}" controls></video></div>
    <div class="recipe-card__body">
      <h1 class="recipe-card__heading">{{$meal->meal_name}}</h1>
     
      <hr>
      <ul class="recipe-card__nav">
        <li>
          <h3 class="active">Ingredients</h3>
        </li>
        
      </ul>
      
      
      
      <ul class="recipe-card__ingredients">
        {{$meal->recipe}}
    </ul>
    </div>
    
  </div>
  {{--<div class="container">
    <div class="row">
@foreach ($meals as $meal )
<div class="card" style="width: 18rem;">
  <video   src="{{asset('storage/meals/'.$meal->image_meals)}}" controls></video>
  <div class="card-body">
    <h5 class="card-title">{{$meal->meal_name}}</h5>
    <h4>ingrediant</h4>
    <p class="card-text">{{$meal->recipe}}</p>
    <a href="#" class="btn btn-primary">recette</a>
  </div>
</div>--}}
@endforeach

</body>
</html>