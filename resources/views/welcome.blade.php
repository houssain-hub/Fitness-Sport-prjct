<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Fitness | home</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="{{asset('welcome.css')}}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <!-- Styles -->
        
    </head>
    <body class="antialiased">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
            @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                    @auth
                        <a href="{{ url('/home') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Home</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
          @include('partials.nav')            
         <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="{{asset('storage/images/home1.jpg')}}" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                  <h5>Transformez votre corps et votre esprit</h5>
                                  <p>avec nos entraînements intenses. Repoussez vos limites et atteignez des résultats remarquables</p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="{{asset('storage/images/home2.jpg')}}" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                  <h5>Rejoignez notre communauté</h5>
                                  <p>dynamique et motivez-vous mutuellement pour rester actif. Ensemble, nous construisons des habitudes saines et atteignons des sommets.</p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="{{asset('storage/images/home3.jpg')}}"class="d-block w-100" alt="...">
                <div class="carousel-caption">
                  <h5>Atteignez un niveau supérieur de performance</h5>
                                  <p> Nos entraîneurs dévoués vous fournissent les outils nécessaires pour développer vos compétences et exceller dans votre discipline</p>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
    
          <!-- about section starts -->
          <section id="about" class="about section-padding">
              <div class="container">
                  <div class="row">
                      <div class="col-lg-4 col-md-12 col-12">
                          <div class="about-img">
                              <img src="{{asset('storage/coaches/cbum.png')}}" alt="" class="img-fluid">
                          </div>
                      </div>
                      <div class="col-lg-8 col-md-12 col-12 ps-lg-5 mt-md-5">
                          <div class="about-text">
                            <h2 class="titre-texte"><span>A</span> Propos De Nous</h2>
                            <p>Je dirige un business de coaching fitness à Sale, Rabat-Salé-Kénitra, au Maroc. Nous offrons des services de coaching personnalisés pour les personnes qui souhaitent atteindre leurs objectifs personnels et qui souhaitent améliorer leur santé et leur forme physique. Nous offrons des séances de coaching personnalisées sur mesure et des plans d'alimentation et de nutrition pour atteindre les objectifs de chaque individu. Nous aidons nos clients à développer un mode de vie sain et actif et à atteindre leurs objectifs personnels.Nous sommes fiers de notre capacité à fournir à nos clients un soutien et des conseils personnalisés pour atteindre leurs objectifs. Notre équipe de professionnels qualifiés est toujours à l'écoute et prête à aider nos clients à atteindre leurs objectifs en fournissant des conseils et des encouragements</p>            
                               
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!-- about section Ends -->
          <!-- services section Starts -->
          <section class="services section-padding" id="services">
              <div class="container">
                  <div class="row">
                      <div class="col-md-12">
                          <div class="section-header text-center pb-5">
                              <h2 class="fa-beat"><span>Our</span> Services</h2>
                          </div>
                      </div>
                  </div>
                  <div class="row">
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-white text-center bg-dark pb-2">
                            <div class="card-body">
                                <i class="fa-solid fa-dumbbell fa-beat" style="color: #ffffff;"></i>
                                <h3 class="card-title">entrainement</h3>
                                <p class="lead">L'entraînement est un processus d'amélioration physique, mental ou technique qui vise à développer et à renforcer les compétences, les capacités et les performances dans un domaine spécifique</p>
                               <a href="{{route('exercice.index')}}"> <button  class="btn bg-danger text-dark">let's start</button></a>
                            </div>
                        </div>
                    </div>
                      <div class="col-12 col-md-12 col-lg-4">
                          <div class="card text-white text-center  bg-dark pb-2">
                              <div class="card-body">
                                <i class="fa-regular fa-clipboard fa-beat" style="color: #ffffff;"></i>
                                  <h3 class="card-title">coaching</h3>
                                  <p class="lead">Le coaching est un processus d'accompagnement personnalisé visant à aider les individus à atteindre leurs objectifs, à maximiser leur potentiel et à développer leurs compétences </p>
                                  <a href="{{route('coaches.index')}}"><button class="btn bg-danger text-dark">See More</button></a>
                              </div>
                          </div>
                       
                      
                          
                      </div>
                      <div class="col-12 col-md-12 col-lg-4">
                          <div class="card text-white text-center bg-dark pb-2">
                              <div class="card-body">
                                <i class="fa-solid fa-beat fa-calculator" style="color: #ffffff;"></i>
                                <br><br>
                                  <h3 class="card-title">CALCUL-CALORIES</h3>
                                  <p class="lead">
                                    Le calcul calorique est un processus permettant d'estimer la quantité de calories nécessaires pour maintenir, perdre ou prendre du poids. Les calories sont des unités d'énergie</p>
                                    <a href="{{route('meals.index')}}"><button class="btn bg-danger text-dark"> See More</button></a> 
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!-- services section Ends -->
    
          <!-- portfolio strats -->
          <section id="expert" class="portfolio section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2><span>E</span>xperts</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-light text-center bg-white pb-2">
                            <div class="card-body text-dark">
                              <div class="img-area mb-4">
                                  <img src="{{asset('storage/coaches/cbum.png')}}" class="img-fluid" alt="">
                              </div>
                                <h3 class="card-title">CBUM</h3>
                                <p class="lead">un coach sportif expérimenté et motivant, qui guide ses clients vers des objectifs de remise en forme spécifiques en utilisant ses connaissances approfondies en nutrition et en entraînement.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-light text-center bg-white pb-2">
                            <div class="card-body text-dark">
                              <div class="img-area mb-4">
                                  <img src="{{asset('storage/coaches/habbat.jfif')}}" class="img-fluid" alt="">
                              </div>
                                <h3 class="card-title">Habbat</h3>
                                <p class="lead"> un coach professionnelle empathique, spécialisée dans le développement personnel et la gestion de carrière connaissances approfondies en nutrition et en entraînement.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-light text-center bg-white pb-2">
                            <div class="card-body text-dark">
                              <div class="img-area mb-4">
                                  <img src="{{asset('storage/coaches/Analis Cruzx.png')}}" class="img-fluid" alt="">
                                  
                              </div>
                                <h3 class="card-title">Analis Cruzx</h3>
                                <p class="lead"> une coach en leadership dynamique, qui aide les individus à développer leurs compétences en leadership et à atteindre leurs objectifs professionnels. Elle est réputé pour sa capacité à motiver </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </section>
          <!-- portfolio ends -->
          <!-- team starts -->
          <section class="team section-padding" id="team">
              <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2><span>Our</span> Team</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <img src="img/team-2.jpg" alt="" class="img-fluid rounded-circle">
                            <h3 class="card-title py-2">Achraf Benzahra</h3>
                            <p class="card-text"> un stagiaire passionné de développement digital web full stack, actuellement en formation à l'OFppt.</p>
                            <p class="socials">
                                <i class="bi bi-twitter text-dark mx-1"></i>
                            <i class="bi bi-facebook text-dark mx-1"></i>
                            <i class="bi bi-linkedin text-dark mx-1"></i>
                            <i class="bi bi-instagram text-dark mx-1"></i>
                            </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <img src="img/team-3.jpg" alt="" class="img-fluid rounded-circle">
                            <h3 class="card-title py-2">Otmane Bouihi</h3>
                            <p class="card-text"> un stagiaire passionné de développement digital web full stack, actuellement en formation à l'OFppt.</p>
                            <p class="socials">
                                <i class="bi bi-twitter text-dark mx-1"></i>
                            <i class="bi bi-facebook text-dark mx-1"></i>
                            <i class="bi bi-linkedin text-dark mx-1"></i>
                            <i class="bi bi-instagram text-dark mx-1"></i>
                            </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <img src="img/team-4.jpg" alt="" class="img-fluid rounded-circle">
                            <h3 class="card-title py-2">Achraf Mounadil</h3>
                            <p class="card-text"> un stagiaire passionné de développement digital web full stack, actuellement en formation à l'OFppt.</p>
                            <p class="socials">
                                <i class="bi bi-twitter text-dark mx-1"></i>
                            <i class="bi bi-facebook text-dark mx-1"></i>
                            <i class="bi bi-linkedin text-dark mx-1"></i>
                            <i class="bi bi-instagram text-dark mx-1"></i>
                            </p>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
          </section>
          <!-- team ends -->
          <!-- Contact starts -->
          <section id="contact" class="contact section-padding">
            <div class="container mt-5 mb-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2>Contact Us</h2>
                        </div>
                    </div>
                </div>
                <div class="row m-0">
                    <div class="col-md-12 p-0 pt-4 pb-4">
                        <form action="{{route('support.store')}}" method="post" class="bg-light p-4 m-auto">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input class="form-control" name="full_name" placeholder="Full Name" required="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input class="form-control" name="email" placeholder="Email" required="" type="email">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <textarea class="form-control" name="message" placeholder="Message" required="" rows="3"></textarea>
                                    </div>
                                </div><button type="submit" class="btn btn-danger btn-lg btn-block mt-3" type="button">Send Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
          </section>
          <!-- contact ends -->
          <!-- footer starts -->
          <footer class="bg-dark p-2 text-center">
              <div class="container">
              </div>
          </footer>
          <!-- footer ends -->
    
    
    
    
    
    
    
    
        
        
        <!-- All Js -->
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src=" {{asset('bootstrap.bundle.min.js')}} "></script>
    </body>
    </html>
    
    
    
    
    <!--for getting the form down
    </body>
</html>
