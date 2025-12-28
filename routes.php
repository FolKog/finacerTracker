<?php

require_once __DIR__ . '/router.php';

// ##################################################
// ##################################################
// ##################################################

// Static GET
// In the URL -> http://localhost
// The output -> Index
get('/', 'public/index.php');
post('/', 'public/index.php');

get('/login', 'public/login.php');
post('/login', 'public/login.php');

get('/register', 'public/register.php');
post('/register', 'public/register.php');

get('/logout', 'public/logout.php');
post('/logout', 'public/logout.php');

get('/add', 'public/add.php');
post('/add', 'public/add.php');

get('/delete', 'public/delete.php');
post('/delete', 'public/delete.php');

get('/edit', 'public/edit.php');
post('/edit', 'public/edit.php');

get('/transactions', 'public/transactions.php');
post('/transactions', 'public/transactions.php');

get('/accrue', 'public/accrue.php');
post('/accrue', 'public/accrue.php');

any('/404', 'views/404.php');
