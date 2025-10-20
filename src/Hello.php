<?php
namespace Hp250g7\LabComposer; 

class Hello
{
    public function greet(string $name): string
    {
        return "Привіт, **{$name}**! Це клас Hello.<br>";
    }
}