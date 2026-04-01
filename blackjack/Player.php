<?php

class Player
{
    public $hand = [];
    public $name;
    

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function addCard(Card $card)
    {
        $this->hand[] = $card;
    }

    public function showHand(): string
    {
        $handString = '';
        foreach ($this->hand as $card) {
            $handString .= $card->show() . ' ';
        }
        return $this->name . ' heeft: ' . trim($handString);
    }

    public function getScore(): int
    {
        $score = 0;
        foreach ($this->hand as $card) {
            $score += $card->score();
        }
        return $score;
    }
}