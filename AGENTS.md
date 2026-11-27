# AGENTS.md — PI-II | Estética DG93

Este arquivo orienta agentes de IA que analisam ou alteram este repositório. Leia estas instruções antes de executar qualquer tarefa.

## 1. Objetivo do projeto

O repositório implementa o projeto acadêmico Estética DG93, desenvolvido no PI-II do Centro Universitário Senac. O sistema possui frontend, backend e banco de dados para funcionalidades relacionadas à estética e ao gerenciamento de agendamentos.

Não presuma regras de negócio que não estejam documentadas no código, no banco ou em requisitos fornecidos pela equipe.

## 2. Tecnologias conhecidas

- Frontend: React.js.
- Backend: PHP, organizado em controllers e models.
- Banco de dados: MySQL.
- Ambiente local usado pela equipe: XAMPP, com o projeto dentro de `htdocs`.
- Repositório: `iamguiss/senac-pi2-esteticadg93`, branch principal `main`.

Antes de instalar dependências, alterar versões ou introduzir bibliotecas, confira os arquivos de configuração existentes (`package.json`, configurações PHP e scripts SQL). Preserve as versões e padrões atuais, salvo solicitação expressa.

## 3. Como trabalhar neste repositório

1. Comece entendendo a estrutura real das pastas e os arquivos envolvidos na tarefa.
2. Leia os arquivos relacionados antes de propor ou aplicar alterações.
3. Faça mudanças pequenas, focadas e compatíveis com a arquitetura existente.
4. Preserve nomes, contratos, formatos de resposta da API e comportamentos já utilizados pelo frontend.
5. Não reescreva módulos inteiros quando uma correção localizada for suficiente.
6. Não invente endpoints, tabelas, colunas, regras de negócio ou dados.
7. Se faltar informação importante, explique a dúvida e peça esclarecimento antes de fazer uma alteração arriscada.
8. Ao terminar, informe quais arquivos foram alterados, o motivo e quais verificações foram executadas.

## 4. Segurança e preservação

- Nunca execute `git reset --hard`, `git clean -fd` ou comandos que descartem alterações sem autorização explícita.
- Antes de qualquer operação Git que possa afetar o trabalho existente, verifique `git status`.
- Não sobrescreva alterações locais ou de outros integrantes.
- Não faça commits, pushes, merges ou publicação em produção sem pedido/autorização explícita.
- Não exponha senhas, tokens, credenciais, dados pessoais ou configurações privadas.
- Não coloque credenciais reais no código. Use o mecanismo de configuração já adotado pelo projeto.
- Valide dados recebidos no backend; não confie apenas na validação do frontend.
- Em operações SQL, use consultas preparadas e os padrões de acesso a dados já existentes.
- Em operações que alterem dados, verifique autenticação, autorização e integridade das informações.

## 5. Backend PHP

A estrutura conhecida utiliza controllers e models. Alguns arquivos já identificados incluem:

- Controllers: `cadastrarAgendamento.php`, `cancelarAgendamento.php`, `meusAgendamentos.php`, `alterarStatus.php`, `dashboard.php`, `listarAgendamentos.php`, `listarClientes.php`, `login.php`, `remarcarAgendamento.php`, `servico.php` e `usuario.php`.
- Models: `Agendamento.php` e `Usuario.php`.

Essa lista é uma referência inicial. Confirme os caminhos e a estrutura atuais no repositório.

Ao revisar ou alterar o backend:
- Confira método HTTP, entrada, validação, autenticação e autorização.
- Mantenha respostas JSON consistentes com o que o frontend espera.
- Trate erros sem revelar detalhes internos ou credenciais.
- Confira códigos HTTP apropriados.
- Evite duplicar regras de negócio entre controllers.
- Use caminhos de inclusão robustos, compatíveis com a estrutura real.
- Não altere contratos da API sem verificar todos os consumidores.

## 6. Agendamentos

O sistema possui funcionalidades relacionadas a cadastro, consulta, cancelamento, remarcação e alteração de status.

Antes de alterar esse fluxo:
- Identifique os estados/status realmente utilizados no banco e no código.
- Verifique as transições permitidas e impeça transições inválidas.
- Verifique se datas e horários são válidos e se regras de passado, disponibilidade e conflito estão implementadas conforme os requisitos reais.
- Garanta que operações concorrentes não causem alterações inconsistentes.
- Confira se o usuário autenticado pode visualizar ou alterar aquele agendamento.
- Preserve o comportamento esperado pelo frontend.

Não invente uma lista de status permitidos: confirme-a no banco, no código e nos requisitos.

## 7. Banco de dados MySQL

- Leia o SQL atual antes de propor alterações de schema.
- Não execute comandos destrutivos, como `DROP DATABASE`, `DROP TABLE` ou exclusões em massa.
- Prefira migrações incrementais e reversíveis, quando possível.
- Confira chaves primárias, estrangeiras, índices, restrições e tipos de dados.
- Garanta que as alterações sejam compatíveis com models e controllers.
- Não presuma que o banco local contém dados descartáveis.

## 8. Frontend React

Antes de alterar componentes ou chamadas à API:
- Confira a organização atual, rotas, componentes, estilos e dependências.
- Preserve o padrão visual e a navegação existentes.
- Verifique estados de carregamento, sucesso, erro e ausência de dados.
- Valide formulários no frontend para melhorar a experiência, mantendo a validação definitiva no backend.
- Confira nomes dos campos e formatos de resposta esperados pela API.
- Evite adicionar dependências quando a funcionalidade puder ser implementada com o que já existe.

## 9. Integração e testes

Não declare uma funcionalidade como testada só porque o código parece correto.

Quando possível:
1. Execute verificações estáticas e de sintaxe disponíveis.
2. Confira frontend e backend separadamente.
3. Teste endpoints com os métodos e dados esperados.
4. Teste autenticação e permissões.
5. Teste os fluxos principais de agendamento.
6. Teste a integração real entre React, PHP e MySQL.
7. Registre o que foi testado, o resultado e o que ficou pendente.

Se o ambiente, banco ou credenciais não estiverem disponíveis, informe que o teste não foi executado. Nunca invente resultados.

## 10. Formato esperado das respostas do agente

Para cada tarefa, apresente:
- Diagnóstico: o que encontrou e onde.
- Risco/impacto: o que pode ser afetado.
- Plano: o que pretende mudar.
- Alterações: arquivos modificados e resumo.
- Verificações: comandos e testes realmente executados.
- Pendências: o que depende da equipe ou de ambiente externo.

Em auditorias, primeiro produza uma lista de achados classificados por gravidade; só corrija depois de autorização ou quando a solicitação pedir explicitamente a correção.

## 11. Regra final

A prioridade é manter o projeto funcional, seguro e compreensível para a equipe acadêmica. Não faça mudanças grandes, destrutivas ou fora do escopo apenas para “modernizar” o código.
