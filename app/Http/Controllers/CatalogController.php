<?php

namespace App\Http\Controllers;

use App\Support\Catalog;

class CatalogController extends Controller
{
    public function __construct(private Catalog $catalog)
    {
    }

    public function home()
    {
        return view('pages.home', [
            'series' => $this->catalog->series(),
            'books' => $this->catalog->books(),
        ]);
    }

    public function books()
    {
        return view('books.index', [
            'series' => $this->catalog->series(),
            'books' => $this->catalog->books(),
        ]);
    }

    public function book(string $slug)
    {
        $book = $this->catalog->book($slug) ?? abort(404);

        return view('books.show', [
            'book' => $book,
            'siblings' => $book['series'] ? $this->catalog->booksInSeries($book['series']) : collect(),
        ]);
    }

    public function series(string $slug)
    {
        $series = $this->catalog->oneSeries($slug) ?? abort(404);

        return view('series.show', [
            'series' => $series,
            'books' => $this->catalog->booksInSeries($series['key']),
        ]);
    }
}
