# Estética DG93

**Sistema web de consulta de serviços e gerenciamento de agendamentos**\
Projeto Integrador II --- Centro Universitário Senac

Aplicação web acadêmica para consulta de serviços, cadastro e
acompanhamento de agendamentos e administração de serviços, clientes e
atendimentos.

![HTML5](https://img.shields.io/badge/HTML5-Estrutura-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Estiliza%C3%A7%C3%A3o-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Interatividade-F7DF1E?logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Banco%20de%20dados-4479A1?logo=mysql&logoColor=white)

## Sumário

-   [Sobre o projeto](#sobre-o-projeto)
-   [Funcionalidades](#funcionalidades)
-   [Tecnologias](#tecnologias)
-   [Arquitetura](#arquitetura)
-   [Estrutura](#estrutura-do-repositório)
-   [Como executar](#como-executar-localmente)
-   [Testes](#testes)
-   [Evidências visuais](#evidências-visuais)
-   [Documentação complementar](#documentação-complementar)

## Sobre o projeto

A Estética DG93 foi desenvolvida no Projeto Integrador II do Centro
Universitário Senac. O sistema reúne recursos para que clientes
consultem serviços e solicitem agendamentos, enquanto administradores
acompanham os atendimentos e gerenciam os serviços cadastrados.

### Problema

A organização manual de serviços e atendimentos pode deixar informações
dispersas e dificultar a consulta de horários, o acompanhamento de
solicitações e a administração dos serviços.

### Objetivos

-   Centralizar a consulta de serviços e preços.
-   Permitir que clientes realizem e acompanhem agendamentos.
-   Disponibilizar cancelamento e solicitação de remarcação.
-   Verificar a disponibilidade de data e horário.
-   Apoiar a administração de serviços, clientes e agendamentos.

### Público-alvo

-   **Clientes:** consultam os serviços e gerenciam seus próprios
    agendamentos.
-   **Administradores:** acompanham agendamentos, consultam clientes e
    gerenciam serviços.

## Funcionalidades identificadas no código

### Área pública e autenticação

-   Página inicial e página de serviços.
-   Cadastro de clientes.
-   Login e logout.
-   Autenticação por sessão PHP.
-   Navegação diferenciada por perfil.

### Área do cliente

-   Dashboard e consulta de perfil.
-   Consulta dos próprios agendamentos.
-   Visualização de detalhes.
-   Solicitação de agendamento.
-   Verificação de disponibilidade.
-   Cancelamento e solicitação de remarcação.

### Área administrativa

-   Dashboard administrativo.
-   Consulta de clientes.
-   Listagem e acompanhamento de agendamentos.
-   Visualização de detalhes.
-   Cadastro, edição, exclusão e ativação/desativação de serviços.
-   Alteração de status dos agendamentos conforme as transições
    implementadas.

> A presença de uma funcionalidade no código não substitui a execução de
> um teste no ambiente. Consulte `docs/TESTES.md` para registrar as
> validações realizadas pela equipe.

## Tecnologias

  -----------------------------------------------------------------------
  Tecnologia                          Utilização
  ----------------------------------- -----------------------------------
  HTML5                               Estrutura das páginas e formulários

  CSS3                                Estilização, layout e
                                      responsividade

  JavaScript                          Interações, validações no navegador
                                      e chamadas HTTP com `fetch()`

  PHP                                 Processamento das requisições,
                                      sessões e regras da aplicação

  MySQL                               Persistência dos dados

  PDO                                 Acesso ao banco de dados

  XAMPP                               Ambiente local com Apache, PHP e
                                      MySQL

  Git e GitHub                        Versionamento e colaboração
  -----------------------------------------------------------------------

## Arquitetura

``` text
Navegador
   |
   v
Frontend — HTML, CSS e JavaScript
   |
   | fetch() / JSON / cookie de sessão
   v
Backend — PHP
   |
   +--> Controllers
   |
   +--> Models
   |
   v
MySQL
```

1.  O usuário interage com uma página HTML.
2.  O JavaScript envia uma requisição HTTP para um controller PHP.
3.  O controller recebe os dados e executa as verificações previstas
    para o endpoint.
4.  O model realiza consultas ou operações no banco.
5.  O backend retorna uma resposta, normalmente em JSON.
6.  O frontend interpreta a resposta e atualiza a interface.

## Estrutura do repositório

``` text
senac-pi2-esteticadg93/
├── backend/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   └── services/
├── database/
│   └── database.sql
├── docs/
├── frontend/
│   ├── admin/
│   ├── assets/
│   ├── cliente/
│   └── *.html
├── .htaccess
├── .gitignore
├── AGENTS.md
└── README.md
```

## Como executar localmente

### Pré-requisitos

-   XAMPP com Apache, PHP e MySQL.
-   Navegador atualizado.
-   Git (opcional, para clonar o repositório).

### 1. Colocar o projeto no `htdocs`

Clone o repositório:

``` bash
git clone https://github.com/iamguiss/senac-pi2-esteticadg93.git
```

Ou extraia o ZIP. Coloque a pasta `senac-pi2-esteticadg93` em:

``` text
C:\xampp\htdocs\senac-pi2-esteticadg93
```

### 2. Iniciar os serviços

Abra o painel do XAMPP e inicie **Apache** e **MySQL**.

### 3. Importar o banco de dados

1.  Acesse `http://localhost/phpmyadmin`.
2.  Importe o arquivo `database/database.sql`.
3.  O script cria o banco `estetica_dg93` e as tabelas utilizadas pelo
    projeto.
4.  O script também inclui registros de demonstração. Utilize-os apenas
    em ambiente local.

### 4. Conferir a conexão

A configuração está em `backend/config/conexao.php`. No arquivo enviado,
os parâmetros locais são:

-   Host: `localhost`
-   Banco: `estetica_dg93`
-   Usuário: `root`
-   Senha: vazia

Esses valores correspondem à configuração local comum do XAMPP.
Ajuste-os se o seu ambiente utilizar outras credenciais. Não coloque
credenciais reais no repositório.

### 5. Abrir a aplicação

O arquivo `.htaccess` direciona a raiz do projeto para
`frontend/index.html`. Com o `mod_rewrite` habilitado no Apache, acesse:

``` text
http://localhost/senac-pi2-esteticadg93/
```

Se a regra de reescrita não funcionar no ambiente, confira se o
`mod_rewrite` está habilitado e se o Apache permite a leitura de
`.htaccess` (`AllowOverride`).

### 6. Caminho da API

O arquivo `frontend/assets/js/auth.js` define:

``` javascript
const API_BASE = "/senac-pi2-esteticadg93/backend/controllers";
```

Se a pasta do projeto tiver outro nome ou estiver hospedada em outro
caminho, esse endereço precisará ser adequado ao ambiente.

## Testes

Foi realizada nesta revisão estática uma verificação de sintaxe dos
arquivos PHP com `php -l`: os 27 arquivos PHP encontrados não
apresentaram erros de sintaxe.

Essa verificação não equivale a testes funcionais com Apache, MySQL e
navegador. Os testes manuais devem ser registrados em
[`docs/TESTES.md`](docs/TESTES.md), incluindo data, ambiente, resultado
e observações.

## Evidências visuais

Adicione capturas reais do sistema em `docs/imagens/` e insira-as aqui.
Sugestões:

-   Página inicial.
-   Login e cadastro.
-   Catálogo de serviços.
-   Dashboard do cliente.
-   Fluxo de agendamento.
-   Dashboard administrativo.
-   Gerenciamento de serviços e agendamentos.

Exemplo de inclusão após adicionar o arquivo:

``` markdown
![Página inicial da Estética DG93](docs/imagens/pagina-inicial.png)
```

Não mantenha referências a imagens que ainda não estejam no repositório.

## Documentação complementar

-   [Instalação e configuração local](docs/INSTALACAO.md)
-   [Banco de dados](docs/BANCO_DE_DADOS.md)
-   [Backend e arquitetura](docs/BACKEND.md)
-   [Registro de testes](docs/TESTES.md)
-   [Histórico de desenvolvimento](docs/desenvolvimento.md)
-   [Troca de feedback entre projetos](docs/project-exchange.md)
-   [Orientações para agentes e contexto do projeto](AGENTS.md)

------------------------------------------------------------------------

**Projeto Integrador II --- Centro Universitário Senac**\
**Projeto: Estética DG93**


## Documentação técnica

- [Índice da documentação](docs/INDICE_DOCUMENTACAO.md)
- [Front-end](docs/FRONTEND.md)
- [Back-end](docs/BACKEND.md)
- [Banco de dados](docs/BANCO_DE_DADOS.md)
- [Instalação](docs/INSTALACAO.md)
- [Testes](docs/TESTES.md)
- [Checklist de entrega](docs/CHECKLIST_ENTREGA_FINAL.md)


## Diagrama do banco de dados

![Diagrama EER do banco de dados](docs/diagrama-workbench.png)
