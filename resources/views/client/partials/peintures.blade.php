<label>اختار الصباغة:</label>

<div style="display:flex; gap:15px; flex-wrap:wrap;">

@foreach($peintures as $peinture)

<div class="peinture-card"
     onclick="selectPeinture({{ $peinture->id }}, '{{ $peinture->name }}', '{{ asset('storage/peintures/'.$peinture->image) }}')"
     style="cursor:pointer; border:2px solid #ddd; padding:10px; border-radius:10px;">

    <img src="{{ asset('storage/peintures/'.$peinture->image) }}" width="100">

    <p>{{ $peinture->name }}</p>
</div>

@endforeach

</div>