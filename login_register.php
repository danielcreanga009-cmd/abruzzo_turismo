<!--login_register.php-->

<?php 
    $message = "";
?>

<div class="modal" id="login">
        <img onclick="closeModal()" src="imgs/close.png">
        <h2>Login</h2>
        <form id="loginForm" class="inputs" method="post">
            <input type="text" class="name" name="username" placeholder="Scrivi il tuo nome">
            <input type="text" class="email" name ="email" placeholder="Scrivi la tua email">
            <input type="password" class="pass" name="password" placeholder="Scirvi la tua password">
            <button type="submit">Login</button>
            <p>Non hai un account?<a onclick="showRegister()"> clicca qui</a></p>
        </form>
</div>

<div class="modal" id="register">
        <img onclick="closeModal()" src="imgs/close.png">
        <h2>Registrati</h2>
        <form id="registerForm" class="inputs"  method="post">
            <input type="text" class="name" name="username" placeholder="Scrivi il tuo nome">
            <input type="text" class="email" name="email" placeholder="Scrivi la tua email">
            <input type="password" class="pass" name="password" placeholder="Scirvi la tua password">
            <button id="registerBtn" name="btnRegistrati" type="submit">Creare account</button>
            <p>Hai già un account?<a onclick="showLogin()"> clicca qui</a></p>
            <p class="form-message"><?= $message ?></p>
        </form>
</div>
