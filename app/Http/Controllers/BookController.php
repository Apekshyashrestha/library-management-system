<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BooksItem;
use App\Models\Category;
use App\Models\Department;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use ResourceBundle;

class BookController extends Controller
{
public function ajaxFullSearch(Request $request)
{
    $query = $request->get('query');

    if (!$query) return response()->json([]);

    $books = Book::with(['items' => function($q) use ($query) {
                $q->where('barcode', 'LIKE', "%$query%")->select('book_id','barcode');
            }])
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%$query%")
                  ->orWhere('author', 'LIKE', "%$query%")
                  ->orWhere('isbn', 'LIKE', "%$query%")
                  ->orWhereHas('items', function($q2) use ($query) {
                      $q2->where('barcode', 'LIKE', "%$query%");
                  });
            })
            ->limit(10)
            ->get(['id','title','author','isbn']);

    // Attach the matched barcode (if search was by barcode)
    return response()->json(
        $books->map(function($book) {
            return [
                'id'             => $book->id,
                'title'          => $book->title,
                'author'         => $book->author,
                'isbn'           => $book->isbn,
'matched_barcode' => $book->items->first() ? $book->items->first()->barcode : null,
            ];
        })
    );
}
public function ajaxSearch(Request $request)
{
    $query = $request->get('query');
    $field = $request->get('field');

    if (!$query || !$field) return response()->json([]);

    if ($field === 'title') {
        return response()->json(
            Book::where('title', 'LIKE', "%$query%")
                ->select('title')
                ->distinct()
                ->limit(8)
                ->pluck('title')
        );
    }

    if ($field === 'author') {
        return response()->json(
            Book::where('author', 'LIKE', "%$query%")
                ->select('author')
                ->distinct()
                ->limit(8)
                ->pluck('author')
        );
    }

    if ($field === 'publisher') {
        return response()->json(
            Book::where('publisher', 'LIKE', "%$query%")
                ->select('publisher')
                ->distinct()
                ->limit(8)
                ->pluck('publisher')
        );
    }

    return response()->json([]);
}
    /* ================= INDEX (SEARCH ENABLED) ================= */
    public function index(Request $request)
    {
        $search = $request->search;

        $query_builder = Book::with('items')
            ->withCount([
                'items',
                'items as available_items_count' => function ($query) {
                    $query->whereDoesntHave('issue', function ($q) {
                        $q->where('status', 'issued');
                    });
                },
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%$search%")
                      ->orWhere('author', 'like', "%$search%")
                      ->orWhere('isbn', 'like', "%$search%")
                      ->orWhere('publisher', 'like', "%$search%")
                      ->orWhereHas('items', function ($q2) use ($search) {
                          $q2->where('barcode', 'like', "%$search%");
                      });
                });
            })
            ->latest();

        // Paginate on normal load; get all when searching (AJAX)
        $books = $search ? $query_builder->get() : $query_builder->paginate(25)->withQueryString();

        return view('books.index', compact('books', 'search'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        $department = Department::all();
        $categories = Department::all();
        $item_categories = ItemCategory::all();
        $max_acc_no = BooksItem::max('barcode') ?? 0;



    
        if ($max_acc_no) {
            $next_acc_no = $max_acc_no + 1;
        } else {
            $next_acc_no = 100001; // start from 100001 if no records exist
        }



        return view('books.create', compact('categories', 'next_acc_no', 'department', 'item_categories'));
    }

    /* ================= STORE ================= */
public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string',
        'author' => 'required|string',
        'isbn' => 'required|string|unique:books',
        'faculty_id' => 'required|integer',
        'category_id' => 'required|integer',
        'publisher' => 'required|string',
        'publication_year' => 'required|digits:4|integer',
        'total_copies' => 'required|integer|min:1',
        'acc_no_start' => 'required|integer',
        'acc_no_end' => 'required|integer|gte:acc_no_start',
    ]);

    $book = Book::create($request->only([
        'title','author','isbn','category_id','faculty_id',
        'publisher','publication_year','edition','total_copies',
        'price','pages','description','source','remarks','condition'
    ]) + [
        'accnofrom' => $request->acc_no_start,
        'accnoto' => $request->acc_no_end,
    ]);

    $items = [];

    for ($i = $request->acc_no_start; $i <= $request->acc_no_end; $i++) {
        $items[] = [
            'book_id' => $book->id,
            'barcode' => $i,
        ];
    }

    BooksItem::insertOrIgnore($items);

    return redirect()->route('books.index')->with('success', 'Book added successfully!');
}
        public function view($id)
    {
        $book = Book::findOrFail($id);

        $items = $book->items()
            ->with(['issue.student'])
            ->paginate(10);

        $totalCopies     = $book->items()->count();
        $issuedCopies    = $book->items()->whereHas('issue', fn($q) => $q->where('status', 'issued'))->count();
        $availableCopies = $totalCopies - $issuedCopies;

        $max_acc_no  = BooksItem::orderByRaw('CAST(barcode AS UNSIGNED) DESC')->value('barcode') ?? 0;
        $next_acc_no = $max_acc_no + 1;

        return view('books.view', compact('book', 'items', 'next_acc_no', 'totalCopies', 'issuedCopies', 'availableCopies'));
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $book = Book::findOrFail($id);

        $item_categories = ItemCategory::all();
        $categories=Department::all();

        return view('books.edit', compact('book', 'item_categories', 'categories'));
    }










    /* ================= UPDATE ================= */
