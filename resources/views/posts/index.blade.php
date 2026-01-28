<x-layout>
    <div class="container py-5">
        <h2 class="display-4 fw-bold mb-5">Ultimi Articoli</h2>
        
        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white hover-card" style="transition: 0.3s;">
                        <img src="https://picsum.photos/seed/{{ $post->id }}/600/400" class="card-img-top" alt="Cover">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">{{ $post->title }}</h4>
                            <p class="text-secondary small">{{ Str::limit($post->body, 100) }}</p>
                            <a href="#" class="btn btn-link p-0 text-primary fw-bold text-decoration-none mt-3">Leggi →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h3 class="text-muted">Ancora nessun post... rompi il ghiaccio tu!</h3>
                </div>
            @endforelse
        </div>
    </div>
    
    <style>
        .hover-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(99, 102, 241, 0.1) !important; }
    </style>
</x-layout>