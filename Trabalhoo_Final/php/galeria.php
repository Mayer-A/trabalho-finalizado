<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria - Pokémon CO</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .galeria {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 20px 0;
        }

        .card {
            width: 230px;
            background-color: #fff;
            border: 1px solid #333;
            border-radius: 4px;
            padding: 16px;
            text-align: center;
        }

        .card:hover {
            background-color: #FFE4C4;
        }

        .card img {
            display: block;
            width: 130px;
            height: 130px;
            object-fit: contain;
            margin: 0 auto 8px;
        }

        .card h3 {
            font-family: "pok", Arial, sans-serif;
            margin-bottom: 4px;
        }

        .tipo {
            font-size: 0.85em;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 0.9em;
            text-align: left;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <?php include(__DIR__ . "/menu.php"); ?>

    <main class="conteudo">

        <h2>Galeria de Pokémons</h2>
        <p>Conheça os Pokémons que vendemos e o que cada um faz!</p>

        <div class="galeria">

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/133.png"
                    alt="Eevee" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Eevee</h3>
                <div class="tipo">Tipo: Normal</div>
                <p>É o Pokémon da evolução: seu corpo é instável e ele pode evoluir para várias formas
                    diferentes, como Vaporeon (água), Jolteon (elétrico) e Flareon (fogo).</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png"
                    alt="Pikachu" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Pikachu</h3>
                <div class="tipo">Tipo: Elétrico</div>
                <p>Guarda eletricidade nas bochechas e a solta em forma de choques quando está
                    com raiva ou se sente ameaçado. Evolui para Raichu.</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/4.png"
                    alt="Charmander" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Charmander</h3>
                <div class="tipo">Tipo: Fogo</div>
                <p>Tem uma chama na ponta da cauda que mostra sua saúde e seu humor. Solta fogo
                    pela boca e evolui para Charmeleon e depois Charizard.</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/7.png"
                    alt="Squirtle" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Squirtle</h3>
                <div class="tipo">Tipo: Água</div>
                <p>Se protege dentro do casco e lança jatos de água com muita força pela boca.
                    Evolui para Wartortle e depois Blastoise.</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/1.png"
                    alt="Bulbasaur" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Bulbasaur</h3>
                <div class="tipo">Tipo: Planta / Veneno</div>
                <p>Carrega uma semente nas costas que cresce com ele e usa a luz do sol para
                    ganhar energia. Ataca com chicotes de vinha. Evolui para Ivysaur e Venusaur.</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/39.png"
                    alt="Jigglypuff" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Jigglypuff</h3>
                <div class="tipo">Tipo: Normal / Fada</div>
                <p>Canta uma melodia suave que faz quem ouve cair no sono. Seus olhos grandes e
                    seu corpo macio e elástico ajudam a encantar os adversários.</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/143.png"
                    alt="Snorlax" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Snorlax</h3>
                <div class="tipo">Tipo: Normal</div>
                <p>Passa a maior parte do tempo dormindo e come uma quantidade enorme de comida.
                    É muito pesado e resistente, e só acorda quando está com fome.</p>
            </div>

            <div class="card">
                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/94.png"
                    alt="Gengar" onerror="this.onerror=null; this.src='../img/eevee.png'">
                <h3>Gengar</h3>
                <div class="tipo">Tipo: Fantasma / Veneno</div>
                <p>Esconde-se nas sombras e adora pregar sustos nas pessoas. Consegue atravessar
                    paredes e usar ataques sombrios e venenosos.</p>
            </div>

        </div>

    </main>

    <footer class="rodape">
        <p>POKEMON™</p>
    </footer>
</body>

</html>