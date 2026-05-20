@props(['lines' => 3])

<div>
    @for($i = 0; $i < $lines; $i++)
        <div class="placeholder-glow mb-2">
            <span class="placeholder col-12" style="display:block; height:1rem; border-radius:4px;"></span>
        </div>
    @endfor
</div>
