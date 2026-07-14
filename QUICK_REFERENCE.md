# Fine Rule System - Quick Reference

## 🎯 In 30 Seconds
- Admins can set different fine rates per book category
- When books are returned late, system calculates fine automatically
- Fine = (days late) × (fine rate for that category)

## 📍 Where to Find It
- **Admin Dashboard** → Click "Manage Fine Rules" (Step 4)
- **Direct URL**: `/fine-rules`
- **Route Name**: `fine-rules.index`

## 🔧 Quick Commands

```bash
# Setup (one-time)
php artisan migrate

# Optional: Add sample rules
php artisan db:seed --class=FineRuleSeeder

# Clear database (if needed)
php artisan migrate:rollback
```

## 📋 Admin Tasks

### Create a Rule
1. Go to `/fine-rules`
2. Select category (Reference, Fiction, Science, etc.)
3. Enter fine amount (e.g., 10)
4. Add description (optional)
5. Click "Create Fine Rule"

### Edit a Rule
1. Find rule in table
2. Click "Edit" button
3. Update amount
4. Click "Update"

### Delete a Rule
1. Find rule in table
2. Click "Delete" button
3. Confirm deletion

## 💾 Database Table

**fine_rules**
| Column | Type | Purpose |
|--------|------|---------|
| id | BIGINT | Primary key |
| category_id | BIGINT | Which category (unique) |
| fine_per_day | INT | Rs per day |
| description | TEXT | Optional notes |
| created_at | TIMESTAMP | When created |
| updated_at | TIMESTAMP | When updated |

## 🔄 How Fines Are Calculated

```
1. Student returns book late
2. System checks: return_date > due_date?
3. Calculate: days_late = return_date - due_date
4. Lookup: SELECT fine_per_day FROM fine_rules WHERE category_id = ?
5. Calculate: total_fine = days_late × fine_per_day
6. Save: INSERT/UPDATE issues.fine = total_fine
7. Notify: Send notification to student
```

## 📊 Example Scenario

**Setup:**
- Reference Books category → Fine Rule: 15 Rs/day
- Fiction category → Fine Rule: 5 Rs/day

**Scenario 1:**
- Book: "Advanced Physics" (Reference category)
- Due Date: Jan 1
- Return Date: Jan 4 (3 days late)
- Fine: 3 × 15 = **45 Rs**

**Scenario 2:**
- Book: "Harry Potter" (Fiction category)
- Due Date: Jan 1
- Return Date: Jan 4 (3 days late)
- Fine: 3 × 5 = **15 Rs**

## ⚙️ Default Behavior

- **If no rule exists for a category**: Fine = 5 Rs/day (default fallback)
- **If rule is deleted**: Old fines remain unchanged, new books use default
- **Unique constraint**: Only one rule per category

## 🎨 UI Elements

### Fine Rules Page Features
- ✅ Create form at top
- ✅ Table with all rules
- ✅ Edit button (inline modal)
- ✅ Delete button (with confirmation)
- ✅ Pagination (10 per page)
- ✅ Success/error messages
- ✅ Mobile responsive

### Dashboard Integration
- New card: "Manage Fine Rules"
- Position: Step 4 (between Issue Books & Reports)
- Icon: Settings/Rules
- Action: "Fine Rules" button

## 📱 Routes

```php
GET    /fine-rules              → List all rules + create form
POST   /fine-rules              → Create new rule
PUT    /fine-rules/{id}         → Update rule
DELETE /fine-rules/{id}         → Delete rule
```

## 🔐 Authentication
- **Required**: Admin login (`auth:admin` middleware)
- **Public**: Not accessible to students or guests

## 📝 Validation Rules

```php
category_id:
  - Required
  - Must exist in item_categories
  - Must be unique (only one rule per category)

fine_per_day:
  - Required
  - Must be integer
  - Minimum value: 1

description:
  - Optional
  - Maximum 255 characters
```

## 🎓 Real-World Usage

### Library A (Academic Institution)
- Textbooks: 25 Rs/day (expensive, high fine)
- Reference: 20 Rs/day (important)
- Fiction: 5 Rs/day (for leisure)
- Magazines: 2 Rs/day (disposable)

### Library B (Public Library)
- All categories: 10 Rs/day (flat rate via rule)

### Library C (Research Center)
- Premium Research: 50 Rs/day
- Regular: 15 Rs/day
- Newspapers: Free (0 Rs/day if allowed)

## 🐛 Common Issues & Fixes

| Issue | Fix |
|-------|-----|
| Can't select category | Create categories first in Item Categories |
| Fine not calculating | Ensure due_date is in past, rule exists for category |
| Duplicate category error | Rule already exists; edit instead of creating |
| Migration fails | Run `php artisan migrate:rollback` first |
| Default 5 Rs showing | Create rule for that category |

## 📞 Files Modified

```
NEW:
  app/Models/FineRule.php
  app/Http/Controllers/FineRuleController.php
  database/migrations/2026_04_24_000001_create_fine_rules_table.php
  database/seeders/FineRuleSeeder.php
  resources/views/finerule/index.blade.php

UPDATED:
  app/Models/Issue.php
  app/Http/Controllers/IssueController.php
  routes/web.php
  resources/views/admin/dashboard.blade.php
```

## 🚀 Next Steps
1. Run: `php artisan migrate`
2. Go to: `/fine-rules`
3. Create rule for each book category
4. Test by returning book late
5. Verify fine is calculated

---
**Quick Reference v1.0** | Apr 24, 2026
