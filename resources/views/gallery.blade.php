<div class="container">
    <div class="section-title">
        <h2>Galería</h2>
    </div>

    <!-- Gallery Items -->
    <div class="row gallery-grid">
        @foreach($images as $key => $image)
            <div class="col-sm-6 col-md-4 gallery-item">
                <a href="{{ asset('galeria/'.$image) }}" title="Yeya & Memo">
                    <img src="{{ asset('galeria/'.$image) }}" alt="">
                    <div class="mask"></div>
                </a>
            </div>
        @endforeach
    </div>
    <!-- /Gallery Items -->
</div>