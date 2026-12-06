# Documentação do banco de dados — Estética DG93

## 1. Identificação

- Banco: `estetica_dg93`
- SGBD: MySQL
- Script de referência: `database/database.sql`
- Modelo relacional identificado: três tabelas (`usuarios`, `servicos` e `agendamento`).

## 2. Schema

### Tabela `usuarios`

| Campo | Tipo | Nulo | Chave/Regra | Descrição |
|---|---|---:|---|---|
| `id_user` | INT | Não | PK, AUTO_INCREMENT | Identificador do usuário |
| `nome` | VARCHAR(50) | Não | — | Nome |
| `email` | VARCHAR(100) | Não | UNIQUE | E-mail de acesso |
| `senha` | VARCHAR(255) | Não | — | Hash da senha |
| `cpf` | VARCHAR(15) | Não | UNIQUE | CPF |
| `sexo` | VARCHAR(13) | Sim | — | Informação cadastral opcional |
| `perfil` | VARCHAR(10) | Não | — | Perfil (`cliente` ou `admin`) |

### Tabela `servicos`

| Campo | Tipo | Nulo | Chave/Regra | Descrição |
|---|---|---:|---|---|
| `id_service` | INT | Não | PK, AUTO_INCREMENT | Identificador do serviço |
| `nome_servico` | VARCHAR(50) | Não | — | Nome do serviço |
| `preco` | DECIMAL(10,2) | Não | — | Preço cadastrado |
| `ativo` | BOOLEAN | Não | — | Indica se está ativo |
| `categoria` | VARCHAR(50) | Não | — | Categoria do serviço |

### Tabela `agendamento`

| Campo | Tipo | Nulo | Chave/Regra | Descrição |
|---|---|---:|---|---|
| `id_agendamento` | INT | Não | PK, AUTO_INCREMENT | Identificador do agendamento |
| `id_user` | INT | Não | FK → `usuarios.id_user` | Cliente associado |
| `id_service` | INT | Não | FK → `servicos.id_service` | Serviço solicitado |
| `status` | VARCHAR(30) | Não | — | Situação do agendamento |
| `data` | DATE | Não | — | Data solicitada |
| `hora` | TIME | Não | — | Horário solicitado |
| `local` | VARCHAR(150) | Não | — | Local do atendimento |

## 3. Dicionário de dados

### `usuarios`
- `id_user`: chave técnica usada para identificar cada conta e relacionar agendamentos.
- `nome`: nome apresentado nas consultas e telas.
- `email`: identificador de login; a restrição UNIQUE impede duplicidade no banco.
- `senha`: campo destinado ao hash, não à senha em texto puro.
- `cpf`: documento cadastral com restrição UNIQUE.
- `sexo`: campo opcional conforme o schema.
- `perfil`: identifica o tipo de acesso utilizado pela aplicação.

### `servicos`
- `id_service`: chave técnica do serviço.
- `nome_servico`: nome exibido no catálogo e nos agendamentos.
- `preco`: valor monetário com duas casas decimais.
- `ativo`: sinaliza disponibilidade do serviço para uso.
- `categoria`: agrupamento dos serviços.

### `agendamento`
- `id_agendamento`: chave técnica do agendamento.
- `id_user`: associa o agendamento ao usuário.
- `id_service`: associa o agendamento ao serviço.
- `status`: registra a situação atual.
- `data` e `hora`: registram a data e o horário solicitados.
- `local`: registra o local informado para o atendimento.

## 4. Relacionamentos e cardinalidade

- Um usuário pode possuir vários agendamentos: `usuarios (1) — (N) agendamento`.
- Um serviço pode estar associado a vários agendamentos: `servicos (1) — (N) agendamento`.
- Cada agendamento referencia um usuário e um serviço.

## 5. MER — Modelo Entidade-Relacionamento

Entidades do domínio:
- **Usuário**: representa clientes e administradores.
- **Serviço**: representa os serviços oferecidos.
- **Agendamento**: registra a solicitação de atendimento e conecta usuário e serviço.

Relacionamentos:
- Usuário realiza Agendamento (1:N).
- Serviço é selecionado em Agendamento (1:N).

## 6. DER — Diagrama Entidade-Relacionamento

O diagrama abaixo representa as tabelas, chaves e cardinalidades identificadas no SQL do projeto.

```mermaid
erDiagram
    USUARIOS ||--o{ AGENDAMENTO : realiza
    SERVICOS ||--o{ AGENDAMENTO : selecionado_em

    USUARIOS {
        INT id_user PK
        VARCHAR nome
        VARCHAR email UK
        VARCHAR senha
        VARCHAR cpf UK
        VARCHAR sexo
        VARCHAR perfil
    }

    SERVICOS {
        INT id_service PK
        VARCHAR nome_servico
        DECIMAL preco
        BOOLEAN ativo
        VARCHAR categoria
    }

    AGENDAMENTO {
        INT id_agendamento PK
        INT id_user FK
        INT id_service FK
        VARCHAR status
        DATE data
        TIME hora
        VARCHAR local
    }
```

## 7. Regras e integridade identificadas

- `usuarios.id_user`, `servicos.id_service` e `agendamento.id_agendamento` são chaves primárias.
- `usuarios.email` e `usuarios.cpf` possuem restrição UNIQUE.
- `agendamento.id_user` referencia `usuarios.id_user`.
- `agendamento.id_service` referencia `servicos.id_service`.
- O schema não declara `CHECK`, índice exclusivo de horário ou regra de cascata explícita.
- A verificação de disponibilidade e a exclusão de estados cancelados/negados são tratadas pela lógica da aplicação; não são uma constraint do schema.

## 8. Status encontrados

`AGUARDANDO_CONFIRMACAO`, `APROVADO`, `NEGADO`, `EM_ANDAMENTO`, `CONCLUIDO` e `CANCELADO`.

Consulte `backend/models/Agendamento.php` para as transições implementadas.

## 9. Diagrama no MySQL Workbench

O DER acima foi documentado a partir do SQL versionado. Para atender especificamente ao item de exportação do MySQL Workbench, abra o Workbench, importe/execute `database/database.sql`, utilize **Database > Reverse Engineer**, selecione o schema `estetica_dg93`, gere o EER Diagram e exporte a imagem em **File > Export > Export as PNG**. Salve o arquivo exportado nesta pasta como `docs/diagrama-workbench.png`.

**Importante:** este pacote não contém um arquivo `.mwb` nem uma imagem exportada pelo MySQL Workbench. O diagrama Mermaid/DER incluído é uma representação documental do schema, não deve ser apresentado como exportação do Workbench.
