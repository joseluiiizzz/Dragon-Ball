<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex Laravel</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #ff9900, #ff6a00);
            margin: 0;
            padding: 40px;
            color: white;
        }

        h1 {
            text-align: center;
            font-size: 45px;
            font-weight: 900;
            text-shadow: 0px 4px 15px rgba(0,0,0,0.4);
            margin-bottom: 35px;
        }

        /* 🟥 Contenedor de tarjetas */
        .grid {
            width: 90%;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        /* 🟥 Tarjeta */
        .card {
            background: #ffb23c;
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
            text-align: center;
            transition: 0.25s;
        }

        .card:hover {
            background: #ffd460;
            transform: translateY(-8px);
        }

        /* 🟥 Imagen grande */
        .poke-img {
            width: 250px;
            height: 250px;
            object-fit: contain;
            filter: drop-shadow(0 3px 5px rgba(0,0,0,0.3));
            transition: 0.2s;
        }

        .card:hover .poke-img {
            transform: scale(1.10);
        }

        .poke-id {
            font-size: 22px;
            font-weight: 900;
            color: #7a4a00;
            margin-bottom: 10px;
        }

        .poke-name {
            font-size: 25px;
            color: #5a3c00;
            font-weight: 700;
            text-transform: capitalize;
        }
    </style>
</head>
<body>

    <h1>Pokédex Laravel</h1>

    <div class="grid">
        @foreach ($pokemones as $pokemon)
            @php
                $url = $pokemon['url'];
                $id = explode('/', trim($url, '/'));
                $id = end($id);
            @endphp

            <div class="card">
                <div class="poke-id">#{{ $id }}</div>

                <img class="poke-img"
                     src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{{ $id }}.png"
                     alt="{{ $pokemon['name'] }}">

                <div class="poke-name">{{ $pokemon['name'] }}</div>
            </div>

        @endforeach
    </div>

</body>
</html>
