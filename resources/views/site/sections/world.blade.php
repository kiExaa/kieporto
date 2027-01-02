<section id="world" class="section" aria-labelledby="world-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Personal World</p>
            <h2 id="world-title">Explore My World</h2>
        </div>

        <ul class="chips">
            @foreach ($worldCategories as $category)
                <li><a class="chip chip-link" href="{{ route('world.index') }}#cat-{{ $category->slug }}">{{ $category->name }}</a></li>
            @endforeach
        </ul>

        <p class="more"><a class="btn btn-primary" href="{{ route('world.index') }}">Explore My World</a></p>
    </div>
</section>