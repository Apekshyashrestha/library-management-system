<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ItemCategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FineRuleController;
use App\Http\Controllers\DepartmentPolicyController;
use App\Http\Controllers\PatronFineRuleController;
use App\Http\Controllers\CirculationRuleController;
use App\Http\Controllers\CirculationLogController;
use App\Http\Controllers\StudentBookRequestController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\AdminManagementController;


use App\Http\Controllers\FrontendController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/




// ── Public home & contact ──────────────────────────────────────────────────
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

// show login page
Route::get('/admin', function () {
    return view('login.login');
})->name('admin.login.page');

// handle login
Route::post('/admin', [AdminAuthController::class, 'login'])
    ->name('admin.login');

/* ================= ADMIN DASHBOARD ================= */


Route::middleware('auth:admin')->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::get('/admin/manage-admins', [AdminManagementController::class, 'index'])->name('admin.manage-admins');
    Route::post('/admin/manage-admins', [AdminManagementController::class, 'store'])->name('admin.manage-admins.store');
    Route::put('/admin/manage-admins/{admin}/password', [AdminManagementController::class, 'updatePassword'])->name('admin.manage-admins.password');
    Route::put('/admin/manage-admins/{admin}/status', [AdminManagementController::class, 'updateStatus'])->name('admin.manage-admins.status');

    Route::resource('departments', DepartmentController::class);

    Route::get('/departments', [DepartmentController::class, 'index'])
        ->name('departments.index');

    Route::get('/parton/category', [DepartmentController::class, 'parton_category_index'])
        ->name('parton.category.index');

    Route::get('category/create', [DepartmentController::class, 'category_create'])->name('category.create');

    Route::post('category/create', [DepartmentController::class, 'category_store'])->name('category.store');

    Route::get('/category/{id}/edit', [DepartmentController::class, 'category_edit'])
        ->name('category.edit');

    Route::put('/category/{id}', [DepartmentController::class, 'category_update'])
        ->name('parton.category.update');

    Route::delete('/category/{id}', [DepartmentController::class, 'category_destroy'])
        ->name('category.destroy');

    /* ================= STUDENT ROUTES ================= */
