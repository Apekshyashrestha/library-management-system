<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Issue;
use Illuminate\Support\Collection;

class BookRecommendationService
{
    /**
     * Recommend books using TF-IDF vectors and cosine similarity.
     *
     * Core mathematics:
     * tf(t,d) = count(t in d) / total terms in d
     * idf(t) = log((N + 1) / (df(t) + 1)) + 1
     * tfidf(t,d) = tf(t,d) * idf(t)
     * cosine(A,B) = dot(A,B) / (||A|| * ||B||)
     */
    public function recommendForStudent(int $studentId, int $limit = 6): Collection
    {
        $books = Book::with(['category', 'faculty'])->get();

        if ($books->isEmpty()) {
            return collect();
        }

        $borrowedBookIds = $this->borrowedBookIds($studentId);
        $documents = $books->mapWithKeys(fn (Book $book) => [
            $book->id => $this->tokens($this->bookText($book)),
        ]);

        $idf = $this->inverseDocumentFrequency($documents);
        $bookVectors = $documents->map(fn (array $tokens) => $this->tfidfVector($tokens, $idf));
        $profileVector = $this->studentProfileVector($borrowedBookIds, $bookVectors, $books);

        if (empty($profileVector)) {
            return $this->fallbackRecommendations($books, $limit);
        }

        return $books
            ->reject(fn (Book $book) => $borrowedBookIds->contains($book->id))
            ->map(function (Book $book) use ($bookVectors, $profileVector) {
                $contentScore = $this->cosineSimilarity($profileVector, $bookVectors[$book->id] ?? []);
                $availabilityBoost = $book->available_copies > 0 ? 0.08 : 0.0;
                $freshnessBoost = $book->created_at && $book->created_at->gt(now()->subDays(90)) ? 0.04 : 0.0;

                $book->recommendation_score = round($contentScore + $availabilityBoost + $freshnessBoost, 4);
                $book->recommendation_reason = $this->reason($book, $contentScore, $availabilityBoost);

                return $book;
            })
            ->filter(fn (Book $book) => $book->recommendation_score > 0)
            ->sortByDesc('recommendation_score')
            ->take($limit)
            ->values();
    }

    private function borrowedBookIds(int $studentId): Collection
    {
        return Issue::with('book')
            ->where('student_id', $studentId)
            ->get()
            ->pluck('book.book_id')
            ->filter()
            ->unique()
            ->values();
    }

    private function studentProfileVector(Collection $borrowedBookIds, Collection $bookVectors, Collection $books): array
    {
        if ($borrowedBookIds->isEmpty()) {
            return [];
        }

        $profile = [];
        $borrowed = $books->whereIn('id', $borrowedBookIds);

        foreach ($borrowed as $book) {
            $weight = $book->available_copies > 0 ? 1.0 : 0.9;

            foreach (($bookVectors[$book->id] ?? []) as $term => $value) {
                $profile[$term] = ($profile[$term] ?? 0) + ($value * $weight);
            }
        }

        $count = max($borrowed->count(), 1);
        foreach ($profile as $term => $value) {
            $profile[$term] = $value / $count;
        }

        return $profile;
    }

    private function fallbackRecommendations(Collection $books, int $limit): Collection
    {
        return $books
            ->sortByDesc(function (Book $book) {
                $createdScore = $book->created_at ? $book->created_at->timestamp : 0;

                return ($book->available_copies * 10000000000) + $createdScore;
            })
            ->take($limit)
            ->values()
            ->map(function (Book $book) {
                $book->recommendation_score = $book->available_copies > 0 ? 0.08 : 0.01;
                $book->recommendation_reason = 'Popular available library item';

                return $book;
            });
    }

    private function bookText(Book $book): string
    {
        return implode(' ', array_filter([
            $book->title,
            $book->author,
            $book->publisher,
            $book->description,
            $book->remarks,
            $book->source,
            $book->edition,
            $book->category?->name,
            $book->faculty?->name,
            $book->publication_year,
        ]));
    }

    private function tokens(string $text): array
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', ' ', $text) ?? '';
        $words = preg_split('/\s+/', trim($text)) ?: [];

        $stopWords = array_flip([
            'a', 'an', 'and', 'are', 'as', 'at', 'be', 'by', 'for', 'from', 'in',
            'is', 'it', 'of', 'on', 'or', 'that', 'the', 'this', 'to', 'with',
            'book', 'books', 'edition', 'volume', 'part',
        ]);

        return array_values(array_filter($words, function (string $word) use ($stopWords) {
            return strlen($word) > 2 && !isset($stopWords[$word]);
        }));
    }

    private function inverseDocumentFrequency(Collection $documents): array
    {
        $documentCount = max($documents->count(), 1);
        $documentFrequency = [];

        foreach ($documents as $tokens) {
            foreach (array_unique($tokens) as $token) {
                $documentFrequency[$token] = ($documentFrequency[$token] ?? 0) + 1;
            }
        }

        $idf = [];
        foreach ($documentFrequency as $term => $frequency) {
            $idf[$term] = log(($documentCount + 1) / ($frequency + 1)) + 1;
        }

        return $idf;
    }

    private function tfidfVector(array $tokens, array $idf): array
    {
        if (empty($tokens)) {
            return [];
        }

        $termCounts = array_count_values($tokens);
        $totalTerms = count($tokens);
        $vector = [];

        foreach ($termCounts as $term => $count) {
            $tf = $count / $totalTerms;
            $vector[$term] = $tf * ($idf[$term] ?? 0);
        }

        return $vector;
    }

    private function cosineSimilarity(array $a, array $b): float
    {
        if (empty($a) || empty($b)) {
            return 0.0;
        }

        $dot = 0.0;
        foreach ($a as $term => $weight) {
            $dot += $weight * ($b[$term] ?? 0);
        }

        $normA = sqrt(array_sum(array_map(fn ($value) => $value * $value, $a)));
        $normB = sqrt(array_sum(array_map(fn ($value) => $value * $value, $b)));

        if ($normA == 0.0 || $normB == 0.0) {
            return 0.0;
        }

        return $dot / ($normA * $normB);
    }

    private function reason(Book $book, float $contentScore, float $availabilityBoost): string
    {
        if ($contentScore > 0.25) {
            return 'Strong match with your previous reading history';
        }

        if ($contentScore > 0.1) {
            return 'Similar subject, author, or category';
        }

        if ($availabilityBoost > 0) {
            return 'Available now in the library';
        }

        return 'Relevant library item';
    }
}
