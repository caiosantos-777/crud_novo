<!-- titulo -->
<h4>Usuários Cadastrados</h4>

<!-- inicio da construção do código -->
<table border="1" cellpadding="3">


<!-- determina as colunas da tabela-->
    <tr>
        <th>ID</th>
        <th>Usuário</th>
        <th>Senha</th>
    </tr>


    <!-- seleciona as colunas inteiras da tabela usuários-->
    <?php
    
    $sqlTodosUsuarios = "SELECT * FROM usuarios";

    <!-- Variável absorve o resultado da query que consulta -->

    $resultadoTodosUsuarios = $conn->query($sqlTodosUsuarios);

    while($linha = $resultadoTodosUsuarios->fetch_assoc()){

    <!-- o fetch assoc transforma o conteudo da variavel em array -->

        echo "  <tr>
                    <td>". $linha['id'] . "</td>
                    <td>". $linha['usuario'] . "</td>
                    <td>". $linha['senha'] . "</td>
                </tr>
        ";

    }
    
    ?>

    


</table>