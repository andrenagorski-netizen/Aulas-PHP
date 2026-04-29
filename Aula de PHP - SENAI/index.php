<?php
// A tag <?php inicia um bloco de código PHP. Tudo dentro desta tag será processado pelo servidor PHP antes de enviar a resposta para o navegador. Use isso sempre que for escrever código PHP.

// Variáveis de diferentes tipos. Variáveis no PHP sempre começam com o cifrão ($). Usadas para armazenar dados em memória temporariamente.
$nome = "Maria";        // Cria uma variável $nome armazenando um texto (string). Use para guardar nomes, textos, mensagens.
$idade = 30;            // Cria uma variável $idade com um número inteiro (int). Use para contadores, idades, quantidades numéricas exatas.
$altura = 1.65;         // Cria uma variável $altura com um número decimal (float). Use para valores monetários, medidas, notas numéricas.
$estadoCivil = true;    // Cria uma variável $estadoCivil com valor lógico (boolean) true (verdadeiro). Use para condições de sim/não, como verificar se um usuário está logado.

// Convertendo boolean para texto utilizando um Operador Ternário (condição ? se_verdadeiro : se_falso)
// Se $estadoCivil for verdadeiro (true), ele retorna "Sim", caso contrário retorna "Não". Use para criar verificações curtas de forma mais elegante do que um "if" e "else" convencional.
$textoEstadoCivil = $estadoCivil ? "Sim" : "Não";

// Concatenando (juntando) variáveis com texto (string)
// O ponto (.) no PHP é o operador de concatenação. Ele junta os pedaços de texto com os valores das variáveis em uma única frase. Use para formar mensagens com base em dados dinâmicos.
$mensagem = "Nome: " . $nome .
            " | Idade: " . $idade .
            " anos | Altura: " . $altura . " m" .
            " | Casada ? " . $textoEstadoCivil;

// A instrução 'echo' serve para exibir um dado processado pelo PHP na tela.
// Use sempre que quiser que um resultado ou mensagem seja exibido na página do usuário ou retornado em uma requisição.
echo $mensagem;

// A tag ?> finaliza o bloco de código PHP. Se houver código HTML abaixo, ele será exibido normalmente pelo navegador. Se o arquivo for puramente PHP (como este), fechar a tag é opcional (e até desencorajado em projetos maiores para evitar problemas com espaços em branco), mas é útil saber como funciona.
?>