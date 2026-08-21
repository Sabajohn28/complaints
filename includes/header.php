<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/* =========================
   CURRENT USER
========================= */

if (!isset($user) && isset($_SESSION['user_id'])) {

    $user = getCurrentUser($pdo);
}

?>

<style>

/* =========================
   HEADER
========================= */

.top-header{

    position: fixed;

    top: 0;
    left: 0;
    right: 0;

    height: 70px;

    background: #0d1b4c;

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 0 20px;

    z-index: 3000;

    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

/* LEFT */

.header-left{

    display: flex;

    align-items: center;

    gap: 15px;
}

/* LOGO */

.must-logo{

    width: 45px;
    height: 45px;

    object-fit: contain;
}

/* TITLE */

.header-title{

    color: white;

    margin: 0;

    font-size: 20px;

    font-weight: 600;
}

/* HAMBURGER */

.hamburger-btn{

    width: 42px;
    height: 42px;

    border: none;

    border-radius: 10px;

    background: #0d6efd;

    color: white;

    font-size: 18px;

    cursor: pointer;
}

/* MOBILE */

@media(max-width:768px){

    .header-title{

        font-size: 16px;
    }
}

</style>

<!-- HEADER -->

<div class="top-header">

    <!-- LEFT -->

    <div class="header-left">

        <img
            src="../assets/images/must-logo.png"
            class="must-logo"
            alt="MUST Logo"
        >

        <h4 class="header-title">

            MUST Complaint System

        </h4>

    </div>

    <!-- RIGHT -->

    <button
        class="hamburger-btn"
        id="hamburgerBtn"
    >

        <i class="fas fa-bars"></i>

    </button>

</div>