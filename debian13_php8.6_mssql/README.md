# 🐳 Docker PHP 8.6 + Microsoft SQL Server Drivers (Debian 13)

Ambiente Docker baseado em **Debian 13**, **Apache 2.4.X** e **PHP 8.6** com drivers nativos para **Microsoft SQL Server** (`sqlsrv` e `pdo_sqlsrv` 5.14+ via **PIE** + Microsoft ODBC Driver 18), além de PDO para PostgreSQL, MySQL/MariaDB, SQLite e MongoDB.

> [!WARNING]
> **Ambiente de Desenvolvimento (com Xdebug Ativo):**
> Este ambiente vem configurado para facilitar o desenvolvimento e depuração local (com **Xdebug ativado** e exibição de erros ativa no Apache). Para uso em **produção**, desative o Xdebug em `config/xdebug.ini`, mude `display_errors = Off` em `config/php-apache.ini` e remova a porta `9003` no `docker-compose.yml`.

---

## 📦 Detalhamento do Ambiente

* **Sistema Operacional:** Debian 13 (`trixie`)
  * Utilitários: `plocate`, `wget`, `curl`, `apt-transport-https`, `lsb-release`, `vim`, `rpl`, `zip`, `unzip`, `gnupg`, `build-essential`
* **Servidor Web:** Apache 2.4.X
  * `mod_rewrite` ativado e `AllowOverride All` habilitado para leitura de `.htaccess`
  * Módulo LDAP (`authnz_ldap` e `ldap`) habilitado
* **PHP 8.6.X:**
  * **Drivers PDO de Banco de Dados:**
    * Microsoft SQL Server (`sqlsrv` e `pdo_sqlsrv` 5.14+ instalados via **PIE** + Microsoft ODBC Driver 18)
    * PostgreSQL (`pdo_pgsql` e `pgsql`)
    * MySQL / MariaDB (`pdo_mysql` e `mysql`)
    * SQLite (`pdo_sqlite` e `sqlite3`)
  * **NoSQL:** Extensão MongoDB (`php8.6-mongodb`)
  * **Extensões adicionais:** `mbstring`, `curl`, `dom`, `json`, `xml`, `zip`, `gd`, `soap`, `intl`, `xsl`, `ldap`
  * **Xdebug 3.X:** **ATIVADO por padrão** (controlado via `config/xdebug.ini`)
* **Ferramentas de Desenvolvimento:**
  * Composer
  * PIE (PHP Installer for Extensions)
  * PHPUnit 13.X
  * Git

---

## 🚀 Subindo o Ambiente

Na raiz desta pasta (`debian13_php8.6_mssql`), execute:

```bash
docker-compose -f docker-compose.yml up -d --build
```

### 🔗 Endereços Locais

| Serviço | URL | Observação |
| :--- | :--- | :--- |
| **Apache / PHP** | [http://localhost](http://localhost) | Página inicial com status dos drivers SQL Server, Xdebug e listagem de projetos em `www/` |
| **PHPInfo** | [http://localhost/info.php](http://localhost/info.php) | Exibe todas as extensões e diretivas do PHP |

---

## ⚙️ Estrutura de Pastas e Configurações (`config/`)

```text
debian13_php8.6_mssql/
├── config/
│   ├── php-apache.ini       # Configurações do PHP para o Apache (/etc/php/8.6/apache2/php.ini)
│   ├── php-cli.ini          # Configurações do PHP para o terminal CLI (/etc/php/8.6/cli/php.ini)
│   ├── xdebug.ini           # Configuração do Xdebug (/etc/php/8.6/apache2/conf.d/20-xdebug.ini)
│   └── apache_default.conf  # VirtualHost padrão do Apache (/etc/apache2/sites-enabled/000-default.conf)
├── logs/                    # Logs de acesso e erro do Apache (access.log, error.log)
├── www/                     # Código-fonte dos seus projetos (/var/www/html)
├── debian13_apache_php86_mssql.Dockerfile
└── docker-compose.yml
```

### 1. `config/php-apache.ini` e `config/php-cli.ini`
Permitem customizar separadamente o comportamento do PHP no servidor web (`php-apache.ini`) e na linha de comando (`php-cli.ini`). Após editar, basta reiniciar o container:
```bash
docker-compose restart apache_php
```

### 2. `config/apache_default.conf`
Define o `VirtualHost *:80` do Apache apontando para `/var/www/html` com `AllowOverride All`.

### 3. `config/xdebug.ini` (Como Desativar o Xdebug)
O Xdebug já é instalado no `Dockerfile` e vem **ATIVADO por padrão** em [`config/xdebug.ini`](config/xdebug.ini) na porta `9003`.
* **Para desativar (ganhar performance ou preparar para produção) sem reconstruir a imagem:**
  1. Abra o arquivo [`config/xdebug.ini`](config/xdebug.ini).
  2. Comente a linha `zend_extension=xdebug.so` adicionando `;` no início (`;zend_extension=xdebug.so`) — ou altere `xdebug.mode = off`.
  3. Reinicie o container:
     ```bash
     docker-compose restart apache_php
     ```

---

## 🛠️ Comandos Úteis

Veja a lista de comandos úteis do Docker em [../docs/commands.md](../docs/commands.md).

[<-- Voltar para o início](../README.md)
