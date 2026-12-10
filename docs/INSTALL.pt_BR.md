# Instalação e configuração do Recallify

## 1. Requisitos

- Moodle 4.5, 5.0, 5.1, 5.2 ou 5.3, dentro do suporte indicado em `version.php`.
- PHP compatível com a versão do Moodle instalada. O código do plugin usa sintaxe compatível com PHP 8.1, mas isso não reduz os requisitos de PHP do próprio Moodle.
- Banco de dados suportado pelo Moodle. No Moodle 5.3.2, a suíte passou com MariaDB 11.4.14, MySQL 8.4.13 e PostgreSQL 17.12; no Moodle 4.5.16+, passou com MariaDB 11.4.14. SQL Server e os demais ambientes de destino ainda precisam de validação específica.
- Acesso de administrador ao Moodle e permissão para gravar no diretório de módulos.

Confirme os requisitos específicos da sua versão em `docs/REQUIREMENTS.md`. Não instale esta versão beta em produção sem backup, ambiente de homologação e teste de restauração.

## 2. Instalação pelo pacote ZIP

O ZIP contém uma única pasta chamada `recallify`.

### Moodle 4.5

1. Extraia a pasta para `mod/recallify` na raiz do Moodle.
2. O arquivo final deve estar em `mod/recallify/version.php`.
3. Acesse **Administração do site → Notificações** e conclua a atualização do banco de dados.

Pela linha de comando, a partir da raiz do Moodle:

```bash
php admin/cli/upgrade.php --non-interactive
```

### Moodle 5.1 ou posterior

1. Extraia a pasta para `public/mod/recallify` na raiz do Moodle.
2. O arquivo final deve estar em `public/mod/recallify/version.php`.
3. Acesse **Administração do site → Notificações** e conclua a atualização.

Pela linha de comando, a partir da raiz do Moodle:

```bash
php admin/cli/upgrade.php --non-interactive
```

Não copie a pasta para os dois locais. Depois da instalação, limpe os caches do Moodle se a atividade não aparecer imediatamente.

## 3. Configuração global

Em **Administração do site → Plugins → Módulos de atividade → Recallify**, defina os padrões usados por novas atividades:

- **Novos cartões por dia:** padrão `20`; use `0` para impedir a introdução de cartões inéditos.
- **Revisões por dia:** padrão `200`.
- **Etapas de aprendizagem:** padrão `1,10`, em minutos; aceita de um a cinco valores entre 1 e 1440.
- **Intervalo máximo:** padrão `3650` dias; limite aceito de 1 a 36500.

Alterações globais não mudam automaticamente atividades já criadas.

## 4. Criar uma atividade e cartões

1. Entre em um curso e ative a edição.
2. Adicione a atividade **Recallify** ou **Prática espaçada Recallify**.
3. Configure nome, descrição e limites de estudo.
4. Abra **Gerenciar cartões → Adicionar cartão**.
5. Preencha pergunta e resposta. O editor usa o filtro de texto do Moodle; anexos e arquivos incorporados não são suportados nesta versão.
6. Opcionalmente informe etiquetas separadas por vírgula ou marque o cartão como suspenso.
7. Salve e use a busca para localizar cartões por pergunta, resposta ou etiqueta.

Excluir um cartão também exclui os estados e o histórico de revisão daquele cartão para todos os alunos. Suspender preserva os dados, mas impede novas apresentações e respostas.

## 5. Estudo do aluno

1. Abra a atividade e selecione **Estudar agora**.
2. Inicie ou retome uma sessão.
3. Leia a pergunta e selecione **Mostrar resposta**.
4. Escolha **De novo**, **Difícil**, **Bom** ou **Fácil** conforme a própria recordação.
5. Encerre a sessão ao final ou deixe-a ativa para continuar depois.

A resposta só é apresentada após confirmação. O próximo cartão, os limites diários e o horário de disponibilidade são revalidados no servidor. O progresso fica na mesma instalação Moodle e pode ser continuado em outro navegador ou dispositivo do mesmo usuário. Não há sincronização com Anki nem com serviços externos.

## 6. Relatórios e permissões

- `mod/recallify:review`: permite estudar e alterar apenas o próprio progresso.
- `mod/recallify:managecards`: permite criar, editar, suspender e excluir cartões.
- `mod/recallify:viewreports`: permite ver relatórios agregados dos alunos.
- `mod/recallify:addinstance`: permite adicionar a atividade ao curso.
- `mod/recallify:view`: permite abrir a atividade.

Os relatórios exibem nome, e-mail, cartões estudados, revisões, recordação bem-sucedida, falhas e última revisão. Eles não exibem as respostas dos cartões.

## 7. Backup, restauração e privacidade

O backup inclui configurações e cartões. Dados de alunos são incluídos somente quando a opção de dados de usuário estiver habilitada. Na restauração, os identificadores da atividade, cartões, usuários e sessões são remapeados e novos UUIDs de revisão são gerados para evitar colisões.

Solicitações de exportação e exclusão de dados usam a ferramenta de privacidade do Moodle. Consulte `docs/PRIVACY.md` antes de definir prazos de retenção.

## 8. Atualização e remoção

Antes de atualizar:

1. Faça backup do banco e do diretório `moodledata`.
2. Substitua os arquivos do plugin mantendo o mesmo caminho de instalação.
3. Execute a atualização do Moodle e revise os logs.
4. Teste criação de cartão, estudo, relatório, exportação de privacidade e restauração em homologação.

A remoção pela interface do Moodle exclui a atividade e seus dados. Remover somente os arquivos não é uma desinstalação segura e pode deixar registros órfãos. Faça backup antes de remover.

## 9. Diagnóstico

- **Atividade ausente:** confirme o diretório correspondente à versão e execute a atualização do banco.
- **Acesso negado:** revise as capacidades no contexto da atividade e a matrícula do usuário.
- **Nenhum cartão disponível:** verifique cartões suspensos, horários agendados e limites diários.
- **Sessão inválida ou encerrada:** retorne à atividade e inicie uma nova sessão.
- **Erros após atualização:** limpe os caches e confira o log do servidor antes de reexecutar a atualização.

Os resultados e as limitações dos testes desta versão estão em `docs/VALIDATION.md`.
