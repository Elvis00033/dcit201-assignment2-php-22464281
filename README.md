# DCIT201 Assignment 2 - PHP

**Full name:** Osei Elvis Owusu  
**Student ID:** 22464281  
**Public repository:** https://github.com/Elvis00033/dcit201-assignment2-php-22464281

## How to Run

Run each question from its folder:

```powershell
cd q1-encapsulation
php index.php

cd ..\q2-inheritance
php index.php

cd ..\q3-polymorphism
php index.php

cd ..\q4-abstraction
php index.php
```

## Question 1 Output

```text
Name: Osei Elvis Owusu
DCIT 201: added
MATH 101: added
Above 100: rejected
Duplicate course: rejected
Bad course code: rejected
Course count: 2
Average: 78.25
DCIT 201 grade: A
STAT 101 grade: N/A
Empty name rejected: Name cannot be empty.
$scores access rejected: Cannot access private property StudentRecord::$scores
$studentId change rejected: Cannot modify readonly property StudentRecord::$studentId
```

## Question 1 - In Your README

`private` prevents access to a property outside the declaring class, and it can still be changed internally by class methods. `readonly` prevents a property from being reassigned after it is initialized, but it does not make a property private: `readonly` may be combined with `public`. `$studentId` is public and readonly so users can read the immutable student identifier, but external code cannot change it. `$scores` is private because it must only be modified through `addScore()` and read through controlled methods, preventing callers from bypassing validation.

## Question 2 Output

```text
Fresh Milk (FD-001) - GHS 15.50 [Expires: 2025-12-31]
Jasmine Rice 5kg (FD-002) - GHS 120.00 [Expires: 2027-06-30]
Laptop (EL-001) - GHS 3,500.00 [Warranty: 24 months]
Campus Phone (SP-001) - GHS 1,800.00 [Warranty: 12 months] [Storage: 128GB]
Fresh Milk expired: yes
Jasmine Rice expired: no
Phone after 10% discount: Campus Phone (SP-001) - GHS 1,620.00 [Warranty: 12 months] [Storage: 128GB]
Phone is a SmartPhone: yes
Phone is a Product: yes
Parent class: ElectronicItem
```

## Question 2 - In Your README

`SmartPhone` can use `$this->name` because `name` is protected in `Product`, so it is accessible in `Product` and every subclass. It cannot use `$this->sku` because `sku` is private in `Product` and is accessible only inside `Product` itself. `SmartPhone` must use inherited public `getSku()` instead.

Trying to override `getSku()` in `FoodItem` produces this PHP error:

```text
Cannot override final method Product::getSku()
```

The error occurs because `getSku()` is declared `final` in `Product`. `final` prevents descendants from changing that method.

## Question 3 Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Mobile money phone number must be 10 digits starting with 0.
```

## Question 3 - In Your README

`checkout()` keeps the same code because it depends only on the `PaymentMethod` interface. PHP dispatches `getName()` and `getFee()` to the implementation used by each object, so mobile money, card, cash and bank transfer execute their own behavior even though `checkout()` does not check their classes.

To support a gift voucher, add a new class that implements `PaymentMethod` and defines `getName()` and `getFee()`. Then create that object and include it in the methods array. The `checkout()` function, interface contract and existing payment classes do not need to change.

## Question 4 Output

```text
CSV Export:
"Student ID","Name","Score"
"22464281","Osei Elvis Owusu","82.5"
"22464282","Ama Mensah","74"
"22464283","Kofi Asare","91"
Records: 3 | Generated on 2026-12-28

Markdown Export:
# Lab Scores
| Student ID | Name | Score |
| --- | --- | --- |
| 22464281 | Osei Elvis Owusu | 82.5 |
| 22464282 | Ama Mensah | 74 |
| 22464283 | Kofi Asare | 91 |
Records: 3 | Generated on 2026-12-28

Saved CSV: C:\Users\EL_VIS\Desktop\dcit201-assignment2-php-22464281\q4-abstraction\output\lab-scores.csv
Saved Markdown: C:\Users\EL_VIS\Desktop\dcit201-assignment2-php-22464281\q4-abstraction\output\lab-scores.md
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

## Question 4 - In Your README

`export()` is final so every exporter must follow the same header-row-footer workflow and cannot replace the export structure. `formatHeader()` and `formatRow()` are abstract because their formatting differs between CSV and Markdown.

- The `Exportable` interface defines the public methods required for a report exporter.
- `ReportExporter` supplies the common export algorithm, title/date state and timestamp footer behavior, while requiring subclasses to format headers and rows.
- `Timestampable` provides reusable date stamping through `stamp()`.

## AI Tool Statement

AI tools were used to explain object-oriented programming concepts and clarify PHP error messages. AI tools were not used to write the assignment code.
