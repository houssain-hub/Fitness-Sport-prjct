@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h2> AJOUTER EXERCICES</h2>
                    <a href="{{route('exercice.create')}}"><button class="btn btn-primary">add exercices</button> </a>
                   <h2> AJOUTER meals</h2>
                   <a href="{{route('meals.create')}}"> <button class="btn btn-primary">add meals </button></a>
                    <h2>support</h2>
                    <div class="table-responsive">
                        <table class="table table-primary">
                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">email</th>
                                    <th scope="col">message</th>
                                </tr>
                            </thead>
                            @foreach ($supports as $support)
                            <tbody>

                               
                                
                                <tr class="">
                                    
                                    <td>{{$support->full_name}}</td>
                                    <td>{{$support->email}}</td>
                                    <td>{{$support->message}}</td>
                                </tr>
                                
                            </tbody>
                            @endforeach
                        </table>
                    </div>
                    <h2>coatching</h2>
                    
                    <div class="table-responsive">
                        <table class="table table-primary">
                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">telephone</th>
                                    <th scope="col">email</th>
                                    <th scope="col">coach selectionner</th>
                                    <th scope="col">Weight</th>
                                    <th scope="col">Height</th>
                                    <th scope="col">Age</th>
                                </tr>
                            </thead>
                        @foreach ($coachings as $coaching )
                            
                        
                            <tbody>

                               
                                
                                <tr class="">
                                    
                                    <td>{{$coaching->nom_patient}}</td>
                                    <td> {{$coaching->telephone}} </td>
                                    <td> {{$coaching->email}} </td>
                                    <td>{{$coaching->coach}}</td>
                                    <td>{{$coaching->Weight}}</td>
                                    <td>{{$coaching->Height}}</td>
                                    <td>{{$coaching->age}}</td>
                                </tr>
                                
                            </tbody>
                                 
                        @endforeach
               </div>
            </div>
        </div>
    </div>
</div>
@endsection
