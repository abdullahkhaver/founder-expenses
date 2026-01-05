<?php

function requireAuth()
{
    if (empty($_SESSION['user_id'])) {
        header("Location: /login");
        exit;
    }
}
