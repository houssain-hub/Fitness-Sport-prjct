<link rel="stylesheet" href="{{asset('navbar.css')}}">

<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container">
      <a class="navbar-brand" href="{{route('/home')}}"><span class="text-danger">F</span>itness</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="{{route('/home')}}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('exercice.index')}}">Gym exercice</a>
          </li> 
          <li class="nav-item">
            <a class="nav-link" href="{{route('/calculator')}}">Calculator</a>
          </li> 
          <li class="nav-item">
            <a class="nav-link" href="{{route('meals.index')}}">Meals</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('coaches.index')}}">coaching</a>
          </li> 
               
        </ul>
      </div>
    </div>
  </nav>
  