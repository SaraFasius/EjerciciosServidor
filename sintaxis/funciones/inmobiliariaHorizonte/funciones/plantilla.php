<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

function getHeader():string{
    $html=<<<HTML
<header class="main-header">
    <!-- Logo -->
    <div class="logo">
        <a href="/">
            <img src="img/logo.jpg" alt="Logo" class="logo-img" />
        </a>
        <h1>Inmobiliaria Horizonte</h1>
    </div>
    <!-- navegación -->
    <nav class="main-nav">
        <ul>
            <li>
                <a href="#">Perfil</a>
            </li>
            <li>
                <a href="#">Configurar</a>
            </li>
            <li><a href="#">Cerrar sesión</a></li>
        </ul>
    </nav>
</header>
HTML;
    return $html;
}

/**
 * @param string $page
 * @return string
 */
function getNav(string $page):string{
    //$page "index" | "clientes" | "pagos" |"alquileres"
    $indexActive = $page=="index"? "active": "";
    $clientesActive = $page=="clientes"? "active": "";
    $pagosActive = $page=="pagos"? "active": "";
    $alquileresActive = $page=="alquileres"? "active": "";

    $html=<<<HTML
    <nav class="nav-sticky">
        <ul>
            <li><a href="index.php"  class="$indexActive">Inmuebles</a></li>
            <li><a href="clientes.php" class="$clientesActive">Clientes</a></li>
            <li><a href="pagos.php" class="$pagosActive">Pagos</a></li>
            <li><a href="alquileres.php" class="$alquileresActive">Alquileres</a></li>
        </ul>
    </nav>
HTML;
    return $html;
}

function getFooter():string{
    $html=<<<HTML
<footer class="main-footer">
    <p>&copy; Inmobiliaria Horizonte</p>
    <!-- menu footer -->
    <nav class="menu-footer">
        <ul>
            <li>
                <a href="aviso.html">Aviso legal</a>
            </li>
            <li>
                <a href="privacidad.html">Política de privacidad</a>
            </li>
        </ul>
    </nav>
</footer>
HTML;
    return $html;
}