public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);

    $request->validate([
        'title' => 'required|string',
        'author' => 'required|string',
        'isbn' => 'required|string|unique:books,isbn,' . $book->id,
        'category_id' => 'required',
        'faculty_id' => 'required',
        'publisher' => 'required|string',
        'publication_year' => 'required|digits:4|integer',
        'total_copies' => 'required|integer|min:1',
    ]);

    $book->update([
        'title' => $request->title,
        'author' => $request->author,
        'isbn' => $request->isbn,
        'category_id' => $request->category_id,
        'faculty_id' => $request->faculty_id,
        'publisher' => $request->publisher,
        'publication_year' => $request->publication_year,
        'edition' => $request->edition,
        'total_copies' => $request->total_copies,
        'price' => $request->price,
        'pages' => $request->pages,
        'description' => $request->description,
        'source' => $request->source,
        'remarks' => $request->remarks,
        'condition' => $request->condition,
    ]);

    return redirect()->route('books.index')->with('success', 'Book updated successfully!');
}

    /* ================= DELETE ================= */
 /* ================= DELETE ================= */
public function destroy($id)
{
    $book = Book::findOrFail($id);

    // Check if the book has any items
    if ($book->items()->exists()) {
        return redirect()
            ->route('books.index')
            ->with('error', 'Cannot delete this book because it has items!');
    }

    $book->delete();

    return redirect()
        ->route('books.index')
        ->with('success', 'Book deleted successfully!');
}




    // This is for books Item functions

    public function item_index($id)
    {
        $book = Book::findOrFail($id);
        return view('books_item.create', compact('book'));
    }

    public function item_store(Request $request, $id)
    {
        $request->validate([
            'acc_no_start' => ['required', 'integer', 'min:1'],
            'acc_no_end' => ['required', 'integer', 'gte:acc_no_start'],
        ]);

        $items = [];
        for ($i = $request->acc_no_start; $i <= $request->acc_no_end; $i++) {
            $items[] = [
                'book_id' => $id,
                'barcode' => $i,

            ];
        }

        try {
            $inserted = BooksItem::insertOrIgnore($items);
            $requestedCount = count($items);

            if ($inserted === 0) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'No items were added. The barcode range may already exist.');
            }

            return redirect()
                ->back()
                ->with('success', $inserted . ' item(s) added successfully out of ' . $requestedCount . ' requested.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to add items. Please try again.');
        }

    }


public function deleteItem($id)
{
    $item = BooksItem::with('issue.student')->findOrFail($id);

    // ❌ If issued → block + detailed message
    if ($item->issue && $item->issue->status === 'issued') {

        $student = $item->issue->student;

        return back()->with('error',
            "Cannot delete!\n" .
            "Issued to: {$student->name} ({$student->roll_no})\n" .
            "Contact: {$student->phone}\n" .
            "Issued At: {$item->issue->issued_at}\n" .
            "Due Date: {$item->issue->due_date}"
        );
    }

    $barcode = $item->barcode;

    $item->delete();

    return back()->with('success', "Item (Barcode: $barcode) deleted successfully!");
}

public function markItemsPrinted(Request $request)
{
    $validated = $request->validate([
        'barcodes' => ['required', 'array', 'min:1'],
        'barcodes.*' => ['required', 'string'],
    ]);

    $printedAt = now();
    $updated = BooksItem::whereIn('barcode', $validated['barcodes'])
        ->update(['last_printed_at' => $printedAt]);

    return response()->json([
        'success' => true,
        'updated' => $updated,
        'printed_at' => $printedAt->timezone('Asia/Kathmandu')->format('d M Y, h:i A'),
    ]);
}
}
