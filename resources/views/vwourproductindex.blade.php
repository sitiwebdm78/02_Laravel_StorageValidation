<x-cmplayout>
    
    <header class="header">
        <container class="container">
            <div class="row justify-content-center align-content-center">
                <div class="col-12 col-md-6">
                    <h1 class="text-center text-light">I Nostri Prodotti</h1>
                </div>
            </div>
        </container>
    </header>
    <div class="container-fluid bgblk vh-100">
        <div class="row">
            <div class="col-12 d-flex justify-content-center">
                @foreach($products as $product)
                <div class="card mx-5 mt-3" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{$product->name}}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{$product->price}} €</h6>
                        <p class="card-text">{{$product->description}}</p>
                        <a href="#" class="card-link">Card link</a>
                        <a href="#" class="card-link">Another link</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-cmplayout>