# Instalação local --- Estética DG93

Este guia descreve a execução do projeto em ambiente local utilizando
XAMPP.

## Requisitos

-   XAMPP instalado.
-   Apache e MySQL disponíveis.
-   Navegador atualizado.
-   Git, caso opte por clonar o repositório.

## Passo 1 --- Preparar os arquivos

Clone o repositório ou extraia o ZIP para a pasta `htdocs` do XAMPP. O
caminho esperado para as instruções deste projeto é:

``` text
C:\xampp\htdocs\senac-pi2-esteticadg93
```

## Passo 2 --- Iniciar Apache e MySQL

Abra o painel do XAMPP e inicie os módulos Apache e MySQL.

## Passo 3 --- Importar o banco

1.  Acesse `http://localhost/phpmyadmin`.
2.  Selecione a opção de importação.
3.  Escolha `database/database.sql`.
4.  Execute a importação.
5.  Confira se o banco `estetica_dg93` e as tabelas `usuarios`,
    `servicos` e `agendamento` foram criados.

O script contém registros demonstrativos. Não utilize dados pessoais
reais para demonstrações públicas.

## Passo 4 --- Conferir a conexão PHP

Abra `backend/config/conexao.php`. A configuração presente no pacote
utiliza host `localhost`, banco `estetica_dg93`, usuário `root` e senha
vazia. Ajuste os valores conforme o seu XAMPP, se necessário.

## Passo 5 --- Conferir o Apache

O `.htaccess` utiliza `mod_rewrite` para direcionar a raiz do projeto
para `frontend/index.html`. Caso a URL principal não abra:

-   confirme que `mod_rewrite` está habilitado;
-   confirme que o Apache permite regras em `.htaccess`
    (`AllowOverride`);
-   confira se a pasta do projeto está dentro de `htdocs`.

## Passo 6 --- Acessar

Abra:

``` text
http://localhost/senac-pi2-esteticadg93/
```

A base da API está configurada em `frontend/assets/js/auth.js`. Se o
nome da pasta mudar, confira e ajuste `API_BASE`.

## Observações

-   O sistema utiliza sessões PHP; teste login e operações autenticadas
    no mesmo navegador.
-   Não publique credenciais reais.
-   Se ocorrer erro de conexão, confira se o MySQL está ativo e se os
    dados em `conexao.php` correspondem ao ambiente.
-   Este documento descreve a configuração observada no código. A
    execução deve ser validada no computador que receberá o projeto.
