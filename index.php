<!--index.php-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="overlay"></div>

    <!--header-->
    <?php
    //navbar
        include("header.php");
    //login and register frame
        include("login_register.php");
    ?>

    <!--hero section-->
    <section id="hero">
        <div class="abruzzoTitle">
            <p>ABRUZZO!</p>
        </div>

        <div class="main_content">
            <p class="mex">Dal mare alla montagna, l’Abruzzo è una regione davvero poliedrica
                che grazie al suo clima e ai suoi diversi paesaggi sa conquistare
                visitatori in ogni periodo dell’anno.</p>

            <div class="cards">
                <div id="card_mare">
                    <h3>MARE</h3>
                    <p>🏖️</p>
                    <a href="">ESPLORA</a>
                </div>
                <div id="card_montagna">
                    <h3>MONTAGNA</h3>
                    <p>⛰️</p>
                    <a href="">ESPLORA</a>
                </div>
                <div id="card_cultura">
                    <h3>CULTURA</h3>
                    <p>🎭</p>
                    <a href="">ESPLORA</a>
                </div>
            </div>

            <div class="cosa_vedere">
                <p class="mex">Che sia un breve fine settimana o un soggiorno più lungo l’Abruzzo
                    ha davvero molto da offrire e risulta come una regione che è in grado
                    di coniugare le esigenze di diverse tipologie di visitatori.
                    Fatevi, quindi, ispirare dalla nostra lista delle 10 località e
                    attrazioni da non perdere durante un viaggio alla scoperta dell’Abruzzo.</p>


                    <!-- Indice -->
                    <ol>
                        <p>Indice</p>
                        <hr>
                        <li><a href="#laquila">L'Aquila</a></li>
                        <li><a href="#sulmona">Sulmona</a></li>
                        <li><a href="#costa-dei-trabocchi">Costa dei Trabocchi</a></li>
                        <li><a href="#gran-sasso">Parco Nazionale del Gran Sasso</a></li>
                        <li><a href="#pescara">Pescara</a></li>
                        <li><a href="#ortona">Ortona</a></li>
                        <li><a href="#roccaraso">Roccaraso</a></li>
                        <li><a href="#parco-abruzzo">Parco Nazionale d'Abruzzo</a></li>
                        <li><a href="#rocca-calascio">Rocca Calascio</a></li>
                        <li><a href="#campo-imperatore">Campo Imperatore</a></li>
                    </ol>

                    <!-- Div delle località -->
                    <div id="laquila">
                        <h3>L'Aquila</h3>
                        <p>Capoluogo della regione e città dalla storia antica, L’Aquila è una tappa da non perdere. 
                        Situata a 721 metri d’altitudine, ha un centro storico medievale racchiuso da mura imponenti. 
                        Tra i luoghi simbolo: Piazza Duomo, la Basilica di Collemaggio, il Forte Spagnolo, 
                        la Fontana delle 99 cannelle e la Basilica di San Bernardino.</p>
                    </div>

                    <div id="sulmona">
                        <h3>Sulmona</h3>
                        <p>Città dei confetti, vanta un patrimonio storico e culturale notevole. 
                        Conserva ancora l’impianto romano e ha dato i natali al poeta Ovidio. 
                        Piazza Garibaldi con il suo acquedotto medievale e la Fontana del Vecchio 
                        è il cuore cittadino. Circondata dal Parco della Majella, è base perfetta per escursioni.</p>
                    </div>

                    <div id="costa-dei-trabocchi">
                        <h3>Costa dei Trabocchi</h3>
                        <p>Tratto di litorale da Ortona a Vasto, caratterizzato dai trabocchi: antiche palafitte 
                        in legno un tempo usate per la pesca. Oggi molti sono ristoranti sul mare 
                        dove gustare specialità locali in un contesto unico.</p>
                    </div>

                    <div id="gran-sasso">
                        <h3>Parco Nazionale del Gran Sasso e Monti della Laga</h3>
                        <p>Un’area di 150.000 ettari che ospita vette come il Corno Grande (2912 m), 
                        l’altopiano di Campo Imperatore e borghi affascinanti come Santo Stefano di Sessanio e Calascio. 
                        Offre paesaggi spettacolari, trekking, MTB e un ricco patrimonio culturale.</p>
                    </div>

                    <div id="pescara">
                        <h3>Pescara</h3>
                        <p>Vivace città costiera, patria di Gabriele D’Annunzio. 
                        Pescara Vecchia e Piazza della Rinascita sono centri della vita notturna e culturale. 
                        È meta turistica in ogni stagione grazie al mare, ai locali e ai musei.</p>
                    </div>

                    <div id="ortona">
                        <h3>Ortona</h3>
                        <p>Situata sulla Costa dei Trabocchi, ha un litorale di 20 km con spiagge sabbiose, 
                        calette selvagge e acque cristalline. Da non perdere: Lido Riccio, Punta Ferruccio 
                        e la Riserva di Punta dell’Acquabella. Città di antiche origini, fu segnata dalla Seconda Guerra Mondiale.</p>
                    </div>

                    <div id="roccaraso">
                        <h3>Roccaraso</h3>
                        <p>Località sciistica a 1236 metri di quota, parte del comprensorio Alto Sangro 
                        con quasi 110 km di piste. Meta ideale in inverno per sci e snowboard, 
                        ma anche in estate per trekking e attività all’aperto.</p>
                    </div>

                    <div id="parco-abruzzo">
                        <h3>Parco Nazionale d'Abruzzo</h3>
                        <p>Cuore verde dell’Appennino, si estende per 50.000 ettari e ospita l’orso marsicano, 
                        faggete secolari patrimonio UNESCO e borghi autentici come Pescasseroli e Opi. 
                        È meta ideale per escursionismo, cicloturismo e birdwatching.</p>
                    </div>

                    <div id="rocca-calascio">
                        <h3>Rocca Calascio</h3>
                        <p>Antica fortezza a 1460 metri d’altitudine, famosa per i suoi panorami mozzafiato 
                        e per essere stata set di film come “Il nome della rosa” e “Ladyhawke”. 
                        Ristrutturata dopo secoli di abbandono, oggi è una delle mete più suggestive d’Abruzzo.</p>
                    </div>

                    <div id="campo-imperatore">
                        <h3>Campo Imperatore</h3>
                        <p>Detto “Piccolo Tibet”, è un altopiano ai piedi del Gran Sasso. 
                        In inverno è stazione sciistica con funivia e snow park, in estate paradiso di trekking e ciclismo. 
                        Qui si trova anche l’albergo dove fu detenuto Mussolini nel 1943.</p>
                    </div>



            </div>
        </div>
    </section>

    <?php
        include("footer.php");
    ?>

    <script src="script.js"></script>
</body>
</html>