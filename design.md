# SAP MM Learning Portal - Design Document

## 1. Project Overview

### Nama Project

SAP MM Learning Portal

### Tujuan

Membuat website dokumentasi dan pembelajaran SAP Material Management yang dapat digunakan sebagai:

* Media belajar SAP MM
* Dokumentasi hasil reverse engineering project SAP
* Knowledge base internal
* Repository business process
* Repository source code analysis
* Portfolio developer SAP

---

# 2. Target User

## Beginner SAP MM

Kebutuhan:

* Belajar konsep SAP MM
* Mengenal transaksi SAP
* Mengenal tabel SAP

## Programmer SAP

Kebutuhan:

* Memahami flow program
* Memahami BSP
* Memahami ABAP

## Functional Consultant

Kebutuhan:

* Memahami business process
* Dokumentasi requirement

## Internal Team

Kebutuhan:

* Knowledge sharing
* Dokumentasi project

---

# 3. Sitemap

Home

├── Dashboard

├── Learning

│   ├── SAP MM Fundamental

│   ├── Master Data

│   ├── Procurement Process

│   ├── Inventory Management

│   ├── Invoice Verification

│   └── Reporting

├── TCode

│   ├── ME51N

│   ├── ME52N

│   ├── ME53N

│   ├── ME21N

│   ├── ME22N

│   ├── ME23N

│   ├── MIGO

│   └── MIRO

├── Tables

│   ├── EBAN

│   ├── EKKO

│   ├── EKPO

│   ├── MARA

│   ├── MAKT

│   ├── MARD

│   └── EKBE

├── Projects

│   ├── PR ROTO

│   ├── Release Strategy

│   ├── Vendor Management

│   └── Inventory

├── BSP Analysis

│   ├── Source Code

│   ├── Flow Logic

│   ├── SQL Query

│   └── Screen Design

├── Flow Diagram

├── Documentation

├── Glossary

└── Search

---

# 4. Dashboard

Menampilkan:

* Total TCode
* Total Tabel
* Total Project
* Total BSP Analysis
* Progress Pembelajaran

---

# 5. Learning Module

## SAP MM Fundamental

Materi:

* Apa itu SAP
* Apa itu SAP MM
* Organizational Structure
* Plant
* Storage Location
* Purchasing Organization

---

## Master Data

Materi:

* Material Master
* Vendor Master
* Purchasing Info Record
* Source List

---

## Procurement Process

Flow:

Purchase Requisition
↓
Source Determination
↓
RFQ
↓
Quotation
↓
Purchase Order
↓
Goods Receipt
↓
Invoice Verification

---

# 6. TCode Repository

Contoh:

## ME51N

Nama:
Create Purchase Requisition

Tujuan:
Membuat PR

Tabel Terkait:

* EBAN

Flow:
User
↓
ME51N
↓
EBAN

Screenshot

Tips

Common Error

---

# 7. SAP Table Repository

Contoh:

## EBAN

Deskripsi:
Purchase Requisition

Key:

* BANFN
* BNFPO

Field Penting:

* MATNR
* WERKS
* MENGE

Relasi:

EBAN
↓
EKKO
↓
EKPO

Sample Query

Business Purpose

---

# 8. Project Documentation

## Project Name

PR Release ROTO

Business Goal

Problem Statement

Requirement

Flow Process

Screenshot

Tabel Digunakan

TCode Digunakan

Source Analysis

Lessons Learned

---

# 9. BSP Analysis

## BSP Name

ZPR_REL_BSP

### Pages

* index.htm
* main.htm

### MIME

* logo.png
* background.png

### Flow

index.htm
↓
main.htm
↓
Get Data
↓
Display PR
↓
Approval

### Query Analysis

### Method Analysis

### Improvement Opportunity

---

# 10. Reverse Engineering Module

Tujuan:

Membongkar project lama dan mendokumentasikan:

* Business Logic
* Query
* Approval Flow
* UI Flow
* SAP Tables

Output:

* Flow Diagram
* Database Diagram
* Documentation

---

# 11. Search Engine

Dapat mencari:

* TCode
* Tabel
* Project
* Error
* BSP
* Method

---

# 12. Knowledge Base

Kategori:

* SAP MM
* ABAP
* BSP
* Fiori
* Integration

---

# 13. Progress Tracking

Level:

Beginner
Intermediate
Advanced

Progress:

* Materi selesai
* Quiz selesai
* Project selesai

---

# 14. Future Features

* AI SAP Assistant
* Quiz SAP MM
* Flashcard TCode
* Flashcard Table
* Interview Question
* Certification Preparation
* BPMN Generator
* ERD Generator

---

# 15. Tech Stack

Frontend

* HTML
* Bootstrap
* JavaScript

Backend

* Laravel

Database

* MySQL

Documentation

* Markdown

Version Control

* Git
* GitHub

IDE

* VS Code

---

# 16. Folder Structure

project

├── docs

├── learning

├── projects

├── bsp-analysis

├── tables

├── tcodes

├── assets

├── screenshots

├── diagrams

├── flowcharts

└── README.md

---

# 17. Success Criteria

* Semua TCode MM terdokumentasi
* Semua tabel utama MM terdokumentasi
* Semua project yang dibedah terdokumentasi
* Reverse engineering BSP terdokumentasi
* Dapat digunakan sebagai knowledge base SAP MM pribadi
