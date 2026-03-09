<x-cmplayout>
    
    <header class="header">
        <container class="container">
            <div class="row justify-content-center align-content-center">
                <div class="col-12 col-md-6">
                    <h1 class="text-center text-light">Homepage</h1>
                </div>
            </div>
        </container>
    </header>
    <div class="container-fluid bg-black h-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 ">
                    <form method="POST" action="{{ route('rtstoreproduct') }}" class="rounded-4 border border-warning shadow-lg my-5 pb-5">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-light my-2 mx-2">Product Name</label>
                            <input name='name' type="text" class="form-control bg-secondary text-light" id="name">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label text-light my-2 mx-2">Product Description</label>
                            <textarea name="description" class="form-control bg-secondary text-light" id="description" cols="30" rows="10"></textarea>
                        </div>
                        <div class="col-12 text-center ">
                            <label for="price" class="form-label text-light my-2 mx-2">Product Price</label>
                        </div>
                        <div class="d-flex justify-content-center">
                            <div class="input-group">
                                <input name='price' type="text" class="form-control bg-secondary text-light" id="price">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                        <button type="submit" class="btn btn-primary mt-3">Crea Prodotto</button>
                        </div>
                    </form>
                </div>
            </dev>
        </div>
    </div>
    
</x-cmplayout>