Route::get('/students/ajax-search',[StudentController::class,'ajaxSearch'])
    ->name('students.ajaxSearch');
    Route::get('/student/index', [StudentController::class, 'index'])->name('student.index');
    Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');
    Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');
    Route::post('/student/bulk-status', [StudentController::class, 'bulkStatus'])->name('student.bulk-status');

    Route::get('/student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
    Route::put('/student/{id}', [StudentController::class, 'update'])->name('student.update');
    Route::delete('/student/{id}', [StudentController::class, 'destroy'])->name('student.destroy');


    /* ================= BOOK ROUTES (FULL CRUD) ================= */
    Route::get('/books/search/full', [BookController::class, 'ajaxFullSearch']);
Route::get('/books/search/ajax', [BookController::class, 'ajaxSearch']);
    Route::get('/book/index', [BookController::class, 'index'])->name('books.index');
    Route::get('/book/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/book/store', [BookController::class, 'store'])->name('books.store');

    Route::get('/book/{id}/edit', [BookController::class, 'edit'])->name('books.edit');


    Route::get('/book/{id}/view', [BookController::class, 'view'])->name('books.view');
    Route::put('/book/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('books.destroy');


    // this is rote for book items


    Route::get('/books/{id}/item', [BookController::class, 'item_index'])->name('items.view.create');

    Route::put('book/item/{id}/store', [BookController::class, 'item_store'])->name('item.store');

    /* ================= ISSUE ROUTES ================= */

    Route::get('/issue', [IssueController::class, 'index'])->name('issue.index');

    Route::get('/issue/show', [IssueController::class, 'show'])->name('issue.show');

    Route::get('/issue/store', [IssueController::class, 'store'])->name('issue.store');

    Route::get('/issue/fines', [IssueController::class, 'fines'])->name('issue.fines');

    // Return workflow (Professional version)
    Route::get('/issue/return/{id}', [IssueController::class, 'returnPage'])
        ->name('issue.return.page');

    Route::get('/issue/return', [IssueController::class, 'returnBook'])
        ->name('issue.return');

    Route::post('/issue/{issue}/pay-fine', [IssueController::class, 'payFine'])
        ->name('issue.pay-fine');

    /* ================= CIRCULATION RULE ROUTES ================= */

    Route::redirect('/fine-rules', '/circulation-rules')->name('fine-rules.index');
    Route::redirect('/department-policies', '/circulation-rules')->name('department-policies.index');
    Route::redirect('/patron-fine-rules', '/circulation-rules')->name('patron-fine-rules.index');

    Route::get('/circulation-rules', [CirculationRuleController::class, 'index'])->name('circulation-rules.index');
    Route::post('/circulation-rules', [CirculationRuleController::class, 'store'])->name('circulation-rules.store');
    Route::put('/circulation-rules/{circulationRule}', [CirculationRuleController::class, 'update'])->name('circulation-rules.update');
    Route::delete('/circulation-rules/{circulationRule}', [CirculationRuleController::class, 'destroy'])->name('circulation-rules.destroy');

    Route::get('/circulation-logs', [CirculationLogController::class, 'index'])->name('circulation-logs.index');

    Route::get('/book-requests', [StudentBookRequestController::class, 'adminIndex'])->name('book-requests.index');
    Route::put('/book-requests/{bookRequest}', [StudentBookRequestController::class, 'updateStatus'])->name('book-requests.update-status');

    /* ================= AUTH ================= */


    Route::get('/books/create', [BookController::class, 'create'])
        ->name('books.view.create');

    /* ================= TEST ================= */

    Route::get('/test', function () {
        return view('test');
    });
    Route::get('item/category', [ItemCategoryController::class, 'category_index'])
        ->name('item.category.index');

    Route::get('item/category/create', [ItemCategoryController::class, 'create'])
        ->name('item.category.create');

    Route::put('item/category/update/{id}', [ItemCategoryController::class, 'update'])
        ->name('item.category.update');

    Route::get('item/category/edit/{id}', [ItemCategoryController::class, 'edit'])
        ->name('item.category.edit');

    Route::post('item/category/store', [ItemCategoryController::class, 'store'])
        ->name('item.category.store');

    Route::delete('item/category/{id}', [ItemCategoryController::class, 'destroy'])
        ->name('item.category.destroy');



    Route::post(
        '/notification/read/{id}',
        [NotificationController::class, 'markRead']
    );

    Route::post(
        '/notification/read-all',
        [NotificationController::class, 'markAll']
    );

    Route::get(
        'all/admin/dashboard',
        [DashboardController::class, 'index']
    )->name('admin.dashboard.all');



    Route::post('/student/import', [StudentController::class, 'importStudents'])
        ->name('student.import');
    Route::get('/student/import', [StudentController::class, 'importPage'])
        ->name('student.import.page');
    Route::get('/student/import/template', [StudentController::class, 'downloadTemplate'])
        ->name('student.import.template');



    // delete book items
    Route::delete('/items/{id}', [BookController::class, 'deleteItem'])->name('items.destroy');
    Route::post('/items/mark-printed', [BookController::class, 'markItemsPrinted'])->name('items.mark-printed');

    // ── Notices ────────────────────────────────────────────────────────────
    Route::get('/admin/notices',                  [NoticeController::class, 'index'])->name('notices.index');
    Route::get('/admin/notices/create',           [NoticeController::class, 'create'])->name('notices.create');
    Route::post('/admin/notices',                 [NoticeController::class, 'store'])->name('notices.store');
    Route::patch('/admin/notices/{id}/toggle',    [NoticeController::class, 'toggle'])->name('notices.toggle');
    Route::patch('/admin/notices/{id}/banner',    [NoticeController::class, 'toggleBanner'])->name('notices.banner');
    Route::post('/admin/notices/{id}/send',       [NoticeController::class, 'sendToStudents'])->name('notices.send');
    Route::delete('/admin/notices/{id}',          [NoticeController::class, 'destroy'])->name('notices.destroy');
});




// ── Student auth ───────────────────────────────────────────────────────────

// login page
Route::get('/login', [FrontendController::class, 'loginPage'])
    ->name('student.login');

// login submit
Route::post('/login', [FrontendController::class, 'login'])
    ->name('login');

// student pages




Route::middleware('student.auth')->group(function () {
    Route::get('/books-ajax-search', [BookController::class, 'ajaxSearch'])->name('books.ajaxSearch');
    Route::get('/student/book-availability-search', [FrontendController::class, 'availabilitySearch'])
        ->name('student.book-availability-search');
    Route::get('/student/books/{book}', [FrontendController::class, 'bookDetail'])
        ->name('student.books.show');


    Route::get(
        '/student/dashboard',
        [FrontendController::class, 'student_dashboard']
    )->name('student.dashboard');

    Route::get(
        '/student/my-books',
        [FrontendController::class, 'mybook']
    )->name('student.my-books');

    Route::get(
        '/student/notifications',
        [NotificationController::class, 'index']
    )->name('student.notifications');

    Route::get(
        '/student/request-books',
        [FrontendController::class, 'requestBook']
    )->name('student.request-books');
    Route::post('/student/request-books', [StudentBookRequestController::class, 'store'])
        ->name('student.request.store');

    Route::get('/student/change-password', [FrontendController::class, 'changePassword'])
        ->name('student.change-password');
    Route::post('/student/change-password', [FrontendController::class, 'updatePassword'])
        ->name('student.change-password.update');
    Route::post('/student/logout', [FrontendController::class, 'logout'])
        ->name('student.logout');

    Route::post('/notification/read/{id}', [NotificationController::class, 'markRead']);
    Route::post('/notification/read-all', [NotificationController::class, 'markAll']);
});


// AJAX search for student portal
