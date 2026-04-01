<?php

class Dealer
{
    public $players = [];
    private $deck;
    private $blackjack;
    private $endResult = '';

    public function __construct()
    {   
        $this->players[] = new Player('Dealer');
        $this->deck = new Deck();
        $this->blackjack = new Blackjack();
    }

    public function newCard($player)
    {   
        while (true) {
            echo $player->showHand() . ' - ' . $player->getScore() . PHP_EOL;
            if ($player->getScore() >= 21) {
                break;
            }
            $vraag = readline(' wil je nog een kaart? y/n ');
            if ($vraag == 'n') {
                break;
            }
            $player->addCard($this->deck->drawCard());
        } 
    }

    public function newCardDealer(Player $dealer)
    {
        while ($dealer->getScore() <= 17) {
            $dealer->addCard($this->deck->drawCard());
        }
    }

    public function gameFlow($player) 
    {
        #kaarten delen
        for ($i = 0; $i < count($this->players); $i++) {
            $player = $this->players[$i];
            $player->addCard($this->deck->drawCard());
            $player->addCard($this->deck->drawCard());
            if ($i > 0) {
                echo $player->showHand() . PHP_EOL;
            }
        }
        
        #spelers om nieuwe kaart vragen
        for ($i = 1; $i < count($this->players); $i++) {
            $player = $this->players[$i];
            $this->newCard($player);
        }

        #dealer speelt
        $this->newCardDealer($this->players[0]);

        #wie wint
        $dealer = $this->players[0];
        for ($i = 1; $i < count($this->players); $i++) {
            $player = $this->players[$i];
            echo $player->name . ' ' . $this->blackjack->scoreHand($player, $dealer) . PHP_EOL;            
        }
        echo $dealer->showHand() . ' ' . $dealer->getScore();
    }
    

    public function addPlayer(Player $player)
    {
        $this->players[] = $player;
    }
}