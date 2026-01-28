<x-layout>
    <div class="container pt-5">
        <div class="row py-5 justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-2 fw-bolder mb-4" style="letter-spacing: -3px;">Condividi la tua <span class="text-primary">visione.</span></h1>
                <p class="lead text-secondary fs-4 mb-5">La piattaforma minimalista per scrittori, sognatori e sviluppatori di domani.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('posts.create') }}" class="btn btn-main btn-lg px-5">Inizia a scrivere</a>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-dark btn-lg px-5 rounded-3">Sfoglia</a>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-12">
                <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&q=80&w=1400" class="img-fluid rounded-5 shadow-lg" alt="Creative Workspace">
            </div>
        </div>
    </div>
</x-layout>