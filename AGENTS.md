# AGENTS.md --- PI-II \| Estética DG93

Este arquivo reúne o contexto do produto, a documentação técnica, o
planejamento de tarefas e as instruções para agentes de IA que analisam
ou alteram este repositório. Leia estas orientações antes de executar
qualquer tarefa.

------------------------------------------------------------------------

# PARTE I --- PRD: PRODUCT REQUIREMENTS DOCUMENT

## 1. Visão geral do produto

A Estética DG93 é uma aplicação web acadêmica desenvolvida no Projeto
Integrador II do Centro Universitário Senac. O sistema oferece recursos
para consulta de serviços, realização e acompanhamento de agendamentos e
administração das informações da aplicação.

A solução possui áreas destinadas a clientes e administradores. O
objetivo é centralizar informações e apoiar a organização dos
atendimentos.

## 2. Problema

A organização de serviços e atendimentos pode depender de controles
manuais e informações distribuídas. Isso pode dificultar a consulta dos
serviços, o acompanhamento dos agendamentos e a identificação de
horários já ocupados.

A aplicação busca reunir essas operações em um sistema web, com acesso
conforme o perfil do usuário.

## 3. Objetivos

-   Facilitar a consulta de serviços e preços.
-   Permitir que clientes realizem e acompanhem agendamentos.
-   Disponibilizar operações de cancelamento e solicitação de
    remarcação.
-   Verificar a disponibilidade de horários e reduzir conflitos.
-   Oferecer recursos administrativos para gerenciamento de serviços e
    acompanhamento de clientes e agendamentos.

## 4. Público-alvo e perfis

### Cliente

Pessoa que utiliza o sistema para consultar serviços e gerenciar seus
próprios agendamentos.

### Administrador

Usuário responsável por acompanhar agendamentos, consultar clientes e
gerenciar os serviços cadastrados.

Os perfis e permissões efetivos devem ser conferidos no banco de dados e
nos controllers. Não presuma permissões além das implementadas.

## 5. Funcionalidades do produto

### 5.1. Cadastro e autenticação

-   Cadastro de clientes.
-   Login e logout.
-   Autenticação baseada em sessão PHP.
-   Separação de acesso por perfil.
-   Armazenamento de senhas utilizando hash.

### 5.2. Serviços

-   Listagem de serviços ativos.
-   Consulta de serviços disponíveis para agendamento.
-   Cadastro de serviços pela administração.
-   Edição de serviços.
-   Exclusão de serviços.
-   Ativação e desativação de serviços.

### 5.3. Agendamentos

-   Cadastro de agendamentos por clientes autenticados.
-   Consulta dos próprios agendamentos.
-   Visualização de detalhes.
-   Verificação de disponibilidade de data e horário.
-   Verificação de conflitos com horários ocupados.
-   Cancelamento de agendamentos.
-   Solicitação de remarcação com verificação de disponibilidade.
-   Alteração de status pela administração.

### 5.4. Área administrativa

-   Dashboard administrativo.
-   Listagem e acompanhamento de agendamentos.
-   Consulta de clientes cadastrados.
-   Gerenciamento de serviços.
-   Visualização de detalhes dos atendimentos.

## 6. Regras de negócio conhecidas

As regras abaixo refletem o comportamento identificado no código e no
banco durante a análise do projeto. Antes de alterar qualquer regra,
confira a implementação atual.

-   O sistema diferencia os perfis `cliente` e `admin`.
-   A autenticação é baseada em sessão PHP.
-   A senha é verificada com `password_verify` e cadastrada utilizando
    `password_hash`.
-   O login regenera o identificador da sessão.
-   A sessão guarda o identificador do usuário e seu perfil.
-   A verificação de sessão consulta o usuário e compara o perfil
    armazenado na sessão com o perfil atual no banco.
-   O cadastro de agendamento utiliza o usuário autenticado na sessão.
-   A consulta de agendamentos do cliente é vinculada ao identificador
    do usuário autenticado.
-   A verificação de conflito de horário desconsidera agendamentos com
    status `CANCELADO` e `NEGADO`.
-   O cadastro de agendamento verifica se o serviço está ativo e se o
    horário está disponível.
-   A validação de autorização deve ocorrer no backend; a proteção de
    páginas no frontend não substitui essa verificação.

### Status identificados

Os valores encontrados no SQL de demonstração e na lógica da aplicação
incluem `AGUARDANDO_CONFIRMACAO`, `APROVADO`, `NEGADO`, `EM_ANDAMENTO`,
`CONCLUIDO` e `CANCELADO`.

