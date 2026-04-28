<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="login.css">
</head>
<div class="corpo">
      <div class="wrapper">
        <h1>Login</h1>
        <form method="POST" action="valida.php">
            <div class="inputbox">
            <input name="usuario" type="text" placeholder="Usuario" required/>
            </div>
            <div class="inputbox">
            <input name="senha" type="password" placeholder="Senha" required />
            </div>    
            <button class="btn1" type="submit">Login</button>  
        </form>
      </div>
</div>
</html>