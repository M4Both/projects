<?php

class Deck
{
    private $cards = [];
    public $values = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'boer', 'vrouw', 'heer', 'aas'];
    public $suits =   ['♣', '♦', '♠', '♥'];

    public function __construct()
    {
        foreach ($this->values as $value) {
            foreach ($this->suits as $suit) {
                $this->cards[] = new Card($value, $suit);
            }
        }
        shuffle($this->cards);
    }

    public function drawCard()
    {
        if (!empty($this->cards)) { 
            return array_pop($this->cards);
        } else {
            echo 'deck is leeg';
        }
    }
}