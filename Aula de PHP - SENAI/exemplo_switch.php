<?php
// A tag <?php inicia o bloco de código PHP.

// Criação da variável $dia armazenando a string (texto) "segunda".
$dia = "segunda";

// A estrutura 'switch' (escolha) pega o valor de uma única variável e tenta encontrar uma correspondência exata.
// Use 'switch' no lugar de vários 'if'/'elseif' encadeados quando você estiver testando a MESMA variável contra diversos valores exatos diferentes. Ele deixa o código muito mais limpo, organizado e rápido nesses casos.
switch ($dia) {

    // O 'case' (caso) define um dos valores possíveis que queremos procurar na variável.
    // Aqui estamos verificando se a variável $dia contém exatamente a palavra "segunda".
    case "segunda":
        // Se houver uma correspondência (match) com "segunda", este bloco inteiro é executado.
        echo "Hoje é dia de trabalhar!";
        
        // O 'break' (parar/interromper) é ESSENCIAL no final do bloco de cada caso. 
        // Ele força o PHP a sair do switch imediatamente. Se você não colocar o 'break', o PHP vai continuar executando os códigos dos próximos 'cases' mesmo que não combinem com a variável.
        break;

    // Você pode "empilhar" ou agrupar vários 'cases' se quiser que ambos executem o mesmo código.
    // Aqui verificamos se é "sabado" ou "domingo". (Note que "sabado" está vazio e não tem break).
    case "sabado":
    case "domingo":
        // Se for "sabado", ele entra no caso "sabado", como não tem break ele "desce" para o domingo e executa este código.
        // Se for "domingo", ele entra direto aqui e executa o mesmo código.
        echo "Hoje é fim de semana!";
        
        // Novamente, um 'break' para garantir que ele não execute o que vem abaixo se for fim de semana.
        break;

    // O 'default' (padrão) funciona como o 'else' do if. Ele é ativado quando o valor da variável não bateu com NENHUM dos 'cases' acima.
    // Use 'default' como um tratamento para dados inesperados ou como o comportamento comum que acontece na maioria das vezes.
    default:
        // Caso $dia seja "terça", "quarta", ou qualquer outra coisa que não prevemos acima, essa mensagem será exibida.
        echo "Dia comum da semana.";
        // O default geralmente fica no final, então o break aqui é opcional, mas considerado boa prática.
}

// A tag ?> finaliza o bloco de código PHP.
?>