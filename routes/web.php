<?php

use Illuminate\Support\Facades\Route;

$recipes = [
    [
        'title' => 'Creamy Garlic Mushroom Pasta',
        'slug' => 'creamy-garlic-mushroom-pasta',
        'description' => 'Silky, garlicky and ready before the water stops boiling.',
        'minutes' => 25,
        'servings' => 2,
    ],
    [
        'title' => 'Fluffu Buttermilk Pancakes',
        'slug' => 'fluffy-buttermilk-pancakes',
        'description' => 'Tall golden stacks for slow weekend mornings.',
        'minutes' => 20,
        'servings' => 4,
    ],
    [
        'title' => 'Chicken Pilau',
        'slug' => 'chicken-pilau',
        'description' => 'Fragrant spiced rice from the East African coast.',
        'minutes' => 60,
        'servings' => 6,
    ]

];

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/recipes', function () use ($recipes) {
    return view('recipes.index', ['recipes' => $recipes]);
})->name('recipes.index');
