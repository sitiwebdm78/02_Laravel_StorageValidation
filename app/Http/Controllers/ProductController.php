<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function fnProductStore(Request $request){ // PRENDIAMO I DATI DAL FORM
        //Possiamo utilizzare due tipi di sintassi -> sono la stessa identica cosa:
        // o così ->: $prodname = $request->input('prodname'); oppure:
        $name = $request->name;
        $description =$request->input('description');
        $price =$request->price;

        /* dd($request->all()); */

// PRIMO METODO
    //CREAIAMO CLASSE PRODOTTO
 /*        $product = new Product(); 
    // VALORIZZIAMO I CAMPI DELL'OGGETTO $product
        $product->name = $name;
        $product->description = $description;
        $product->price = $price;

        dd($product);

        $product->save() */; //Salva l'oggetto prodotto e i suoi attributi catturati dalla Request nel mio DB.

// SECONDO METODO

    Product::create([
        'name' => $name,
        'description' => $description,
        'price' => $price,

    ]);

       return redirect()->back();
    }

    public function fnNsproductIndex(){//qui dobbiamo richiamare i dati del database
        //Con la Classe Product e il metodo all() sto andano a richiamare tutti gli elementi all'interno della tabella product
        $products = Product::all();
        return view('vwourproductindex', ['products' => $products]);
    }
}
