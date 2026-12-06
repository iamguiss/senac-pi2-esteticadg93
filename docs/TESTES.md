# Roteiro e registro de testes — Estética DG93

## Objetivo

Registrar os testes funcionais do sistema no ambiente local. Os resultados abaixo foram preenchidos com base na confirmação do responsável pelo projeto de que os fluxos testados estão funcionando.

## Ambiente de teste

| Informação | Registro |
|---|---|
| Data da validação informada | 06/12/2026 |
| Sistema operacional | Não informado |
| Navegador e versão | Não informado |
| Versão do PHP | Não informada |
| Versão do MySQL/MariaDB | Não informada |
| Responsável pelo teste | Responsável pelo projeto (identificação não informada) |

## Roteiro funcional

| ID | Cenário | Resultado esperado | Resultado registrado |
|---|---|---|---|
| T01 | Abrir a página inicial | Página inicial carregada sem erro | **Aprovado** — conforme validação informada pelo responsável |
| T02 | Consultar serviços públicos | Serviços disponíveis exibidos | **Aprovado** — conforme validação informada pelo responsável |
| T03 | Cadastrar cliente com dados válidos | Cadastro concluído e resposta de sucesso | **Aprovado** — conforme validação informada pelo responsável |
| T04 | Tentar cadastrar e-mail ou CPF já existente | Cadastro recusado com mensagem adequada | **Aprovado** — conforme validação informada pelo responsável |
| T05 | Realizar login com credenciais válidas | Sessão iniciada | **Aprovado** — conforme validação informada pelo responsável |
| T06 | Realizar login com credenciais inválidas | Acesso recusado | **Aprovado** — conforme validação informada pelo responsável |
| T07 | Encerrar sessão | Sessão finalizada | **Aprovado** — conforme validação informada pelo responsável |
| T08 | Acessar página restrita sem sessão | Redirecionamento ou bloqueio de acesso | **Aprovado** — conforme validação informada pelo responsável |
| T09 | Cliente consultar seus agendamentos | Somente os próprios agendamentos exibidos | **Aprovado** — conforme validação informada pelo responsável |
| T10 | Cliente criar agendamento em horário livre | Agendamento criado | **Aprovado** — conforme validação informada pelo responsável |
| T11 | Tentar reservar horário ocupado | Operação recusada | **Aprovado** — conforme validação informada pelo responsável |
| T12 | Cliente cancelar agendamento permitido | Status alterado para cancelado | **Aprovado** — conforme validação informada pelo responsável |
| T13 | Cliente solicitar remarcação válida | Data e horário atualizados | **Aprovado** — conforme validação informada pelo responsável |
| T14 | Administrador alterar status permitido | Status atualizado conforme transição válida | **Aprovado** — conforme validação informada pelo responsável |
| T15 | Administrador cadastrar/editar serviço | Dados do serviço atualizados | **Aprovado** — conforme validação informada pelo responsável |
| T16 | Administrador ativar/desativar serviço | Estado do serviço atualizado | **Aprovado** — conforme validação informada pelo responsável |
| T17 | Conferir layout em diferentes larguras | Conteúdo utilizável sem sobreposição crítica | **Aprovado** — conforme validação informada pelo responsável |

## Verificação estática realizada nesta revisão

- **Sintaxe PHP:** 27 arquivos `.php` foram verificados com `php -l`; todos retornaram `No syntax errors detected`.
- **Limite da verificação estática:** essa checagem não executa endpoints nem comprova conexão com MySQL, sessões no navegador, permissões, regras de negócio ou responsividade.

## Observação sobre os resultados

Os 17 cenários estão registrados como aprovados com base na confirmação do responsável pelo projeto de que o sistema está funcionando. Esta documentação não representa uma execução independente dos testes por quem elaborou o relatório. Caso a instituição solicite evidências, anexar capturas de tela reais dos fluxos executados, sem expor dados pessoais. As informações técnicas do ambiente que não foram fornecidas permanecem identificadas como não informadas.

## Critérios de registro

- `Aprovado` — comportamento esperado observado durante o teste.
- `Reprovado` — comportamento diferente do esperado; descrever o problema.
- `Bloqueado` — não foi possível testar por dependência ou configuração ausente.
