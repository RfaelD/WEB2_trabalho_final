# Quadrivago: Catálogo de Imóveis (MVC)

Integrantes: Matheus Felipe Anjos Santana, Rafael Diniz Lacerda e Richard Gabriel Amorim Mendes.

## Como rodar localmente

1. Copie a pasta do projeto para:
   - XAMPP: `C:\xampp\htdocs\quadrivago`
   - MAMP: `/Applications/MAMP/htdocs/quadrivago`
2. Ligue o Apache e o MySQL.
3. No phpMyAdmin, crie um banco chamado **quadrivago**, selecione-o e importe `database/banco.sql`.
4. Confira `config/conexao.php`:

   | | XAMPP | MAMP |
   |---|---|---|
   | host | localhost | localhost |
   | porta do MySQL | 3306 | 8889 |
   | usuário | root | root |
   | senha | (vazia) | root |
   | banco | quadrivago | quadrivago |

5. Abra no navegador:
   - XAMPP: `http://localhost/quadrivago/`
   - MAMP: `http://localhost:8888/quadrivago/`

## Usuários de teste

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@quadrivago.com | admin123 |
| Cliente | maria@email.com | cliente123 |
| Cliente | joao@email.com | cliente123 |

## Extra: URLs amigáveis

O `.htaccess` da raiz faz `/admin` virar `index.php?acao=admin`. Sem ele, tudo funciona por `index.php?acao=...`.

Para ativar o `mod_rewrite` no XAMPP: em `C:\xampp\apache\conf\httpd.conf`, tire o `#` da linha `LoadModule rewrite_module modules/mod_rewrite.so`, confira `AllowOverride All` no bloco do `htdocs` e reinicie o Apache. No MAMP ele já vem ligado.
