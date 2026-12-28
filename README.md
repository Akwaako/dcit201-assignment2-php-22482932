# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Anastasia Akwaako Sakyi  
**Student ID:** 22482932  
**Repository:** https://github.com/Akwaako/dcit201-assignment2-php-22482932

## Question 1: Encapsulation

### How to run

```
cd q1-encapsulation
php index.php
```

### Output

```
Name: Ama Mensah
Average with no scores: 0
DCIT 201 = 85: added
MATH 121 = 72: added
STAT 111 = 64: added
UGRC 110 = 105: rejected
UGRC 110 = -5: rejected
DCIT 201 again: rejected
dcit201 = 70: rejected
Score for DCIT 201: 85
Courses: 3
Average: 73.67
Grade for DCIT 201: A
Grade for MATH 121: B
Grade for STAT 111: C
Grade for UGRC 110: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Answers

**private** controls who can use a property: only code inside the class. The value can still be changed by the class itself.

**readonly** controls changing: the value is set once and can never be changed again. It does not hide the value.

`$studentId` is **public readonly** because other code may need to read the ID, but nothing should change it. `$scores` is **private** because the class itself must add to it, and outside code must go through `addScore()`, which checks each score.

## Question 2: Inheritance

### How to run

```
cd q2-inheritance
php index.php
```

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-30
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Tecno Spark (PH-001) - GHS 1500.00, warranty 12 months, 128 GB
FD-001 expired on 2026-12-28? No
FD-002 expired on 2026-12-28? Yes
After 10% discount: Tecno Spark (PH-001) - GHS 1350.00, warranty 12 months, 128 GB
New price: 1350
Phone instanceof Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers

`$name` is **protected**, so subclasses, including SmartPhone, can use it. `$sku` is **private**, so only code inside Product can use it. SmartPhone gets it through `getSku()`.

**Error when FoodItem overrides getSku()**

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 25
```

`getSku()` is declared `final` in Product, so no subclass may override it.

## Question 3: Polymorphism

### How to run

```
cd q3-polymorphism
php index.php
```

### Output

```
Amount: GHS 200.00 | MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ****1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Answers

`checkout()` accepts any `PaymentMethod` and calls `getName()` and `getFee()`. PHP runs the version belonging to the object actually passed in, so the result differs although `checkout()` never changes.

To support a gift voucher, I would add a class such as `GiftVoucher` that implements `PaymentMethod` with its own `getName()` and `getFee()`, then create an object of it. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### How to run

```
cd q4-abstraction
php index.php
```

### Output

```
ID,Name,Score
22482932,Ama Mensah,85
22400001,Kofi Boateng,72
22400002,Efua Arthur,64
Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22482932 | Ama Mensah | 85 |
| 22400001 | Kofi Boateng | 72 |
| 22400002 | Efua Arthur | 64 |

Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answers

`export()` is **final** so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are **abstract** because each format writes them differently, so each subclass must supply its own.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on it.
- The **abstract class** `ReportExporter` holds the shared data and steps, and cannot be instantiated.
- The **trait** `Timestampable` is a reusable piece of code (`stamp()`) that any class can use, whether or not it is related to ReportExporter.

## Use of AI
It helped me understand the requirements of the assignment, explain the concepts involved, and clarify what was expected of me. I also used it for guidance on downloading and installing PHP, as I initially experienced difficulties with the installation process.