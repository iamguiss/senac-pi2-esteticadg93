# Requisitos Funcionais, Não Funcionais e Regras de Negócio
## Projeto Estética DG93 — Projeto Integrador II

## 1. Requisitos funcionais

| Código | Requisito |
|---|---|
| RF01 | O sistema deve permitir o cadastro de clientes. |
| RF02 | O sistema deve permitir que usuários cadastrados realizem login e logout. |
| RF03 | O sistema deve diferenciar os perfis de cliente e administrador. |
| RF04 | O sistema deve permitir a consulta dos serviços disponíveis. |
| RF05 | O sistema deve permitir que o cliente consulte seus próprios agendamentos. |
| RF06 | O sistema deve permitir que o cliente solicite um agendamento informando serviço, data, horário e local. |
| RF07 | O sistema deve verificar a disponibilidade do horário solicitado e impedir conflitos com agendamentos ativos. |
| RF08 | O sistema deve permitir que o cliente visualize os detalhes de seus agendamentos. |
| RF09 | O sistema deve permitir que o cliente solicite o cancelamento de um agendamento. |
| RF10 | O sistema deve permitir que o cliente solicite a remarcação de um agendamento, sujeita à disponibilidade. |
| RF11 | O sistema deve disponibilizar um painel administrativo para acompanhamento dos agendamentos. |
| RF12 | O sistema deve permitir que administradores consultem os clientes cadastrados. |
| RF13 | O sistema deve permitir que administradores cadastrem, editem, excluam, ativem e desativem serviços. |
| RF14 | O sistema deve permitir que administradores alterem o status dos agendamentos conforme as transições implementadas. |
| RF15 | O sistema deve disponibilizar informações consolidadas no dashboard administrativo. |

## 2. Requisitos não funcionais

| Código | Requisito |
|---|---|
| RNF01 | A aplicação deve ser acessível por navegador web. |
| RNF02 | A interface deve ser construída com HTML5, CSS3 e JavaScript. |
| RNF03 | O processamento das requisições deve ser realizado no servidor com PHP. |
| RNF04 | Os dados da aplicação devem ser persistidos em banco de dados MySQL. |
| RNF05 | O acesso ao banco deve utilizar PDO e consultas preparadas. |
| RNF06 | A autenticação deve utilizar sessões PHP. |
| RNF07 | As senhas devem ser armazenadas por meio de hash, utilizando os recursos de hash de senha do PHP. |
| RNF08 | As operações protegidas devem validar autenticação e autorização no backend. |
| RNF09 | O código deve manter separação entre páginas da interface, controllers, models e configuração do banco de dados. |

## 3. Regras de negócio

| Código | Regra |
|---|---|
| RN01 | O sistema possui os perfis `cliente` e `admin`. |
| RN02 | O acesso às funcionalidades deve respeitar o perfil autenticado. |
| RN03 | A autenticação é baseada em sessão PHP. |
| RN04 | A senha informada no login deve ser validada com `password_verify`; o cadastro deve utilizar `password_hash`. |
| RN05 | No login, o identificador da sessão deve ser regenerado. |
| RN06 | A sessão armazena o identificador do usuário e seu perfil. |
| RN07 | A verificação de sessão deve consultar o usuário no banco e comparar o perfil atual com o perfil armazenado na sessão. |
| RN08 | O agendamento deve ser associado ao usuário autenticado, sem confiar em um identificador de cliente enviado livremente pelo navegador. |
| RN09 | O cliente deve consultar apenas os próprios agendamentos. |
| RN10 | O agendamento deve estar associado a um serviço existente e ativo. |
| RN11 | O sistema deve verificar a disponibilidade da data e do horário antes de registrar ou remarcar um agendamento. |
| RN12 | Na verificação de conflito de horário, agendamentos com status `CANCELADO` e `NEGADO` não são considerados ocupados. |
| RN13 | O administrador pode acompanhar os agendamentos e alterar seus status conforme as transições previstas na aplicação. |
| RN14 | Os status identificados no projeto são `AGUARDANDO_CONFIRMACAO`, `APROVADO`, `NEGADO`, `EM_ANDAMENTO`, `CONCLUIDO` e `CANCELADO`. |

## 4. Restrições e limites do escopo

- O sistema contempla consulta de serviços, cadastro e acompanhamento de agendamentos e administração de serviços, clientes e atendimentos.
- O projeto não documenta pagamento online.
- O projeto não documenta envio automático de notificações.
- Não são especificadas regras adicionais de duração dos serviços, antecedência mínima para agendamento ou horário de funcionamento.
- As permissões e transições de status devem seguir a implementação existente no backend.

## 5. Tecnologias

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- XAMPP
- Git e GitHub

