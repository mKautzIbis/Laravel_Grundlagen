<?php

namespace Old;

class Pokemon
{
    public static function all(): array
    {
        return [
            ['id'=>1, 'name'=>'Bisasam', 'type'=>'Pflanze'],
            ['id'=>2, 'name'=>'Charmander', 'type'=>'Feuer'],
            ['id'=>3, 'name'=>'Squirtle', 'type'=>'Wasser'],
        ];
    }
}
