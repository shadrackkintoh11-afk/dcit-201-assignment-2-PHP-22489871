# DCIT 201 Assignment 2 – PHP Object-Oriented Programming

## Student Information
- **Full Name:** Shadrack Kintoh
- **Student ID:** 22489871
- **Course:** DCIT 201 – Programming I
- **Assignment:** Assignment 2 – Object-Oriented Programming Principles in PHP
- **GitHub Repository:** [Paste your public GitHub repository link here]

## Project Structure
- `q1-encapsulation/` – Encapsulation using the StudentRecord class.
- `q2-inheritance/` – Inheritance using Product, FoodItem, ElectronicItem and SmartPhone.
- `q3-polymorphism/` – Polymorphism using different payment methods.
- `q4-abstraction/` – Abstraction using report exporters, an interface and a trait.

## Requirements
- PHP 8.1 or later
- PHP command-line interface (CLI)

## How to Run
Open PowerShell in the main project folder.

Run each question using:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 – Encapsulation
Encapsulation protects an object's internal data.

The StudentRecord class uses a private name and private scores array. The student ID is public readonly, so it can be read but not changed after initialization.

## Question 2 – Inheritance
Inheritance allows a child class to reuse properties and methods from a parent class.

FoodItem and ElectronicItem inherit from Product. SmartPhone inherits from ElectronicItem. Protected properties can be accessed by child classes, while the private SKU is only accessible inside Product.

The final methods cannot be overridden by child classes.

## Question 3 – Polymorphism
Polymorphism allows different classes to respond to the same method call in different ways.

MobileMoney, CardPayment, CashPayment and BankTransfer implement PaymentMethod. The checkout function accepts the interface and works with all four payment types without checking their individual classes.

## Question 4 – Abstraction
Abstraction hides implementation details and provides a common structure.

Exportable is an interface, ReportExporter is an abstract class, and Timestampable is a trait. CsvExporter and MarkdownExporter provide their own formatting methods. The final export method controls the overall export process.

## Testing
Each question includes a test program demonstrating valid operations and selected invalid cases.

Question 4 generates:
- `output/student_report.csv`
- `output/student_report.md`

## AI Use Statement
AI assistance was used to help develop, explain and test parts of this assignment. The code was reviewed and executed locally using PHP.