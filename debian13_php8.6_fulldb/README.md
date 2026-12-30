# 🐳 Docker PHP 8.6 FullDB — PostgreSQL + MariaDB + MongoDB (Debian 13)

Ambiente Docker completo ("tudo-em-um") baseado em **Debian 13**, **Apache 2.4.X** e **PHP 8.6**, integrando em um único `docker-compose.yml` os três principais bancos de dados e seus respectivos gerenciadores web:

* **PostgreSQL** + **pgAdmin 4**
* **MariaDB (LTS)** + **phpMyAdmin** + **Adminer**
* **MongoDB** + **Mongo Express**

> [!WARNING]
> **Ambiente de Desenvolvimento (com Xdebug Ativo):**
> Este ambiente foi projetado para **desenvolvimento local** (com **Xdebug ativado**, exibição de erros no Apache e múltiplos gerenciadores web expostos). Para uso em **produção**, desative o Xdebug em `config/xdebug.ini`, mude `display_errors = Off` em `config/php-apache.ini`, remova a porta `9003`, remova os containers de administração web (pgAdmin, phpMyAdmin, Adminer, Mongo Express) e altere todas as senhas padrão no `docker-compose.yml`.

---

## 📦 Detalhamento do Ambiente

* **Sistema Operacional:** Debian 13 (`trixie`)
  * Utilitários: `plocate`, `wget`, `curl`, `apt-transport-https`, `lsb-release`, `vim`, `rpl`, `zip`, `unzip`, `gnupg`, `build-essential`
* **Servidor Web:** Apache 2.4.X
  * `mod_rewrite` ativado e `AllowOverride All` habilitado para leitura de `.htaccess`
  * Módulo LDAP (`authnz_ldap` e `ldap`) habilitado
* **PHP 8.6.X:**
  * **Drivers PDO de Banco de Dados:**
    * PostgreSQL (`pdo_pgsql` e `pgsql`)
    * MySQL / MariaDB (`pdo_mysql` e `mysql`)
    * SQLite (`pdo_sqlite` e `sqlite3`)
    * Microsoft SQL Server (`sqlsrv` e `pdo_sqlsrv` 5.14+ instalados via **PIE** + Microsoft ODBC Driver 18)
  * **NoSQL:** Extensão MongoDB (`php8.6-mongodb`)
  * **Extensões adicionais:** `mbstring`, `curl`, `dom`, `json`, `xml`, `zip`, `gd`, `soap`, `intl`, `xsl`, `ldap`, `ssh2`
  * **Xdebug 3.X:** **ATIVADO por padrão** (controlado via `config/xdebug.ini`)
* **Ferramentas de Desenvolvimento:** Composer, PIE, PHPUnit 13.X e Git
* **Containers de Banco de Dados e Gerenciadores Web:**
  * **PostgreSQL (`postgres`):** Porta `5432`, persistência em `./postgres_database` e `healthcheck` integrado
  * **pgAdmin 4 (`pgadmin`):** Gerenciador web do PostgreSQL em [http://localhost:8082](http://localhost:8082) com servidor pré-cadastrado via `config/servers.json`
  * **MariaDB (`mariadb:lts`):** Porta `3306`, persistência em `./mariadb_database` e `healthcheck` integrado
  * **phpMyAdmin (`phpmyadmin`):** Gerenciador web do MariaDB em [http://localhost:9090](http://localhost:9090)
  * **Adminer (`adminer`):** Gerenciador leve multi-banco (MariaDB, PostgreSQL, etc.) em [http://localhost:8080](http://localhost:8080)
  * **MongoDB (`mongo`):** Porta `27017`, persistência em `./mongo_database` e `healthcheck` integrado
  * **Mongo Express (`mongo-express`):** Gerenciador web do MongoDB em [http://localhost:8081](http://localhost:8081)

---

## 🚀 Subindo o Ambiente

Na raiz desta pasta (`debian13_php8.6_fulldb`), execute:

```bash
docker-compose -f docker-compose.yml up -d --build
```

### 🔗 Endereços, Portas e Credenciais Padrão

Todas as portas foram escolhidas para **evitar conflitos** entre os gerenciadores:

| Serviço | URL / Host | Usuário | Senha | Observação |
| :--- | :--- | :--- | :--- | :--- |
| **Apache / PHP** | [http://localhost](http://localhost) | — | — | Dashboard inicial com links para todos os bancos e projetos em `www/` |
| **PHPInfo** | [http://localhost/info.php](http://localhost/info.php) | — | — | Exibe todas as extensões e diretivas do PHP |
| **Check Adianti** | [http://localhost/check_adianti_server.php](http://localhost/check_adianti_server.php) | — | — | Verifica requisitos do Adianti Framework |
| **Adminer** | [http://localhost:8080](http://localhost:8080) | *(do banco)* | *(do banco)* | Suporta `mariadb` e `postgres` |
| **Mongo Express** | [http://localhost:8081](http://localhost:8081) | `admin` | `123456` | Interface web para o MongoDB |
| **pgAdmin 4** | [http://localhost:8082](http://localhost:8082) | `user@domain.com` | `123456` | Servidor `postgres` já pré-cadastrado via `config/servers.json` |
| **phpMyAdmin** | [http://localhost:9090](http://localhost:9090) | `root` ou `mybb` | `p123456` ou `mybb` | Conectado automaticamente ao host `mariadb` |
| **PostgreSQL** | Host: `postgres` (`localhost:5432`) | `postgres` | `postgres` | Banco padrão: `postgres` |
| **MariaDB** | Host: `mariadb` (`localhost:3306`) | `root` / `mybb` | `p123456` / `mybb` | Banco padrão: `mybb` |
| **MongoDB** | Host: `mongo` (`localhost:27017`) | `root` | `p123456` | URL interna: `mongodb://root:p123456@mongo:27017/` |

---

## ⚙️ Estrutura de Pastas e Configurações (`config/`)

```text
debian13_php8.6_fulldb/
├── config/
│   ├── php-apache.ini       # Configurações do PHP para o Apache (/etc/php/8.6/apache2/php.ini)
│   ├── php-cli.ini          # Configurações do PHP para o terminal CLI (/etc/php/8.6/cli/php.ini)
│   ├── xdebug.ini           # Configuração do Xdebug (/etc/php/8.6/apache2/conf.d/20-xdebug.ini)
│   ├── apache_default.conf  # VirtualHost padrão do Apache (/etc/apache2/sites-enabled/000-default.conf)
│   ├── servers.json         # Pré-cadastro automático do servidor PostgreSQL no pgAdmin 4
│   └── postgresql.conf      # Configurações customizadas opcionais para o PostgreSQL
├── logs/                    # Logs de acesso e erro do Apache (access.log, error.log)
├── postgres_database/       # Dados persistidos do PostgreSQL (/var/lib/postgresql/data)
├── mariadb_database/        # Dados persistidos do MariaDB (/var/lib/mysql)
├── mongo_database/          # Dados persistidos do MongoDB (/data/db)
├── www/                     # Código-fonte dos seus projetos (/var/www/html)
├── debian13_apache_php86_fulldb.Dockerfile
└── docker-compose.yml
```

### Persistência dos Bancos de Dados
Todos os três bancos vêm com persistência ativada por padrão em pastas locais (já listadas no `.gitignore` para não subirem no Git):
* **PostgreSQL:** `./postgres_database` (com `PGDATA=/var/lib/postgresql/data/pgdata`)
* **MariaDB:** `./mariadb_database`
* **MongoDB:** `./mongo_database`

### Como Desativar o Xdebug (sem rebuild)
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
