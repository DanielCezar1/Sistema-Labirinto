<?php require_once 'head.php'; ?>

<style>

body {
    padding-bottom: 60px; /* altura do footer + espaço */
}

    footer {
        background-color: rgb(31, 69, 25);
        color: #f1f1f1;
        padding: 15px 0;
        text-align: center;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        font-family: 'Segoe UI', sans-serif;
        font-size: 14px;
        border-top: 2px solid rgba(255, 255, 255, 0.1);
        z-index: 1000;
    }

    footer a {
        color: #d2f5d2;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    footer a:hover {
        color: #ffffff;
    }
</style>

<footer>
    <div class="container">
        <div class="social">
            <span class="dev">Desenvolvido por 
                <a href="https://linktr.ee/danielcezar1">Daniel Cezar</a> e 
                <a href="https://linktr.ee/FelipeFNC">Felipe Fonseca</a>
            </span>
        </div>
    </div>
</footer>
