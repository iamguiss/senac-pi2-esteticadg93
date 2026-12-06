# Backend --- Estética DG93

## Objetivo

O backend é implementado em PHP e utiliza MySQL para persistência. Ele
recebe requisições do frontend, processa autenticação e operações de
serviços e agendamentos e retorna respostas em JSON.

## Arquitetura

``` text
HTML + CSS + JavaScript
        |
      fetch()
        |
   Requisição HTTP
        |
       PHP
        |
   Controllers
        |
     Models
        |
      MySQL
```

## Organização

-   `backend/config/`: conexão com o banco de dados.
-   `backend/controllers/`: endpoints da aplicação.
-   `backend/models/`: consultas e operações de persistência.
-   `backend/services/`: contém `auth.php`, serviço auxiliar de
    autenticação/autorização.

## Autenticação

A aplicação utiliza sessões PHP. O login valida a senha com
`password_verify()`, regenera o identificador da sessão e armazena o
identificador do usuário e seu perfil. O cadastro utiliza hash de senha.

A autorização precisa ser avaliada endpoint por endpoint. O frontend
controla navegação e experiência, mas não substitui a verificação de
permissões no servidor.

## Controllers identificados

Entre os endpoints presentes no pacote:

-   `login.php`, `logout.php`, `verificar-sessao.php`
-   `usuario.php`, `atualizarPerfil.php`, `meuPerfil.php`
-   `servico.php`, `cadastrarServico.php`, `editarServico.php`,
    `excluirServico.php`, `ativarDesativarServico.php`
-   `cadastrarAgendamento.php`, `meusAgendamentos.php`,
    `listarAgendamentos.php`, `listarAgendamentosPendentes.php`
-   `detalhesAgendamento.php`, `detalhesCliente.php`,
    `listarClientes.php`
-   `cancelarAgendamento.php`, `remarcarAgendamento.php`,
    `alterarStatus.php`, `dashboard.php`

## Models identificados

-   `Usuario.php`
-   `Servico.php`
-   `Agendamento.php`
-   `Dashboard.php`

## Comunicação com o frontend

O JavaScript utiliza `fetch()` para enviar requisições HTTP. Os
endpoints recebem dados JSON quando aplicável e retornam respostas JSON.
A base de controllers configurada em `frontend/assets/js/auth.js` é:

``` javascript
const API_BASE = "/senac-pi2-esteticadg93/backend/controllers";
```

## Banco de dados

O banco utilizado é `estetica_dg93`, com as tabelas `usuarios`,
`servicos` e `agendamento`. Consulte `docs/BANCO_DE_DADOS.md` e
`database/database.sql`.

## Pontos de revisão técnica

Os itens abaixo são recomendações de validação, não afirmações de falhas
confirmadas:

-   Executar testes funcionais de todos os endpoints no ambiente XAMPP.
-   Revisar autorização de cada endpoint sensível, especialmente
    operações administrativas.
-   Avaliar proteção CSRF para operações autenticadas por cookie de
    sessão.
-   Conferir validação de entrada e respostas HTTP em todos os
    controllers.
-   Verificar a concorrência na reserva de horários; uma consulta prévia
    de disponibilidade, isoladamente, pode não impedir duas requisições
    simultâneas.
-   Confirmar a integração real de cada tela com a API, distinguindo
    dados do banco de dados de dados simulados.

## Verificação estática desta revisão

Os 27 arquivos PHP do pacote passaram pela verificação de sintaxe
`php -l`. Isso não comprova conexão com o banco, funcionamento das
sessões, autorização, integração no navegador ou ausência de
vulnerabilidades.
