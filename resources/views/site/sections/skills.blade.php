<section id="skills" class="section" aria-labelledby="skills-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Professional World</p>
            <h2 id="skills-title">Skills</h2>
        </div>

        <div class="skills-grid">
            @foreach ($skillGroups as $category => $skills)
                <div class="card">
                    <h3>{{ $category }}</h3>
                    <ul class="chips">
                        @foreach ($skills->flatMap(fn ($skill) => $skill->names())->unique() as $name)
                            <li class="chip">{{ $name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>