As transições estão definidas no método `statusAtual()` de
`backend/models/Agendamento.php`. Consulte esse método e o SQL antes de
alterar valores ou transições. Não crie novos status sem requisito
explícito.

## 7. Limites e cuidados do produto

-   Não presumir funcionalidades que não estejam implementadas ou
    documentadas.
-   Não afirmar que existe pagamento online, notificações automáticas ou
    integração com serviços externos sem evidência no repositório.
-   Não presumir regras de duração de serviços, antecedência mínima ou
    expediente se não estiverem documentadas.
-   Não divulgar dados reais de clientes ou credenciais.

------------------------------------------------------------------------

# PARTE II --- TECH: DOCUMENTAÇÃO TÉCNICA

## 8. Stack tecnológica

  Tecnologia     Responsabilidade
  -------------- ---------------------------------------------------------------
  HTML5          Estrutura das páginas
  CSS3           Estilização e layout das interfaces
  JavaScript     Interações, validações de interface e chamadas HTTP
  PHP            Processamento no servidor, autenticação e regras da aplicação
  MySQL          Persistência dos dados
  PDO            Acesso ao banco por consultas preparadas
  XAMPP          Ambiente local de desenvolvimento
  Git e GitHub   Versionamento e colaboração

O frontend identificado neste projeto utiliza HTML, CSS e JavaScript.

## 9. Arquitetura da aplicação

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

### Fluxo de comunicação

1.  O usuário interage com uma página HTML.
2.  O JavaScript envia uma requisição HTTP para um controller PHP,
    normalmente usando `fetch()`.
3.  O controller recebe os dados, valida a entrada e verifica
    autenticação e autorização conforme o endpoint.
4.  O model executa a consulta ou operação no banco de dados.
5.  O backend retorna uma resposta, normalmente em JSON, com o código
    HTTP correspondente.
6.  O frontend interpreta a resposta e atualiza a interface.

## 10. Estrutura de diretórios

