<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = Category::query();

        if (!empty($kode)) {
            $data_search->where('kode', 'LIKE', '%' . $kode . '%');
        }
        if (!empty($nama)) {
            $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $data_search = $data_search->select('id', 'kode', 'nama')->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = Category::findOrFail($id);
        }

        $data['item'] = $item;
        $data['method'] = $method;
        return view('categories.form.index', $data);
    }

    public function singleView($id)
    {
        $data['data'] = Category::with('masterItems')->findOrFail($id);
        return view('categories.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'kode' => 'required|string|max:255|unique:categories,kode,' . ($method == 'edit' ? $id : 'NULL') . ',id',
            'nama' => 'required|string|max:255',
        ]);

        if ($method == 'new') {
            $category = new Category;
        } else {
            $category = Category::findOrFail($id);
        }

        $category->kode = $request->kode;
        $category->nama = $request->nama;
        $category->save();

        return redirect('categories');
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        return redirect('categories');
    }

    public function printPdf($id)
    {
        $data = Category::with('masterItems')->findOrFail($id);
        $printedAt = now()->timezone('Asia/Jakarta')->format('d-m-Y H:i:s');

        $pdf = Pdf::loadView('categories.pdf', compact('data', 'printedAt'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('kategori-' . $data->kode . '.pdf');
    }
}
