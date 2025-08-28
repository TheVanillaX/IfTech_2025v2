# Como Executar a Loja de Jogos no Localhost

## Pré-requisitos
1. **XAMPP** (recomendado) ou WAMP/LAMP instalado
2. **Navegador web** (Chrome, Firefox, etc.)

## Passo a Passo

### 1. Instalar XAMPP
- Baixe em: https://www.apachefriends.org/
- Instale seguindo o assistente
- Inicie o **Apache** e **MySQL** no painel do XAMPP

### 2. Configurar o Projeto
- Copie toda a pasta do projeto para: `C:\xampp\htdocs\loja-jogos\`
- Ou extraia o ZIP diretamente em `htdocs`

### 3. Criar o Banco de Dados
- Abra o navegador e acesse: `http://localhost/phpmyadmin`
- Clique em "Novo" para criar um banco
- Nome do banco: `inf3`
- Clique em "Criar"

### 4. Importar as Tabelas
- Selecione o banco `inf3` criado
- Clique na aba "Importar"
- Escolha o arquivo `BD/inf3.sql`
- Clique em "Executar"

### 5. Adicionar os Produtos (Opcional)
Execute os scripts SQL na seguinte ordem:
1. `BD/loja_jogos.sql`
2. `BD/adicionar_produtos_v2.sql`
3. `BD/adicionar_produtos_v3.sql`
4. `BD/adicionar_produtos_final.sql`
5. `BD/adicionar_produtos_extras.sql`

### 6. Acessar a Loja
- Abra o navegador
- Acesse: `http://localhost/loja-jogos/`
- Ou: `http://localhost/nome-da-sua-pasta/`

## Possíveis Problemas

### Erro de Conexão com BD
- Verifique se Apache e MySQL estão rodando no XAMPP
- Confirme se o banco `inf3` foi criado
- Se usar MAMP, altere a senha em `conexaoBD.php` para `"root"`

### Página não carrega
- Verifique se o Apache está rodando
- Confirme se os arquivos estão em `htdocs`
- Teste: `http://localhost/` deve mostrar a página do XAMPP

### Imagens não aparecem
- Verifique se a pasta `img/` está no local correto
- Confirme as permissões da pasta

## Estrutura de Pastas
\`\`\`
htdocs/
└── loja-jogos/
    ├── index.php
    ├── conexaoBD.php
    ├── img/
    │   ├── playstation5.png
    │   ├── xbox-series-x.png
    │   └── ...
    ├── BD/
    │   ├── inf3.sql
    │   └── ...
    └── ...
\`\`\`

## Funcionalidades
- ✅ Catálogo de jogos e consoles
- ✅ Visualização detalhada dos produtos
- ✅ Filtros por disponibilidade
- ✅ Sistema de busca
- ✅ Interface responsiva
- ✅ Mais de 40 produtos cadastrados

## Suporte
Se ainda tiver problemas, verifique:
1. Logs do Apache em `xampp/apache/logs/error.log`
2. Se o PHP está funcionando: crie um arquivo `teste.php` com `<?php phpinfo(); ?>`
