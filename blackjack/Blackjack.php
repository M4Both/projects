<?php

class Blackjack
{
    public $dealer = '';

    public function scoreHand(Player $player, $dealer)
    {
        $score = $player->getScore();
        if (count($player->hand) === 5 && $score < 22) {
            return $score . ' Five Card Charlie!';
        }
        if ($dealer->getScore() === $score) {
            return 'Push, Geld terug';
        }
        switch ($score) {
            case $score === 21 && $dealer->getScore() != 21:
                return $score . ' BLACKJACK!!';
            case $score > 21:
                return $score . ' Busted';
            case $score < 21 && $score > $dealer->getScore():
                return $score . ' Je hebt gewonnen!';
            default:
                return 'er is wat fout';
        }   
    }
}