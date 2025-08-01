<div class="card custom-card w-100">
    @isset($image)
        <img src="{{ $image }}" class="card-img-top" alt="...">
    @endisset
    <div class="card-body">
        <h5 class="card-title">{{ $title ?? 'Sin título' }}</h5>
        <p class="card-text">{{ $content ?? '' }}</p>
        @isset($url)
            <a href="{{ $url }}" class="btn btn-primary">
                {{ $buttonText ?? 'Ir' }}
            </a>
        @endisset
    </div>
</div>
