<header class="navbar">

<div class="container">

<div class="logo">
<?php bloginfo('name'); ?>
</div>

<nav>

<?php

wp_nav_menu([
'theme_location' => 'primary'
]);

?>

</nav>

</div>

</header>