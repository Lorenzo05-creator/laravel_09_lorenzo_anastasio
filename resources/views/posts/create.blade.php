<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <h2 class="text-center fw-bold mb-4">Nuovo Articolo</h2>
                        <form action="{{ route('posts.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Titolo del Post</label>
                                <input type="text" name="title" class="form-control form-control-lg" placeholder="Inserisci un titolo accattivante..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Contenuto</label>
                                <textarea name="body" class="form-control" rows="6" placeholder="Di cosa vuoi parlare oggi?" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">Pubblica Ora</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>