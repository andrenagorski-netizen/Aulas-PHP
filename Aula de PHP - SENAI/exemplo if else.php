<?php
// A tag <?php inicia o bloco de código PHP.

// Criação de uma variável $idade com o valor numérico 17 (int).
// Essa variável será usada para testar as condições lógicas logo abaixo.
$idade = 17;

// A estrutura 'if' (se) avalia uma condição lógica.
// Use 'if' quando você precisa que um bloco de código seja executado APENAS se uma determinada condição for verdadeira.
// Aqui, verificamos se o valor contido em $idade é menor que (<) 12.
if ($idade < 12) {
    // Se a condição do 'if' for verdadeira, este comando 'echo' será executado.
    echo "Você é uma criança.";
}
// O 'elseif' (senão se) testa uma nova condição, mas APENAS caso a condição anterior (o 'if') tenha sido falsa.
// Use 'elseif' quando você tiver múltiplas faixas ou situações para testar em sequência, sem sobrepor as regras.
// Aqui, usamos o operador lógico "E" (&&): Verifica se a idade é maior ou igual (>=) a 12 E também menor que (<) 18.
// Ambas as condições (antes e depois do &&) precisam ser verdadeiras para que o código abaixo seja executado.
elseif ($idade >= 12 && $idade < 18) {
    // Se a condição do 'elseif' for verdadeira, este comando 'echo' será executado.
    echo "Você é um adolescente.";
}
// O 'else' (senão) atua como um "caso contrário" geral. Note que ele não recebe uma condição entre parênteses.
// Use 'else' no final da estrutura para definir uma ação padrão para quando NENHUMA das condições anteriores foi atendida.
// Neste caso prático, se a pessoa não é menor que 12 e também não está entre 12 e 17, matematicamente só sobra ser 18 ou mais.
else {
    // Este código é executado caso todas as verificações do 'if' e 'elseif' tenham falhado (sido falsas).
    echo "Você é um adulto.";
}

// A tag ?> finaliza o bloco de código PHP.
?>