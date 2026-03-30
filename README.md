# Dimensa Teste - Operações Financeiras

## Tecnologias utilizadas

- PHP 8
- Laravel 12
- MySQL
- Bootstrap 5
- XAMPP
- IA

## Como executar

1.  **Clone o repositório**
2.  **Configure o `.env`**: Ajuste as credenciais do MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3.  **Instale as dependências**: `composer install` e `npm install && npm run build`.
4.  **Prepare o ambiente**:
    - `php artisan key:generate`
    - `php artisan migrate:fresh --seed` (O seeder cria o usuário administrador).
5.  **Inicie o servidor**: `php artisan serve`.
6.  **Acesse**: `http://127.0.0.1:8000/login`.

## Login

- Usuário gerado pelo seeder:
    - email: `admin@admin.com`
    - senha: `admin`

## Importação de dados

- Tela: `/import`
- CSV autorizado: `cliente_nome`, `cliente_cpf`, `cliente_data_nascimento`, `cliente_sexo`, `cliente_email`, `conveniada_codigo`, `conveniada_nome`, `valor_requerido`, `valor_desembolso`, `valor_total_juros`, `status`, `taxa_juros`, `taxa_mora`, `taxa_multa`, `data_criacao`, `data_pagamento`, `produto`, `parcela_numero`, `parcela_data_vencimento`, `parcela_valor`, `parcela_status`
- O import trata preenchimentos parciais e normaliza status para os valores do fluxo.

## Fluxo de operação + status

- Rota detalhada: `/operacoes/{operacao}`
- Estágios:
    - digitando
    - pre-analise
    - em-analise
    - para-assinatura
    - assinatura-concluida
    - aprovada
    - cancelada
    - pago-ao-cliente

Regras a seguir:

1.  **Segurança de Fluxo**: Somente operações com status `aprovada` que possuem histórico prévio de `assinatura-concluida` podem transitar para `pago-ao-cliente`.
2.  **Imutabilidade**: Após atingir o status `pago-ao-cliente`, a operação é bloqueada para novas edições.
3.  **Auditabilidade**: Toda mudança de status gera um registro automático na tabela `log_statuses` com o usuário responsável e timestamp.
4.  **Data de Pagamento**: O campo `data_pagamento` é atualizado automaticamente para a data atual no momento da finalização.

## Relatórios

- Tela: `/relatorio`
- **Filtros**: Permite combinar Status, Operação, Produto e Conveniada.
- **Exportação**: Suporta CSV e Excel.
- **Cálculo de Valor Presente (VP)**: Calculado dinamicamente para cada parcela na data da exportação.
    - **Atraso** ($d > 0$): $VP = V + (V \cdot m) + (V \cdot \frac{i}{30} \cdot d)$
    - **Adiantamento** ($d < 0$): $VP = \frac{V}{(1 + i)^{\frac{d}{30}}}$
    - _Onde: V=Valor, m=Multa, i=Taxa Operação, j=Juros Mora, d=Dias._

## Decisões Técnicas

- **Eloquent Upsert**: Utilizado na importação para lidar com grandes volumes, permitindo criar ou atualizar registros em uma única instrução SQL por lote.
- **Índices de Banco de Dados**: Aplicados em colunas de busca frequente (`status`, `codigo_operacao`, `cpf`) para garantir consultas rápidas na listagem e relatórios.
- **Database Transactions**: Todas as atualizações de status e logs são encapsuladas em transações para garantir a integridade dos dados (Atomicidade).
- **Geração de Código**: O sistema gera automaticamente o `codigo_operacao` seguindo um padrão sequencial/único, conforme exigido pelo requisito de negócio.
- **Cache de Entidades**: Durante a importação, Clientes e Conveniadas são cacheados em um array para evitar o gargalo de `SELECT` individual por linha de planilha.

## Estrutura de Classes Principais

Para facilitar a revisão técnica, abaixo estão as responsabilidades dos principais componentes:

- **`OperacaoController`**: Gerencia a esteira de operações, aplicando os filtros de busca e a lógica de validação da máquina de estados (ex: travas para `PAGO AO CLIENTE`).
- **`ImportController`**: Contém a inteligência de processamento de alto volume, realizando o parsing do CSV e a persistência em lote.
- **`RelatorioController`**: Responsável por processar os filtros e aplicar as fórmulas financeiras de Valor Presente durante a geração dos arquivos de saída.
- **`Operacao` (Model)**: Entidade central que relaciona as partes interessadas e mantém o estado atual do processo financeiro.
- **`Parcela` (Model)**: Representa os desdobramentos financeiros da operação, sendo o alvo principal dos cálculos de juros e mora.
- **`LogStatus` (Model)**: Implementa a trilha de auditoria, registrando o histórico de mudanças de status, usuário responsável e data.
- **`Cliente` & `Conveniada` (Models)**: Gerenciam os dados cadastrais e as regras de negócio específicas de cada ente.

## Considerações Gerais

- Controle de acesso via middleware `auth`.

## Limitações

- Não validamos todo o CSV do Excel automaticamente; exige um layout com colunas esperadas.
- Não há testes automatizados, apenas validação manual com `php artisan migrate:fresh --seed` + UI.
- Excel export simples com HTML; pode ser substituído por `maatwebsite/excel`.

## Melhorias com mais tempo

- Implementar testes unitários (PHPUnit / Pest).
- Melhorar import com filas (jobs e chunking) para 50k+ registros sem lock.
- Adicionar dashboard com filtros em tempo real, exportações ajustável, páginas API.
- Refatorar status para enum customizado e domain service.
