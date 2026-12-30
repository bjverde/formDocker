# 🐳 Docker PHP 8.6 + MariaDB + phpMyAdmin + Adminer (Debian 13)

Ambiente Docker completo baseado em **Debian 13**, **Apache 2.4.X**, **PHP 8.6**, **MariaDB (LTS)**, **phpMyAdmin** e **Adminer**, pronto para desenvolvimento local (incluindo suporte completo ao [Adianti Framework](https://www.adianti.com.br/framework) e [FormDin](https://github.com/bjverde/formDin)).

> [!WARNING]
> **Ambiente de Desenvolvimento (com Xdebug Ativo):**
> Este ambiente vem configurado para facilitar o desenvolvimento e depuração local (com **Xdebug ativado** e exibição de erros ativa no Apache). Para uso em **produção**, desative o Xdebug em `config/xdebug.ini`, mude `display_errors = Off` em `config/php-apache.ini`, remova a porta `9003`, remova os containers administrativos (phpMyAdmin/Adminer) e altere as senhas padrão no `docker-compose.yml`.

---

## 📦 Detalhamento do Ambiente

* **Sistema Operacional:** Debian 13 (`trixie`)
  * Utilitários: `plocate`, `wget`, `curl`, `apt-transport-https`, `lsb-release`, `vim`, `rpl`, `zip`, `unzip`, `gnupg`, `build-essential`
* **Servidor Web:** Apache 2.4.X
  * `mod_rewrite` ativado e `AllowOverride All` habilitado para leitura de `.htaccess`
  * Módulo LDAP (`authnz_ldap` e `ldap`) habilitado
* **PHP 8.6.X:**
  * **Drivers PDO de Banco de Dados:**
    * MySQL / MariaDB (`pdo_mysql` e `mysql`)
    * PostgreSQL (`pdo_pgsql` e `pgsql`)
    * SQLite (`pdo_sqlite` e `sqlite3`)
    * Microsoft SQL Server (`sqlsrv` e `pdo_sqlsrv` 5.14+ instalados via **PIE** + Microsoft ODBC Driver 18)
  * **NoSQL:** Extensão MongoDB (`php8.6-mongodb`)
  * **Extensões adicionais:** `mbstring`, `curl`, `dom`, `json`, `xml`, `zip`, `gd`, `soap`, `intl`, `xsl`, `ldap`, `ssh2`
  * **Xdebug 3.X:** **ATIVADO por padrão** (controlado via `config/xdebug.ini`)
* **Ferramentas de Desenvolvimento:**
  * Composer
  * PIE (PHP Installer for Extensions)
  * PHPUnit 13.X
  * Git
* **Containers Adicionais no `docker-compose.yml`:**
  * **MariaDB (`mariadb:lts`):** Banco de dados relacional na porta `3306` com persistência em `./mariadb_database`
  * **phpMyAdmin (`phpmyadmin`):** Interface web de administração rodando em [http://localhost:9090](http://localhost:9090)
  * **Adminer (`adminer`):** Gerenciador leve de banco de dados rodando em [http://localhost:8080](http://localhost:8080)

---

## 🚀 Subindo o Ambiente

Na raiz desta pasta (`debian13_php8.6_mariadb`), execute:

```bash
docker-compose -f docker-compose.yml up -d --build
```

### 🔗 Endereços e Credenciais Padrão

| Serviço | URL / Host | Usuário | Senha | Observação |
| :--- | :--- | :--- | :--- | :--- |
| **Apache / PHP** | [http://localhost](http://localhost) | — | — | Página inicial com links e listagem de projetos em `www/` |
| **PHPInfo** | [http://localhost/info.php](http://localhost/info.php) | — | — | Exibe todas as extensões e diretivas do PHP |
| **Check Adianti** | [http://localhost/check_adianti_server.php](http://localhost/check_adianti_server.php) | — | — | Verifica módulos e requisitos do Adianti Framework |
| **phpMyAdmin** | [http://localhost:9090](http://localhost:9090) | `root` ou `mybb` | `p123456` ou `mybb` | Conectado automaticamente ao host `mariadb` |
| **Adminer** | [http://localhost:8080](http://localhost:8080) | `root` ou `mybb` | `p123456` ou `mybb` | Servidor: `mariadb` |
| **MariaDB (Banco)** | Host interno: `mariadb` (ou `localhost:3306` no host) | `root` / `mybb` | `p123456` / `mybb` | Banco padrão: `mybb` (alterável no `docker-compose.yml`) |

---

## ⚙️ Estrutura de Pastas e Configurações (`config/`)

Todos os arquivos de configuração, dados e logs ficam organizados em pastas dedicadas e mapeados via volumes no [`docker-compose.yml`](docker-compose.yml):

```text
debian13_php8.6_mariadb/
├── config/
│   ├── php-apache.ini       # Configurações do PHP para o Apache (/etc/php/8.6/apache2/php.ini)
│   ├── php-cli.ini          # Configurações do PHP para o terminal CLI (/etc/php/8.6/cli/php.ini)
│   ├── xdebug.ini           # Configuração do Xdebug (/etc/php/8.6/apache2/conf.d/20-xdebug.ini)
│   └── apache_default.conf  # VirtualHost padrão do Apache (/etc/apache2/sites-enabled/000-default.conf)
├── logs/                    # Logs de acesso e erro do Apache (access.log, error.log)
├── mariadb_database/        # Dados persistidos do banco MariaDB (/var/lib/mysql)
├── www/                     # Código-fonte dos seus projetos (/var/www/html)
├── debian13_apache_php86_mariadb.Dockerfile
└── docker-compose.yml
```

### 1. Persistência do MariaDB (`mariadb_database/`)
* **Persistência (`./mariadb_database`):** Ativada por padrão no `docker-compose.yml`, garantindo que seus bancos e tabelas não sejam perdidos ao parar ou recriar o container.
* **Logs do MariaDB:** Segue o padrão oficial da imagem Docker, enviando os logs para a saída padrão (`docker logs -f mariadb` ou pelo painel do Docker Desktop).

### 2. `config/php-apache.ini` e `config/php-cli.ini`
Permitem customizar separadamente o comportamento do PHP no servidor web (`php-apache.ini`) e na linha de comando (`php-cli.ini`). Após editar, basta reiniciar o container:
```bash
docker-compose restart apache_php
```

### 3. `config/apache_default.conf`
Define o `VirtualHost *:80` do Apache apontando para `/var/www/html` com `AllowOverride All`.

### 4. `config/xdebug.ini` (Como Desativar o Xdebug)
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
