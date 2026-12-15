    <?php

// De klasse Game met 3 private properties
class Game
{
    private $titel;
    private $prijs;
    private $voorraad;

    public function __construct($titel, $prijs, $voorraad)
    {
        $this->titel = $titel;
        $this->prijs = $prijs;
        $this->voorraad = $voorraad;
    }

    // Getters: om de waarden te lezen
    public function getTitel()
    {
        return $this->titel;
    }

    public function getPrijs()
    {
        return $this->prijs;
    }

    public function getVoorraad()
    {
        return $this->voorraad;
    }

    // Methodes: om de private properties aan te passen
    public function korting()
    {
        $this->prijs = $this->prijs - 5;
    }

    public function verkoop()
    {
        $this->voorraad = $this->voorraad - 1;
    }
}

// Verzameling van 5 objecten
$games = [
    new Game('Minecraft', 30, 10),
    new Game('Elden Ring', 60, 4),
    new Game('Hollow Knight', 15, 7),
    new Game('Stardew Valley', 20, 5),
    new Game('Cyberpunk 2077', 50, 3),
];

// Overzicht van alle games, met een while-loop
function toonOverzicht($games)
{
    $i = 0;
    while ($i < count($games)) {
        $game = $games[$i];
        echo $game->getTitel() . ' - ' . $game->getPrijs() . ' euro - voorraad: ' . $game->getVoorraad() . '<br>';
        $i++;
    }
}

echo '<h2>Voor de loop</h2>';
toonOverzicht($games);

// While-loop: bij elk object 2 properties aanpassen
$i = 0;
while ($i < count($games)) {
    $games[$i]->korting();   // prijs - 5
    $games[$i]->verkoop();   // voorraad - 1
    $i++;
}

echo '<h2>Na de loop</h2>';
toonOverzicht($games);