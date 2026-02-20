About

This project is a REST JSON API developed in Object-Oriented PHP. It includes an orders system with items, a secure user registration web service, and SQL analytics based on a relational database schema. The API communicates using JSON and follows a clean OOP structure with Controllers, Repositories, and Services.

Technologies

PHP (OOP), MySQL, REST API, JSON, PDO, SQL, XAMPP

Features

REST API for displaying all orders with their items in JSON format

Secure user registration via web service

PHP script that consumes the registration API

Object-oriented architecture

Database-driven system

Database Schema

User (id, firstname, lastname, phone, email, dateCreate, dateEdit)
Order (id, userId, value, dateCreate, dateEdit)
OrderItem (id, orderId, value, productId)
Product (id, name, price)

SQL Functionality

Orders created in the last 3 days

Orders list with total value and customer name

Users with total number of orders

Average number of products per order

Top 3 best-selling products

Users with above-average order value

Purpose

The goal of this project is to demonstrate backend development skills using OOP PHP, REST API design, secure web services, and advanced SQL queries in a real-world orders management system.
