<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Controller</title>
    @vite(['resources/js/app.js', 'resources/sass/app.scss'])
</head>
<body>
    <h1>Hello Movies
    </h1>
    <ul>
        <div class="row g-3">

            @foreach($movies as $movie)
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">{{$movie['title']}}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">Titolo originale: {{$movie['original_title']}}</h6>
                    <p class="card-text">Data: {{$movie['date']}}</p>
                    <p class="card-text">Voto: {{$movie['vote']}}</p>
                    
                </div>
            </div>
            @endforeach
        </div>
   </ul>
</body>
</html>