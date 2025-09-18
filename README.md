laravel project with routes




  GET|HEAD        / ...................................................................................................................... 
  GET|HEAD        api/products .................................................................. products.index › ProductController@index  
  POST            api/products .................................................................. products.store › ProductController@store  
  GET|HEAD        api/products/{product} .......................................................... products.show › ProductController@show  
  PUT|PATCH       api/products/{product} ...................................................... products.update › ProductController@update  
  DELETE          api/products/{product} .................................................... products.destroy › ProductController@destroy  
  GET|HEAD        api/user ...............................................................................................................  
  GET|HEAD        sanctum/csrf-cookie .................................. sanctum.csrf-cookie › Laravel\Sanctum › CsrfCookieController@show  
  GET|HEAD        storage/{path} ........................................................................................... storage.local  
  GET|HEAD        up .....................................................................................................................  

                                                                                                                       Showing [10] routes  
# Laravel Product API

This is a Laravel project providing an API to manage products with **CRUD operations** and support for filtering products by price (`min_price` and `max_price`).

---

## 🔹 Requirements

- PHP >= 8.1
- Composer
- MySQL
- Laravel 11
- Laravel Sanctum (optional for authentication)

---

##  Project Setup

1. Clone the repository:

```bash
git clone <repo-url>
cd <project-folder>
# Laravel Product API

This is a Laravel project providing an API to manage products with **CRUD operations** and support for filtering products by price (`min_price` and `max_price`).

---

##  Requirements

- PHP >= 8.1
- Composer
- MySQL
- Laravel 11
- Laravel Sanctum (optional for authentication)

---

## 🔹 Project Setup

1. Clone the repository:

```bash
git clone <repo-url>
cd <project-folder>

