<?php

namespace App\Services;

use App\Models\Book;
use App\Models\CirculationRule;
use App\Models\Issue;
use App\Models\Student;
use Carbon\Carbon;

class CirculationRuleService
{
    public const DEFAULT_MAX_ITEMS = 3;
    public const DEFAULT_ISSUE_DAYS = 180;
    public const DEFAULT_FINE_PER_DAY = 5;

    public function resolve(Student $student, Book $book): array
    {
        $rule = $this->bestRule($student, $book);

        return [
            'max_items' => (int) ($rule?->max_items ?? self::DEFAULT_MAX_ITEMS),
            'issue_days' => (int) ($rule?->issue_days ?? self::DEFAULT_ISSUE_DAYS),
            'fine_per_day' => (int) ($rule?->fine_per_day ?? self::DEFAULT_FINE_PER_DAY),
            'item_category_id' => $rule?->item_category_id,
        ];
    }

    public function allocationViolation(Student $student, Book $book): ?string
    {
        $rules = $this->applicableRules($student, $book);

        if ($rules->isEmpty()) {
            return null;
        }

        foreach ($rules as $rule) {
            $activeItems = Issue::where('student_id', $student->id)
                ->where('status', 'issued')
                ->when($rule->item_category_id, function ($query) use ($rule) {
                    $query->whereHas('book.book', function ($bookQuery) use ($rule) {
                        $bookQuery->where('category_id', $rule->item_category_id);
                    });
                })
                ->count();

            if ($activeItems >= $rule->max_items) {
                $scope = $rule->itemCategory
                    ? $rule->itemCategory->name . ' item(s)'
                    : 'item(s)';

                return 'Student already has maximum ' . $rule->max_items . ' ' . $scope . ' issued for this rule.';
            }
        }

        return null;
    }

    public function calculateFine(Issue $issue): array
    {
        if (!$issue->relationLoaded('book')) {
            $issue->load('book.book', 'student');
        }

        if (!$issue->due_date || Carbon::parse($issue->due_date)->isFuture()) {
            return ['days_late' => 0, 'fine_per_day' => 0, 'amount' => 0];
        }

        $returnedOrToday = $issue->returned_at ? Carbon::parse($issue->returned_at) : now();
        $daysLate = Carbon::parse($issue->due_date)->diffInDays($returnedOrToday);
        $book = $issue->book->book;
        $rules = $this->resolve($issue->student, $book);

        return [
            'days_late' => $daysLate,
            'fine_per_day' => $rules['fine_per_day'],
            'amount' => $daysLate * $rules['fine_per_day'],
        ];
    }

    public function hasUnpaidFine(Student $student): bool
    {
        return Issue::with('student', 'book.book')
            ->where('student_id', $student->id)
            ->where(function ($query) {
                $query->where('fine', '>', 0)
                    ->orWhere(function ($overdue) {
                        $overdue->where('status', 'issued')
                            ->whereDate('due_date', '<', now()->toDateString());
                    });
            })
            ->get()
            ->contains(function (Issue $issue) {
                $fine = $this->calculateFine($issue);

                return $fine['amount'] > 0
                    && (!$issue->fine_paid_at || $issue->fine < $fine['amount']);
            });
    }

    private function bestRule(Student $student, Book $book): ?CirculationRule
    {
        return $this->applicableRules($student, $book)->first();
    }

    private function applicableRules(Student $student, Book $book)
    {
        return CirculationRule::with('itemCategory')
            ->where(function ($query) use ($student) {
                $query->whereNull('department_id')
                    ->orWhere('department_id', $student->faculty_id);
            })
            ->where(function ($query) use ($student) {
                $query->whereNull('patron_category_id')
                    ->orWhere('patron_category_id', $student->category_id);
            })
            ->where(function ($query) use ($book) {
                $query->whereNull('item_category_id')
                    ->orWhere('item_category_id', $book->category_id);
            })
            ->get()
            ->sortByDesc(function (CirculationRule $rule) {
                return collect([
                    $rule->department_id,
                    $rule->patron_category_id,
                    $rule->item_category_id,
                ])->filter()->count();
            })
            ->values();
    }

}
