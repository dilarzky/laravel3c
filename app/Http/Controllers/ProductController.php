<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function create()
    {
        return view ('tampilan.tambahproduk');
    }

    public function store(Request $request) : RedirectResponse
    {
        //ini codingan untuk validasi 
        $request -> validate=([ //ini menjalanjan fungsi validasi 
        'txtnama' => 'required', //format untuk validasi 
        'txtdeskripsi' => 'required|min:5',
        'txtharga' => 'required|numeric',
        'txtstok' => 'required|numeric',
        ]);

        //Ini kodingan untuk over data ke model lalu di simpa di database
        Product::create([ //panggil model produk lalu suruh model product jalankan 
            'title' => $request->txtnama, // format untuk simpan (panggil feild yang ada di database kemudian panggil nama sesuai dengan tambah product )
            'description' => $request->txtdeskripsi,
            'price' => $request->txtharga,
            'stock' => $request->txtstok,
        ]);

        return redirect()->route('products.index');
    }

    public function index()
    {
        //ini codingan untuk get atau ambil data dari model dengan format data terbaru 
        $products = Product ::latest()->paginate(10);

        //ini codingan akses ke view bersama dengan membawa data 
        return view ('tampilan.index', compact('products')); 
    }

    public function edit(string $id)
    {
        // kodingan ini untuk menuju model untuk ambil data berdasarkan id 
       $products = Product ::findOrFail($id);
       
       // ini kodingan untuk menuju view bersama data dan sudah di dapat berdasarkan id
       return view ('tampilan.editproduk', compact('products'));
    }
    public function update(Request $request, $id) : RedirectResponse
    {
          //ini codingan untuk validasi 
        $request -> validate=([ //ini menjalanjan fungsi validasi 
        'txtnama' => 'required', //format untuk validasi 
        'txtdeskripsi' => 'required|min:5',
        'txtharga' => 'required|numeric',
        'txtstok' => 'required|numeric',
        ]);
        //cari data dulu mana yang mau di update berdasarkan id
        $products = Product ::findOrFail($id);

        //untuk update produk 
        $products -> update ([ 
            'title' => $request->txtnama, // format untuk simpan (panggil feild yang ada di database kemudian panggil nama sesuai dengan tambah product )
            'description' => $request->txtdeskripsi,
            'price' => $request->txtharga,
            'stock' => $request->txtstok,
        ]);

        return redirect()->route('products.index');

    }
    public function destroy(string $id) : RedirectResponse
    {
        $products = Product ::findOrFail($id);
        $products->delete();

        return redirect()->route('products.index');
    }
}
    
