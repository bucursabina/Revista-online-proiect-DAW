<?php

//aici verificam daca utilizatorul este logat
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

//aici verificam daca userul are rolul necesar de exemplu pentru pagina de adaugare de articole
function require_role($roles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles)) {
        header("Location: index.php");
   		exit;
    }
}