Estrutura principal identificada:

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
│   │   └── js/
│   │       └── components/
│   └── cliente/
├── AGENTS.md
└── README.md
```

A árvore é uma visão resumida. Consulte o repositório para confirmar os
caminhos e arquivos existentes antes de editar.

### Responsabilidade das pastas

-   `frontend/`: páginas e recursos da interface.
-   `frontend/admin/`: páginas da área administrativa.
-   `frontend/cliente/`: páginas da área do cliente.
-   `frontend/assets/`: recursos compartilhados, incluindo JavaScript e
    estilos.
-   `backend/config/`: configuração e conexão com o banco.
-   `backend/controllers/`: endpoints que recebem e coordenam
    requisições.
-   `backend/models/`: consultas e operações de dados.
-   `database/`: scripts SQL.
-   `docs/`: documentação complementar.

## 11. Frontend

O frontend é construído com HTML, CSS e JavaScript.

Responsabilidades:

-   Exibir páginas e formulários.
-   Controlar interações e etapas dos fluxos.
-   Realizar validações para melhorar a experiência do usuário.
-   Enviar requisições ao backend.
-   Interpretar respostas JSON e apresentar mensagens de retorno.
-   Organizar a navegação conforme o perfil.

### Arquivos JavaScript compartilhados identificados

-   `frontend/assets/js/auth.js`: autenticação, chamadas relacionadas à
    sessão e proteção de páginas.
-   `frontend/assets/js/utils.js`: funções utilitárias compartilhadas.
-   `frontend/assets/js/components/sidebar.js`: renderização da
    navegação conforme o perfil.
-   `frontend/assets/js/components/toast.js`: mensagens de retorno.
-   `frontend/assets/js/components/modal.js`: controle de modais.

### Base da API

No arquivo `frontend/assets/js/auth.js`, a base identificada para os
controllers é:

``` javascript
const API_BASE = "/senac-pi2-esteticadg93/backend/controllers";
```

Antes de modificar esse caminho, verifique todas as páginas e scripts
que utilizam a configuração.

## 12. Backend PHP

O backend utiliza PHP e está organizado em controllers e models.

### Controllers

Os controllers recebem requisições HTTP, verificam os dados de entrada,
coordenam as regras de fluxo e retornam respostas ao frontend.

Arquivos identificados durante a análise incluem:

-   `cadastrarAgendamento.php`
-   `cancelarAgendamento.php`
-   `meusAgendamentos.php`
-   `alterarStatus.php`
-   `dashboard.php`
-   `listarAgendamentos.php`
-   `listarAgendamentosPendentes.php`
-   `listarClientes.php`
-   `login.php`
-   `remarcarAgendamento.php`
-   `servico.php`
-   `usuario.php`
-   `verificar-sessao.php`

A lista é uma referência e não substitui a conferência da árvore atual
do repositório.

### Models

Models identificados:

-   `Agendamento.php`
-   `Usuario.php`
-   `Servico.php`
-   `Dashboard.php`

Confirme nomes, métodos e caminhos atuais antes de utilizá-los ou
alterá-los.

### Autenticação e autorização

-   `login.php` recebe as credenciais, busca o usuário, verifica a senha
    e inicia a sessão.
-   `verificar-sessao.php` valida a existência da sessão e confere os
    dados do usuário no banco.
-   `auth.js` mantém a comunicação do frontend com os endpoints de
    autenticação.
-   A proteção de navegação no frontend não substitui a autorização no
    backend.
-   Endpoints administrativos devem validar a sessão e o perfil
    autorizado no servidor.

Códigos HTTP relevantes:

-   `401`: requisição sem autenticação válida.
-   `403`: usuário autenticado sem permissão para a operação.

Não assuma que todos os endpoints possuem o mesmo nível de autorização.
Confira cada controller.

## 13. Banco de dados

O banco utilizado é MySQL. O script principal identificado é
`database/database.sql`.

### Tabelas identificadas

  Tabela          Finalidade
  --------------- ------------------------------------------
  `usuarios`      Armazena dados de usuários e seus perfis
  `servicos`      Armazena os serviços oferecidos
  `agendamento`   Armazena os agendamentos e seus vínculos

### Relacionamentos identificados

-   `agendamento.id_user` referencia `usuarios.id_user`.
-   `agendamento.id_service` referencia `servicos.id_service`.

Consulte `database/database.sql` e `docs/BANCO_DE_DADOS.md` para
conferir tipos, restrições e demais detalhes do schema.

## 14. Ambiente local

O ambiente de desenvolvimento utilizado pela equipe é o XAMPP.

1.  Colocar o projeto no diretório `htdocs`.
2.  Iniciar Apache e MySQL pelo painel do XAMPP.
3.  Importar `database/database.sql` pelo phpMyAdmin.
4.  Conferir a configuração de conexão existente em `backend/config/`.
5.  Acessar a aplicação pelo endereço local correspondente à pasta do
    projeto.

Não invente nomes de arquivos de configuração, credenciais ou valores de
conexão. Confira o ambiente antes de orientar alterações.

## 15. Segurança e qualidade técnica

-   Senhas devem ser armazenadas com hash, nunca em texto puro.
-   Consultas SQL devem utilizar os padrões preparados já adotados pelo
    projeto.
-   Dados recebidos pelo backend precisam ser validados.
-   A autorização deve ser verificada no servidor.
-   Mensagens de erro não devem revelar credenciais ou detalhes
    internos.
-   Não publicar dados pessoais reais, tokens ou senhas.
-   Alterações de schema precisam ser compatíveis com models e
    controllers.
-   Não alterar contratos da API sem conferir todos os consumidores no
    frontend.

------------------------------------------------------------------------

# PARTE III --- TASKS: PLANEJAMENTO E ACOMPANHAMENTO

## 16. Funcionalidades e atividades concluídas

A lista reúne funcionalidades identificadas e testadas pela equipe
durante o desenvolvimento. Não significa que todos os cenários possíveis
tenham sido testados.

### Cadastro e autenticação

-   [x] Cadastro de clientes.
-   [x] Login e logout.
-   [x] Autenticação por sessão.
-   [x] Separação de navegação por perfil.
-   [x] Verificação de sessão.

### Serviços

-   [x] Listagem de serviços.
-   [x] Cadastro de serviços.
-   [x] Edição de serviços.
-   [x] Exclusão de serviços.
-   [x] Ativação e desativação de serviços.

### Agendamentos

-   [x] Cadastro de agendamentos.
-   [x] Listagem dos agendamentos do cliente.
-   [x] Consulta de detalhes.
-   [x] Verificação de disponibilidade.
-   [x] Verificação de conflitos de horário.
-   [x] Cancelamento.
-   [x] Solicitação de remarcação.
-   [x] Fluxos administrativos de acompanhamento e alteração de status.

### Outras telas

-   [x] Página inicial com serviços ativos.
-   [x] Página de serviços.
-   [x] Dashboard do cliente.
-   [x] Perfil do cliente.
-   [x] Dashboard administrativo.
-   [x] Listagem de clientes.
-   [x] Gerenciamento administrativo de serviços e agendamentos.

## 17. Melhorias e pontos de atenção

Os itens abaixo são pontos de revisão ou evolução, não afirmações de que
o sistema esteja quebrado.

-   [ ] Conferir se todas as telas e links estão acessíveis no ambiente
    final.
-   [ ] Revisar mensagens e validações dos formulários.
-   [ ] Executar roteiro completo de testes de ponta a ponta.
-   [ ] Revisar responsividade em diferentes tamanhos de tela.
-   [ ] Conferir se os documentos e imagens da entrega estão presentes
    no repositório.
-   [ ] Revisar a consistência entre README, documentação técnica, SQL e
    implementação.
-   [ ] Conferir permissões de todos os endpoints sensíveis.

Registre novos itens com descrição, responsável, prioridade e situação
quando a equipe definir essas informações. Não invente responsáveis,
prazos ou resultados de testes.

## 18. Como registrar tarefas

Estados sugeridos:

-   `Pendente`: ainda não iniciada.
-   `Em andamento`: em execução.
-   `Concluída`: implementada e verificada conforme o escopo.
-   `Bloqueada`: depende de informação, acesso ou atividade externa.

Ao marcar uma tarefa como concluída, informe a evidência ou verificação
realizada sempre que possível.

------------------------------------------------------------------------

# PARTE IV --- USO DE INTELIGÊNCIA ARTIFICIAL

## 19. Ferramenta utilizada

**ChatGPT, da OpenAI.**

Durante o desenvolvimento da Estética DG93, o ChatGPT foi utilizado como
ferramenta de apoio técnico ao longo de diferentes etapas do projeto.

A IA auxiliou especialmente em partes específicas do desenvolvimento de
páginas e funcionalidades, com destaque para JavaScript e CSS. Também
foi utilizada para analisar códigos, compreender erros e identificar
quais trechos precisavam de ajustes.

### Formas de utilização

-   **JavaScript:** auxílio na compreensão, construção e ajuste de
    funcionalidades, eventos, interações e chamadas ao backend.
-   **CSS:** apoio na estilização das páginas, organização visual,
    layout e ajustes de interface.
-   **Análise de erros:** leitura de trechos de código e mensagens de
    erro para ajudar a localizar problemas, compreender suas possíveis
    causas e indicar pontos que poderiam ser alterados.
-   **PHP e integração:** apoio na compreensão do fluxo entre frontend,
    controllers, models e banco de dados.
-   **Organização do código:** sugestões de melhoria, legibilidade e
    boas práticas.
-   **Documentação:** auxílio na elaboração, revisão e organização dos
    documentos do projeto.

### Forma de utilização e responsabilidade da equipe

O desenvolvimento foi realizado pela equipe com auxílio do ChatGPT em
partes do processo, principalmente quando surgiam dificuldades técnicas,
necessidade de compreender determinado trecho de código ou identificar
onde uma correção deveria ser feita.

As respostas da ferramenta foram utilizadas como apoio para análise e
orientação. Os integrantes permaneceram responsáveis por avaliar as
sugestões, adaptar o que fosse necessário ao projeto e verificar o
comportamento das alterações realizadas.

O ChatGPT não deve ser apresentado como autor integral da aplicação. Seu
papel foi o de ferramenta auxiliar no processo de desenvolvimento e
aprendizagem da equipe.

------------------------------------------------------------------------

# PARTE V --- INSTRUÇÕES PARA AGENTES DE IA

## 20. Objetivo das instruções

Este arquivo orienta agentes de IA que analisam, explicam, documentam ou
alteram este repositório. As instruções devem ser seguidas em conjunto
com o código, o banco de dados e os requisitos fornecidos pela equipe.

Não presuma regras de negócio que não estejam documentadas no código, no
banco ou em requisitos fornecidos pela equipe.

## 21. Como trabalhar neste repositório

1.  Comece entendendo a estrutura real das pastas e os arquivos
    envolvidos na tarefa.
2.  Leia os arquivos relacionados antes de propor ou aplicar alterações.
3.  Faça mudanças pequenas, focadas e compatíveis com a arquitetura
    existente.
4.  Preserve nomes, contratos, formatos de resposta da API e
    comportamentos já utilizados pelo frontend.
5.  Não reescreva módulos inteiros quando uma correção localizada for
    suficiente.
6.  Não invente endpoints, tabelas, colunas, regras de negócio ou dados.
7.  Se faltar informação importante, explique a dúvida e peça
    esclarecimento antes de fazer uma alteração arriscada.
8.  Ao terminar, informe quais arquivos foram alterados, o motivo e
    quais verificações foram executadas.

## 22. Segurança e preservação

-   Nunca execute `git reset --hard`, `git clean -fd` ou comandos que
    descartem alterações sem autorização explícita.
-   Antes de qualquer operação Git que possa afetar o trabalho
    existente, verifique `git status`.
-   Não sobrescreva alterações locais ou de outros integrantes.
-   Não faça commits, pushes, merges ou publicação em produção sem
    pedido ou autorização explícita.
-   Não exponha senhas, tokens, credenciais, dados pessoais ou
    configurações privadas.
-   Não coloque credenciais reais no código. Use o mecanismo de
    configuração já adotado pelo projeto.
-   Valide dados recebidos no backend; não confie apenas na validação do
    frontend.
-   Em operações SQL, use consultas preparadas e os padrões de acesso a
    dados já existentes.
-   Em operações que alterem dados, verifique autenticação, autorização
    e integridade das informações.

## 23. Orientações para o backend PHP

-   Confira método HTTP, entrada, validação, autenticação e autorização.
-   Mantenha respostas JSON consistentes com o que o frontend espera.
-   Trate erros sem revelar detalhes internos ou credenciais.
-   Confira códigos HTTP apropriados.
-   Evite duplicar regras de negócio entre controllers.
-   Use caminhos de inclusão robustos, compatíveis com a estrutura real.
-   Não altere contratos da API sem verificar todos os consumidores.

## 24. Orientações para agendamentos

-   Identifique os status realmente utilizados no banco e no código.
-   Verifique as transições permitidas e impeça transições inválidas.
-   Verifique se datas e horários são válidos e se as regras de
    disponibilidade e conflito estão implementadas conforme os
    requisitos reais.
-   Considere operações concorrentes para evitar alterações
    inconsistentes.
-   Confira se o usuário autenticado pode visualizar ou alterar aquele
    agendamento.
-   Preserve o comportamento esperado pelo frontend.

Não invente uma lista de status permitidos. Confirme-a no banco, no
código e nos requisitos.

## 25. Orientações para o banco MySQL

-   Leia o SQL atual antes de propor alterações de schema.
-   Não execute comandos destrutivos, como `DROP DATABASE`, `DROP TABLE`
    ou exclusões em massa.
-   Prefira migrações incrementais e reversíveis, quando possível.
-   Confira chaves primárias, estrangeiras, índices, restrições e tipos
    de dados.
-   Garanta que as alterações sejam compatíveis com models e
    controllers.
-   Não presuma que o banco local contém dados descartáveis.

## 26. Orientações para o frontend

-   Confira a organização atual, páginas, componentes, estilos e
    dependências.
-   Preserve o padrão visual e a navegação existentes.
-   Verifique estados de carregamento, sucesso, erro e ausência de dados
    quando aplicável.
-   Valide formulários no frontend para melhorar a experiência, mantendo
    a validação definitiva no backend.
-   Confira nomes dos campos e formatos de resposta esperados pela API.
-   Evite adicionar dependências quando a funcionalidade puder ser
    implementada com o que já existe.
-   Preserve a separação entre HTML, CSS e JavaScript adotada no
    projeto.

## 27. Integração e testes

Não declare uma funcionalidade como testada só porque o código parece
correto.

Quando possível:

1.  Execute verificações estáticas e de sintaxe disponíveis.
2.  Confira frontend e backend separadamente.
3.  Teste endpoints com os métodos e dados esperados.
4.  Teste autenticação e permissões.
5.  Teste os fluxos principais de agendamento.
6.  Teste a integração real entre frontend, PHP e MySQL.
7.  Registre o que foi testado, o resultado e o que ficou pendente.

Se o ambiente, banco ou credenciais não estiverem disponíveis, informe
que o teste não foi executado. Nunca invente resultados.

## 28. Formato esperado das respostas do agente

Para cada tarefa, apresente:

-   **Diagnóstico:** o que encontrou e onde.
-   **Risco/impacto:** o que pode ser afetado.
-   **Plano:** o que pretende mudar.
-   **Alterações:** arquivos modificados e resumo.
-   **Verificações:** comandos e testes realmente executados.
-   **Pendências:** o que depende da equipe ou de ambiente externo.

Em auditorias, primeiro produza uma lista de achados classificados por
gravidade; só corrija depois de autorização ou quando a solicitação
pedir explicitamente a correção.

## 29. Regra final

A prioridade é manter o projeto funcional, seguro e compreensível para a
equipe acadêmica. Não faça mudanças grandes, destrutivas ou fora do
escopo apenas para modernizar o código. Toda alteração deve respeitar a
implementação existente, os requisitos confirmados e a capacidade da
equipe de compreender e apresentar o que foi desenvolvido.
