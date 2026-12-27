# DCIT201 Assignment 2 - PHP

- **Full name:** Osei Elvis Owusu
- **Student ID:** 22464281
- **Public repository:** https://github.com/Elvis00033/dcit201-assignment2-php-22464281

## AI use

I used an AI coding assistant to explain PHP requirements and help generate and organize the implementation and test programs.

## How to run

Run each question from the repository root:

```powershell
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 output

```text
Name: Osei Elvis Owusu
Student ID: 22464281
DCIT 201 added: yes
DCIT 202 added: yes
Above 100 rejected: yes
Duplicate rejected: yes
Bad course code rejected: yes
Course count: 2
Average: 75.25
DCIT 201 grade: A
DCIT 202 grade: C+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores rejected: Cannot access private property StudentRecord::$scores
Student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
Invalid student ID rejected: Student ID must be exactly 8 digits.
```

## Question 2 output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2025-12-31
Fresh Milk (FD-002) - GHS 18.50 | Expiry: 2027-06-30
Laptop (EL-001) - GHS 3,500.00 | Warranty: 24 months
Galaxy A54 (PH-001) - GHS 2,800.00 | Warranty: 12 months | Storage: 256GB
Jasmine Rice expired: yes
Fresh Milk expired: no
Phone after 10% discount: Galaxy A54 (PH-001) - GHS 2,520.00 | Warranty: 12 months | Storage: 256GB
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
```

## Question 3 output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 0366 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Ghana Commercial Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits starting with 0.
```

## Question 4 output

```text
CSV export:
Student,Course,Score,Grade
Osei Elvis Owusu,DCIT 201,82.5,A
Ama Mensah,DCIT 201,68,C+
Kwame Boateng,DCIT 201,55,D+
3 records | Generated on 2026-12-27

Markdown export:
# Lab Scores
| Student | Course | Score | Grade |
| --- | --- | --- | --- |
| Osei Elvis Owusu | DCIT 201 | 82.5 | A |
| Ama Mensah | DCIT 201 | 68 | C+ |
| Kwame Boateng | DCIT 201 | 55 | D+ |

3 records | Generated on 2026-12-27

Saved CSV: C:\Users\EL_VIS\Desktop\dcit201-assignment2-php-22464281\q4-abstraction\output\lab-scores.csv
Saved Markdown: C:\Users\EL_VIS\Desktop\dcit201-assignment2-php-22464281\q4-abstraction\output\lab-scores.md
Abstract ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

## Question 1: In your README

`private` limits access to a property to the class that declares it. `readonly` prevents a property from being reassigned after it has been initialized, and it does not by itself make a property private or public. `$studentId` is public and readonly so users can read it directly but cannot change it. `$scores` is private so only `StudentRecord` methods can read or modify the score map.

## Question 2: In your README

`SmartPhone` can use `$this->name` because `name` is protected in `Product`, so it is accessible to `Product` and its subclasses. It cannot use `$this->sku` because `sku` is private in `Product` and private members are accessible only inside `Product`. `SmartPhone` can use the public `getSku()` method to obtain the SKU.

An attempted override would look like:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return "FOOD-" . parent::getSku();
    }
}
```

PHP reports:

```text
Cannot override final method Product::getSku()
```

The `final` modifier prevents every subclass from replacing or redefining `getSku()`.

## Question 3: In your README

`checkout()` calls `getName()` and `getFee()` through the `PaymentMethod` interface. PHP dispatches each call to the implementation used by the actual object, so the same function code produces different names and fees for mobile money, card, cash, or bank transfer without class checks.

To support a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. `checkout()` and the existing payment classes would not need to change.

## Question 4: In your README

`export()` is `final` because the overall export sequence is part of the base workflow and should not vary: obtain the header, format every row, and append the footer. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown require different formatting rules, so each subclass must supply those implementation details.
