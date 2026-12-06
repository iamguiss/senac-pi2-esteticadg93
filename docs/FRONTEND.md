# Documentação técnica — Front-end | Estética DG93

## 1. Visão geral

O front-end da Estética DG93 é implementado com HTML5, CSS3 e JavaScript. A interface é organizada em páginas públicas, páginas da área do cliente e páginas administrativas. O navegador apresenta as telas e utiliza JavaScript para interações, validações de interface e comunicação HTTP com os endpoints PHP.

## 2. Organização dos arquivos

```text
frontend/
├── index.html
├── sobre.html
├── servicos.html
├── login.html
├── cadastro.html
├── cliente/
│   ├── dashboard.html
│   ├── agendar.html
│   ├── agendamentos.html
│   ├── agendamento-detalhes.html
│   └── perfil.html
├── admin/
│   ├── dashboard.html
│   ├── clientes.html
│   ├── agendamentos.html
│   ├── agendamento-detalhes.html
│   └── servicos.html
└── assets/
    ├── css/
    │   ├── variables.css
    │   ├── base.css
    │   ├── components.css
    │   └── pages/
    ├── js/
    │   ├── auth.js
    │   ├── utils.js
    │   ├── components/
    │   └── data/
    └── img/
```

## 3. Áreas e páginas

### Área pública
- `index.html`: página inicial.
- `sobre.html`: apresentação institucional.
- `servicos.html`: consulta ao catálogo de serviços.
- `login.html`: autenticação.
- `cadastro.html`: cadastro de usuário.

### Área do cliente
- `cliente/dashboard.html`: painel do cliente.
- `cliente/agendar.html`: formulário de solicitação de agendamento.
- `cliente/agendamentos.html`: listagem dos agendamentos do cliente.
- `cliente/agendamento-detalhes.html`: detalhes de um agendamento.
- `cliente/perfil.html`: consulta/edição dos dados de perfil.

### Área administrativa
- `admin/dashboard.html`: indicadores e visão geral.
- `admin/clientes.html`: consulta de clientes.
- `admin/agendamentos.html`: acompanhamento de agendamentos.
- `admin/agendamento-detalhes.html`: detalhes e ações administrativas.
- `admin/servicos.html`: gerenciamento de serviços.

## 4. Estilos e identidade visual

Os tokens de design estão em `assets/css/variables.css`. As cores de marca encontradas no código são:
- Preto: `#000000`
- Vermelho DG93: `#E30613`
- Vermelho escuro: `#B10510`
- Branco: `#FFFFFF`
- Cinza metálico: `#A6A6A6`
- Grafite: `#262626`

A tipografia definida é Inter, com alternativas de sistema. O arquivo também define escala de espaçamento em múltiplos de 4 px, raios de borda, largura máxima de conteúdo e largura de referência da sidebar. `base.css` reúne regras gerais e `components.css` concentra padrões reutilizáveis.

## 5. JavaScript e componentes

Os scripts são organizados por responsabilidade:
- `auth.js`: funções relacionadas à autenticação e sessão no front-end.
- `utils.js`: utilitários compartilhados.
- `components/navbar.js`: navegação.
- `components/footer.js`: rodapé.
- `components/sidebar.js`: navegação lateral.
- `components/modal.js`: diálogos/modais.
- `components/toast.js`: mensagens temporárias.
- `data/mock-data.js` e `data/store.js`: dados e armazenamento auxiliares usados por partes da interface.

A presença de módulos de dados simulados exige distinguir, em cada fluxo, se a tela utiliza dados reais da API ou dados locais/mock. Não se deve afirmar que todos os componentes estão integrados ao banco sem validar o fluxo correspondente.

## 6. Comunicação com o back-end

A comunicação ocorre por requisições HTTP a controllers PHP, utilizando `fetch()` e respostas JSON nos fluxos integrados. O front-end envia dados de formulários e apresenta o resultado retornado pela API. A autenticação utiliza a sessão PHP mantida pelo servidor; a interface pode consultar o endpoint de verificação de sessão.

## 7. Acessibilidade e experiência

Recomenda-se manter:
- rótulos associados aos campos;
- mensagens de validação próximas ao campo correspondente;
- contraste suficiente entre texto e fundo;
- foco de teclado visível;
- feedback de carregamento, sucesso e erro;
- confirmação antes de ações destrutivas;
- navegação consistente entre as áreas.

Essas diretrizes são recomendações de manutenção e não uma declaração de que todos os critérios foram auditados.

## 8. Execução

Consulte `docs/INSTALACAO.md` para configuração do ambiente local e `README.md` para visão geral e comandos de execução. O front-end depende da configuração correta da URL da API e do ambiente PHP/MySQL descrito na documentação do projeto.

## 9. Limites desta documentação

Este documento descreve a estrutura de arquivos encontrada no pacote revisado. A existência de uma página ou script não comprova, isoladamente, que todo o fluxo esteja operacional. A integração deve ser validada por testes funcionais no ambiente configurado.
