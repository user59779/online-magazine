# Online Magazine

A modern, responsive online magazine built with WordPress and a custom block theme.

The project demonstrates custom WordPress theme development, responsive layouts, dynamic content management, and reusable block-based templates.

## Features

- Custom WordPress block theme.
- Responsive, mobile-first design.
- Homepage with featured and latest articles.
- News page displaying all published articles.
- Category archives.
- Individual article pages.
- Search functionality.
- About and Categories pages.
- Article pagination.
- Dynamic content powered by WordPress.
- Custom styling with CSS.
- Responsive navigation.

## Technologies

- WordPress
- PHP
- HTML5
- CSS3
- JavaScript
- WordPress Block Themes
- WordPress Site Editor
- DDEV
- Docker

## Project Structure

```text
online-magazine/
├── wp-content/
│   └── themes/
│       └── online-magazine/
│           ├── assets/
│           │   ├── css/
│           │   │   └── main.css
│           │   ├── js/
│           │   │   └── main.js
│           │   └── images/
│           ├── inc/
│           │   └── functions.php
│           ├── parts/
│           │   ├── header.html
│           │   └── footer.html
│           ├── patterns/
│           ├── styles/
│           ├── templates/
│           │   ├── archive.html
│           │   ├── category.html
│           │   ├── front-page.html
│           │   ├── index.html
│           │   ├── page-about.html
│           │   ├── page-categories.html
│           │   ├── page-news.html
│           │   ├── search.html
│           │   └── single.html
│           ├── functions.php
│           ├── style.css
│           └── theme.json
└── README.md
```

## Local Development

This project uses DDEV and Docker for local WordPress development.

### Requirements

- Docker
- DDEV
- Git

### Start the project

Clone the repository:

```bash
git clone https://github.com/YOUR_USERNAME/online-magazine.git
```

Navigate to the project directory:

```bash
cd online-magazine
```

The repository contains the custom theme. To use it, install WordPress locally, then place the `online-magazine` theme directory inside:

```text
wp-content/themes/
```

Start your DDEV project:

```bash
ddev start
```

Activate the theme:

```bash
ddev wp theme activate online-magazine
```

## Demo Content

The development version includes sample articles organized into four categories:

- Technology
- Business
- Science
- Culture

The sample content is intended to demonstrate the magazine layout, category archives, article pages, and pagination.

## Pages

| Page | Description |
| --- | --- |
| Home | Featured article and latest publications |
| News | All published articles |
| Categories | List of available article categories |
| About | Information about the magazine |
| Search | Search results |
| Single Article | Full article content |
| Category Archive | Articles filtered by category |

## Purpose

This project was created as part of a full-stack web development portfolio to demonstrate practical WordPress theme development skills.
