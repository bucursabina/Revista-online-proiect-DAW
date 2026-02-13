<?php
require_once __DIR__ . '/db.php';


//SELECT pentru mai multe randuri
function db_select($sql, $params = [])
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}



//SELECT pentru un singur rand
function db_select_one($sql, $params = [])
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch();
}


// Aici facem INSERT,UPDATE si DELETE
function db_execute($sql, $params = [])
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}
