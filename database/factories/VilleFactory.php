<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Ville;
use Faker\Generator as Faker;

$factory->define(Ville::class, function (Faker $faker) {

    return [
        'ville_name' => $faker->word,
        'link_label' => $faker->word,
        'slug' => $faker->word,
        'is_ville' => $faker->word,
        'parent' => $faker->randomDigitNotNull,
        'metatags' => $faker->word,
        'metadescription' => $faker->text,
        'is_plomberie' => $faker->word,
        'is_serrurerie' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});
