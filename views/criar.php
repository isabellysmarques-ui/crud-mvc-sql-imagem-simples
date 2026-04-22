<h2>Novo Usuario</h2>

<form method="POST" enctype="multipart/form-data">

Nome: <input type="text" name="nome"><br><br>
Email: <input type="text" name="email"><br><br>
Imagem: <input type="file" name="imagem"><br><br>
Login: <input type="text" name="login"><br><br>
Senha: <input type="password" name="senha"><br><br>
<select name="papel"> 
   <option value ="adm">Administrador</option>
   <option value ="user">Usuario</option>
</select>

<button type="submit">Salvar</button>
</form>