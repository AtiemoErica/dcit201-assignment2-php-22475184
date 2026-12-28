# dcit201-assignment2-php-22475184
# DCIT 201 – Assignment 2 (PHP OOP)

- **Name:** Erica Atiemo
- **Student ID:** 22475184
- **PHP Version:** 8.3.38 (cli)
- **Repository:** `dcit201-assignment2-php-22475184`

## Project Structure

- `q1-encapsulation/` – `StudentRecord.php`, `index.php`
- `q2-inheritance/` – `Product.php`, `FoodItem.php`, `ElectronicItem.php`, `SmartPhone.php`, `index.php`
- `q3-polymorphism/` – `Network.php`, `PaymentMethod.php`, `index.php`
- `q4-abstraction/` – `Exportable.php`, `Timestampable.php`, `ReportExporter.php`, `index.php`, `output/`

## How to Run

From the repository root, run each question with the PHP CLI:

```powershell
cd q1-encapsulation; php index.php; cd ..
cd q2-inheritance; php index.php; cd ..
cd q3-polymorphism; php index.php; cd ..
cd q4-abstraction; php index.php; cd ..
```

## Outputs

### Q1 – Encapsulation (`q1-encapsulation`)

```text
Added DCIT 201: true
Added DCIT 203: true
Reject >100: false
Reject duplicate: false
Reject bad code: false
Name: Erica Atiemo | Courses: 2 | Avg: 78.75
DCIT 201 Grade: A | Missing Grade: N/A
Empty name caught: Name cannot be empty.
Private $scores caught: Cannot access private property StudentRecord::$scores
Readonly $studentId caught: Cannot modify readonly property StudentRecord::$studentId
```

### Q2 – Inheritance (`q2-inheritance`)

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30 | Expired: no
Fresh Milk (FD-002) - GHS 25.00 | Expires: 2026-12-01 | Expired: yes
Campus Router (EL-010) - GHS 350.00 | Warranty: 12 months
Pixel 9 (SP-001) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB
After 10% discount: Pixel 9 (SP-001) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB
instanceof Product: yes
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product
```

### Q3 – Polymorphism (`q3-polymorphism`)

```text
Amount: GHS 200.00 | Method: Card (*4444) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Invalid MoMo rejected: Phone must be 10 digits starting with 0.
```

### Q4 – Abstraction (`q4-abstraction`)

```text
Student,Score
Ama,88
Kofi,76
Efua,92
Records: 3 | Generated on 2026-12-28

# Lab 1 Scores
| Student | Score |
| --- | --- |
| Ama | 88 |
| Kofi | 76 |
| Efua | 92 |
Records: 3 | Generated on 2026-12-28

Saved CSV: C:\Users\Admin\Desktop\dcit201-assignment2-php-22475184\q4-abstraction/output/lab1-scores.csv
Saved MD: C:\Users\Admin\Desktop\dcit201-assignment2-php-22475184\q4-abstraction/output/lab1-scores.md
Abstract check: Cannot instantiate abstract class ReportExporter
```

## Notes & Short Answers

- **Q2 (`getSku()` override):** Because `getSku()` is declared `final` in `Product`, attempting to override it in a subclass triggers a PHP fatal error (`Cannot override final method Product::getSku()`).
- **Q4 (Abstract class):** `ReportExporter` cannot be instantiated directly (`Cannot instantiate abstract class ReportExporter`); it must be extended by concrete exporter subclasses.

## AI Usage Disclosure

AI assistance (Gemini) was used to help troubleshoot PHP installation on Windows/PowerShell, organize the repository workflow, verify CLI outputs, and draft this `README.md`. All code was saved, executed locally with PHP 8.3.38, and pushed to GitHub.
