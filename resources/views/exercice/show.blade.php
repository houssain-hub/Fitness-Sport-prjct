<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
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


  top: 10%;
  left: 25%;
 
}
video{
    width: 50%;
    height:auto;
}

    </style>
</head>
<body>
  
    

    <h1 class=" d-flex justify-content-center align-items-center text-danger">{{$exercice->exercise_name}}</h1>
    <hr>
    <div> <a href="{{route('exercice.index')}}"><button class=" d-flex justify-content-center align-items-center btn btn-danger btn-btn-lg"><i class="fa-solid fa-left-long" style="color: #ffffff;"></i>    back to exercices</button></a></div>
       
    <div  class="video-wrapper d-flex justify-content-center align-items-center">
       
        <video controls><source src="{{asset('storage/exercices/video/'.$exercice->video_url)}}"  type="video/mp4"></video>

    </div> 
    
   
</body>
</html>