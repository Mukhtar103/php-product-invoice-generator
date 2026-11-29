
# InvoicePro - Product Invoice Generator

A PHP-based Product Invoice Generator developed
as a mini project for Web Development II.

## Academic Information

- University: Kabul University
- Faculty: Computer Science
- Subject: Web Development II
- Lecture: 02
- Topic: Loops, Functions & Variable Scope
- Student Name: YOUR NAME
- Instructor: Roheed Khaliqyar

## Project Description

InvoicePro is a simple web application that
generates product invoices using PHP.

The application calculates product line totals,
subtotal, discount, tax, and the final payable
amount using reusable PHP functions.

## Features

- Product management using PHP arrays
- Dynamic product table using foreach
- Editable product quantities
- Automatic line total calculation
- Subtotal calculation
- Conditional discount calculation
- Tax calculation using a constant
- Final payable amount calculation
- Responsive user interface
- Print invoice functionality
- Server-side quantity validation

## Technologies

- PHP
- HTML5
- CSS3
- JavaScript (Print functionality)

## Project Structure

    php-product-invoice-generator/
    |-- index.php
    |-- style.css
    |-- README.md

## Business Rules

- Orders of 20,000 AFN or more receive a 10% discount.
- A fixed tax rate of 5% is applied after the discount.
- Product quantities must be between 0 and 100.

These rates are demonstration values selected
for this academic project.

## PHP Functions

- calculateLineTotal()
- calculateSubtotal()
- calculateDiscount()
- calculateTax()
- calculatePayable()
- formatMoney()

## How to Run

### Using XAMPP

1. Install XAMPP.
2. Copy the project into the htdocs directory.
3. Start Apache.
4. Open the following URL in your browser:

http://localhost/php-product-invoice-generator/

### Using PHP Development Server

Open a terminal inside the project directory:

    php -S localhost:8000

Open:

http://localhost:8000

## Sample Calculation

- Subtotal: 50,100 AFN
- Discount: 5,010 AFN
- Tax: 2,254.50 AFN
- Final Total: 47,344.50 AFN

## Learning Outcomes

This project demonstrates the practical use of:

- PHP variables and constants
- Multidimensional arrays
- Foreach loops
- Conditional statements
- User-defined functions
- Function parameters and return values
- Variable scope
- Dynamic HTML generation
- Form processing

## Reference

Web Development II - Lecture 02
Mini Project and Mini Project Extension
Slides 83-84.

## Conclusion

This project demonstrates how PHP programming
concepts can be combined to develop a structured,
reusable, and dynamic web application.
