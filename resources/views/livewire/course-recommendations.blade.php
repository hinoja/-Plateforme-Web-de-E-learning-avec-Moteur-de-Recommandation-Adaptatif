<div>
    @if ($loading)
        <div class="text-center my-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">Chargement de vos recommandations personnalisées...</p>
        </div>
    @else
        @if (count($recommendations) > 0)
            <div class="row">
                @foreach ($recommendations as $course)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        @include('includes.front.course-card', ['course' => $course])
                    </div>
                @endforeach
            </div>

            @if (count($recommendations) >= $limit)
                <div class="text-center mt-4">
                    <button wire:click="loadMore" class="btn btn-primary">
                        <span wire:loading.remove wire:target="loadMore">Voir plus de recommandations</span>
                        <span wire:loading wire:target="loadMore">Chargement...</span>
                    </button>
                </div>
            @endif
        @else
            <div class="alert alert-info">
                <p class="mb-0">Aucune recommandation disponible pour le moment. Explorez nos cours populaires
                    ci-dessous.</p>
            </div>
        @endif
</div>
@endif
</div>
