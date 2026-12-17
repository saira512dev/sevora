<h1>All recipes</h1>

@foreach ($recipes as $recipe)
<h2>
    <a href="{{ route('recipes.show', $recipe['slug']}}">{{ $recipe['title']}}</a>
</h2>
@endforeach