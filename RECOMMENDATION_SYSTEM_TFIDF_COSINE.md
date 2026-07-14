# Recommendation Based Library Management System

Title: Recommendation Based Library Management System Using TF-IDF and Cosine Similarity

Developed for: Sushma Godawari College Library Management System

## What Was Developed

A book recommendation system was added using core mathematical information retrieval methods:

- TF-IDF vectorization
- Cosine similarity
- Student reading profile generation
- Availability-aware ranking
- Fallback recommendations for students with no borrowing history

Main implementation file:

`app/Services/BookRecommendationService.php`

Student dashboard integration:

`resources/views/Frontend/student/dashboard.blade.php`

Controller integration:

`app/Http/Controllers/FrontendController.php`

## Data Used

The algorithm uses real library data from the database:

- Book title
- Author
- Publisher
- Description
- Remarks
- Source
- Edition
- Category
- Faculty or department
- Publication year
- Student issue and return history
- Current availability

## Core Mathematics

### 1. Term Frequency

Term frequency measures how important a word is inside one book document.

```text
TF(t, d) = count(t in d) / total terms in d
```

Where:

- `t` is a term or word
- `d` is a book document

### 2. Inverse Document Frequency

IDF reduces the importance of common words and increases the importance of rare subject words.

```text
IDF(t) = log((N + 1) / (DF(t) + 1)) + 1
```

Where:

- `N` is the total number of book documents
- `DF(t)` is the number of documents containing term `t`

### 3. TF-IDF Weight

The final word weight is:

```text
TF-IDF(t, d) = TF(t, d) * IDF(t)
```

This converts every book into a numerical vector.

### 4. Student Profile Vector

The student profile is built from books already borrowed or returned by the student.

```text
StudentProfile = average(TF-IDF vectors of borrowed books)
```

This represents the student's reading interest.

### 5. Cosine Similarity

Cosine similarity compares the student profile vector with every candidate book vector.

```text
cosine(A, B) = dot(A, B) / (||A|| * ||B||)
```

Where:

- `A` is the student profile vector
- `B` is a candidate book vector
- Higher score means stronger similarity

## Ranking Formula

The final recommendation score uses:

```text
final_score = cosine_similarity + availability_boost + freshness_boost
```

Current boosts:

- `+0.08` if the book is available
- `+0.04` if the book was added recently

The system excludes books the student has already borrowed.

## Accuracy Improvements Included

- Stop-word removal
- Text normalization
- Uses multiple book metadata fields, not only title
- Uses student borrowing history
- Removes already borrowed books from recommendation output
- Gives small priority to available books
- Gives small priority to recently added books
- Provides fallback results for new students

## How It Appears in the System

The student dashboard now shows a "Recommended Books" section with:

- Book title
- Author
- Available copies
- Recommendation reason
- Similarity score
- View link

## Future Accuracy Improvements

For even higher accuracy, the next improvements can be added:

- Student rating or feedback data
- Click history from book detail pages
- Fine-tuned subject keywords
- Collaborative filtering between similar students
- Hybrid model combining TF-IDF, category matching, and popularity
- Evaluation using precision@k and recall@k
