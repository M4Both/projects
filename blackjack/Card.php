<?php

class Card
{
    private string $suit;
    private string $value;

    public function __construct($value, $suit)
    {
        $this->suit = $suit;
        $this->value = $value;
        $this->validateSuit();
        $this->validateValue();
    }

    public function show(): string
    {
        return $this->suit . $this->value;
    }

    public function validateSuit(): string
    {
        return match ($this->value) {
            '2', '3', '4', '5', '6', '7', '8', '9', '10', 'boer', 'vrouw', 'heer', 'aas' => true,
            default => throw new InvalidArgumentException('value klopt niet')
        };
    }

    public function validateValue(): string
    {
        return match ($this->suit) {
            'klaveren', 'schoppen', 'ruiten', 'harten',  '♣', '♦', '♠', '♥' => true,
            default => throw new InvalidArgumentException('suit klopt niet')
        };
    }

    public function score(): int 
    {

        return match ($this->value) {
            'boer', 'vrouw', 'heer' => 10,
            'aas' => 11,
            default => (int) $this->value
        };
    }
}