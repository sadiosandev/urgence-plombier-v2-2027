<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\VilleImage;
use Faker\Generator as Faker;

$factory->define(VilleImage::class, function (Faker $faker) {

    return [
        'path' => $faker->word,
        'img_alt' => $faker->word,
        'ville_id' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});
