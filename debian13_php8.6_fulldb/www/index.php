<?php
$baseDir = __DIR__;
$directories = [];

if (is_dir($baseDir)) {
    $items = scandir($baseDir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..' || str_starts_with($item, '.')) {
            continue;
        }
        $fullPath = $baseDir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($fullPath)) {
            $directories[] = [
                'name' => $item,
                'mtime' => filemtime($fullPath),
            ];
        }
    }
}

$phpVersion = phpversion();
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Apache';
$pdoDrivers = class_exists('PDO') ? PDO::getAvailableDrivers() : [];

// Extensões verificadas conforme check_adianti_server.php
$dbExtensions = [
    'pdo',
    'pdo_pgsql',
    'pdo_mysql',
    'pdo_sqlite',
    'sqlite3',
    'pdo_sqlsrv',
    'sqlsrv',
    'mongodb',
    'PDO_OCI',
    'ODBC',
];

$generalExtensions = [
    'curl',
    'gd',
    'json',
    'ldap',
    'mbstring',
    'SimpleXML',
    'soap',
    'xml',
    'xsl',
    'zip',
    'ssh2',
    'xdebug',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormDocker — Debian 13 &amp; PHP <?= htmlspecialchars($phpVersion) ?> (FullDB)</title>
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --surface-hover: #26354d;
            --border: #334155;
            --text: #f8fafc;
            --text-muted: #94a3b8;
            --primary: #38bdf8;
            --primary-dark: #0284c7;
            --accent: #818cf8;
            --success: #34d399;
            --warning: #fbbf24;
            --danger: #f87171;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at top right, #1e293b 0%, var(--bg) 65%);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
            padding: 2.5rem 1.25rem;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
        }

        header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding-bottom: 1.75rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.25);
        }

        .brand h1 {
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand p {
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .badge {
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: var(--primary);
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Top Diagnostic Card (Full Width) */
        .diag-section {
            margin-bottom: 1.5rem;
        }

        /* Bottom 3 Database Cards */
        .db-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        @media (max-width: 980px) {
            .db-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.85rem;
            margin-bottom: 1rem;
        }

        .card-header-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(129, 140, 248, 0.15);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 600;
        }

        .card-subtitle {
            color: var(--text-muted);
            font-size: 0.84rem;
        }

        .card-subtitle a {
            color: var(--primary);
            text-decoration: none;
        }

        .card-subtitle a:hover {
            text-decoration: underline;
        }

        /* Checklist Adianti inside Diagnostic Card */
        .diag-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            margin-bottom: 1.15rem;
            font-size: 0.86rem;
        }

        .diag-meta strong {
            color: var(--primary);
        }

        .ext-groups {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem;
        }

        @media (max-width: 820px) {
            .ext-groups {
                grid-template-columns: 1fr;
            }
        }

        .ext-box {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem;
        }

        .ext-box-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.75rem;
            padding-bottom: 0.45rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .ext-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.45rem 0.75rem;
        }

        .ext-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            padding: 0.25rem 0.45rem;
            border-radius: 6px;
            background: rgba(30, 41, 59, 0.55);
        }

        .ext-item code {
            font-family: Consolas, monospace;
            color: var(--text);
        }

        .ext-ok {
            color: var(--success);
            font-weight: 600;
            font-size: 0.76rem;
        }

        .ext-missing {
            color: var(--danger);
            font-weight: 600;
            font-size: 0.76rem;
        }

        .credentials-box {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.84rem;
        }

        .credentials-box .cred-row {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.2rem 0;
        }

        .credentials-box code {
            color: var(--warning);
            background: rgba(251, 191, 36, 0.12);
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
            font-family: Consolas, monospace;
        }

        .credentials-note {
            margin-top: 0.55rem;
            padding-top: 0.55rem;
            border-top: 1px dashed var(--border);
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
        }

        .btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.86rem;
            padding: 0.62rem 1rem;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-dark), var(--accent));
            color: #fff;
            transition: opacity 0.2s ease;
            text-align: center;
            white-space: nowrap;
        }

        .btn:hover {
            opacity: 0.92;
        }

        .btn-secondary {
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: var(--primary);
        }

        .section-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .count-pill {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.8rem;
            padding: 0.15rem 0.65rem;
            border-radius: 999px;
        }

        .search-input {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.55rem 0.95rem;
            border-radius: 10px;
            font-size: 0.9rem;
            min-width: 240px;
            outline: none;
        }

        .search-input:focus {
            border-color: var(--primary);
        }

        .dir-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1rem;
        }

        .dir-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem 1.15rem;
            text-decoration: none;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            transition: background 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }

        .dir-item:hover {
            background: var(--surface-hover);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .dir-folder-icon {
            font-size: 1.5rem;
        }

        .dir-info {
            overflow: hidden;
        }

        .dir-name {
            font-weight: 600;
            font-size: 0.96rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dir-meta {
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .empty-state {
            background: var(--surface);
            border: 1px dashed var(--border);
            border-radius: 14px;
            padding: 2.25rem;
            text-align: center;
            color: var(--text-muted);
        }

        footer {
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">
                <div class="brand-icon">🐳</div>
                <div>
                    <h1>FormDocker FullDB — Ambiente de Desenvolvimento</h1>
                    <p>Debian 13 &bull; <?= htmlspecialchars($serverSoftware) ?> &bull; PostgreSQL + MariaDB + MongoDB</p>
                </div>
            </div>
            <div class="badges">
                <span class="badge">PHP <?= htmlspecialchars($phpVersion) ?></span>
                <?php foreach ($pdoDrivers as $driver): ?>
                    <span class="badge">PDO: <?= htmlspecialchars($driver) ?></span>
                <?php endforeach; ?>
            </div>
        </header>

        <!-- Linha 1: Diagnóstico PHP & Adianti (Largura Total) -->
        <section class="diag-section">
            <div class="card">
                <div class="card-header">
                    <div class="card-header-left">
                        <div class="card-icon">🐘</div>
                        <div>
                            <div class="card-title">Diagnóstico PHP &amp; Adianti (CheckList do Servidor)</div>
                            <div class="card-subtitle">
                                Baseado no artigo <a href="https://www.adianti.com.br/forum/pt/view_7397?preparando-um-servidor-gabarito-para-o-adianti-framework-com-ubuntu-2204-e-php-81" target="_blank" rel="noopener">Preparando um servidor gabarito para o Adianti Framework</a> (Pablo Dall'Oglio)
                            </div>
                        </div>
                    </div>
                    <div class="btn-group">
                        <a class="btn" href="info.php" target="_blank" rel="noopener">
                            Abrir info.php &rarr;
                        </a>
                        <a class="btn btn-secondary" href="check_adianti_server.php" target="_blank" rel="noopener">
                            Check Adianti &rarr;
                        </a>
                    </div>
                </div>

                <div class="diag-meta">
                    <span>Versão Atual do PHP: <strong><?= htmlspecialchars($phpVersion) ?></strong></span>
                    <span>Sistema Operacional: <strong><?= htmlspecialchars(PHP_OS) ?></strong></span>
                    <span>Servidor Web: <strong><?= htmlspecialchars($serverSoftware) ?></strong></span>
                </div>

                <div class="ext-groups">
                    <!-- Extensões de Banco de Dados -->
                    <div class="ext-box">
                        <div class="ext-box-title">
                            <span>Extensões PHP — Banco de Dados</span>
                        </div>
                        <div class="ext-grid">
                            <?php foreach ($dbExtensions as $ext): ?>
                                <?php $loaded = extension_loaded($ext); ?>
                                <div class="ext-item">
                                    <code><?= htmlspecialchars($ext) ?></code>
                                    <span class="<?= $loaded ? 'ext-ok' : 'ext-missing' ?>">
                                        <?= $loaded ? '✔ Instalada' : '✖ Não instalada' ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Extensões Gerais -->
                    <div class="ext-box">
                        <div class="ext-box-title">
                            <span>Extensões PHP — Gerais</span>
                        </div>
                        <div class="ext-grid">
                            <?php foreach ($generalExtensions as $ext): ?>
                                <?php $loaded = extension_loaded($ext); ?>
                                <div class="ext-item">
                                    <code><?= htmlspecialchars($ext) ?></code>
                                    <span class="<?= $loaded ? 'ext-ok' : 'ext-missing' ?>">
                                        <?= $loaded ? '✔ Instalada' : '✖ Não instalada' ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Linha 2: 3 Caixas dos Bancos de Dados -->
        <section class="db-cards-grid">
            <!-- Card PostgreSQL & pgAdmin -->
            <div class="card">
                <div>
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-icon">🐘</div>
                            <div class="card-title">PostgreSQL &amp; pgAdmin 4</div>
                        </div>
                    </div>
                    <div class="credentials-box">
                        <div class="cred-row">
                            <span>Host / Porta:</span>
                            <span><code>postgres</code> : <code>5432</code></span>
                        </div>
                        <div class="cred-row">
                            <span>Banco / User / Senha:</span>
                            <span><code>postgres</code> / <code>postgres</code></span>
                        </div>
                        <div class="cred-row">
                            <span>Login Web pgAdmin:</span>
                            <span><code>user@domain.com</code> / <code>123456</code></span>
                        </div>
                        <div class="credentials-note">
                            💡 Alterável no arquivo <code>docker-compose.yml</code>.
                        </div>
                    </div>
                </div>
                <a class="btn" href="http://localhost:8082" target="_blank" rel="noopener">
                    Acessar pgAdmin (:8082) &rarr;
                </a>
            </div>

            <!-- Card MariaDB, phpMyAdmin & Adminer -->
            <div class="card">
                <div>
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-icon">🗄️</div>
                            <div class="card-title">MariaDB, phpMyAdmin &amp; Adminer</div>
                        </div>
                    </div>
                    <div class="credentials-box">
                        <div class="cred-row">
                            <span>Host / Porta:</span>
                            <span><code>mariadb</code> : <code>3306</code></span>
                        </div>
                        <div class="cred-row">
                            <span>Root / Senha:</span>
                            <span><code>root</code> / <code>p123456</code></span>
                        </div>
                        <div class="cred-row">
                            <span>Banco / User / Senha:</span>
                            <span><code>mybb</code> / <code>mybb</code> / <code>mybb</code></span>
                        </div>
                        <div class="credentials-note">
                            💡 Alterável no arquivo <code>docker-compose.yml</code>.
                        </div>
                    </div>
                </div>
                <div class="btn-group">
                    <a class="btn" href="http://localhost:9090" target="_blank" rel="noopener">
                        phpMyAdmin (:9090) &rarr;
                    </a>
                    <a class="btn btn-secondary" href="http://localhost:8080" target="_blank" rel="noopener">
                        Adminer (:8080) &rarr;
                    </a>
                </div>
            </div>

            <!-- Card MongoDB & Mongo Express -->
            <div class="card">
                <div>
                    <div class="card-header">
                        <div class="card-header-left">
                            <div class="card-icon">🍃</div>
                            <div class="card-title">MongoDB &amp; Mongo Express</div>
                        </div>
                    </div>
                    <div class="credentials-box">
                        <div class="cred-row">
                            <span>Host / Porta:</span>
                            <span><code>mongo</code> : <code>27017</code></span>
                        </div>
                        <div class="cred-row">
                            <span>Root / Senha:</span>
                            <span><code>root</code> / <code>p123456</code></span>
                        </div>
                        <div class="cred-row">
                            <span>Login Mongo Express:</span>
                            <span><code>admin</code> / <code>123456</code></span>
                        </div>
                        <div class="credentials-note">
                            💡 Alterável no arquivo <code>docker-compose.yml</code>.
                        </div>
                    </div>
                </div>
                <a class="btn" href="http://localhost:8081" target="_blank" rel="noopener">
                    Acessar Mongo Express (:8081) &rarr;
                </a>
            </div>
        </section>

        <!-- Diretórios em www -->
        <section>
            <div class="section-header">
                <div class="section-title">
                    <span>📂 Projetos / Diretórios em <code>www/</code></span>
                    <span class="count-pill"><?= count($directories) ?> pasta(s)</span>
                </div>
                <?php if (count($directories) > 0): ?>
                    <input
                        type="search"
                        id="dirFilter"
                        class="search-input"
                        placeholder="Filtrar pastas..."
                        aria-label="Filtrar pastas"
                    >
                <?php endif; ?>
            </div>

            <?php if (count($directories) === 0): ?>
                <div class="empty-state">
                    Nenhuma subpasta encontrada em <code>/var/www/html</code> (pasta <code>www/</code>).<br>
                    Crie ou copie as pastas dos seus projetos para dentro de <code>www/</code> e atualize esta página.
                </div>
            <?php else: ?>
                <div class="dir-grid" id="dirGrid">
                    <?php foreach ($directories as $dir): ?>
                        <a class="dir-item" href="<?= htmlspecialchars(rawurlencode($dir['name'])) ?>/" data-name="<?= htmlspecialchars(strtolower($dir['name'])) ?>">
                            <span class="dir-folder-icon">📁</span>
                            <div class="dir-info">
                                <div class="dir-name"><?= htmlspecialchars($dir['name']) ?></div>
                                <div class="dir-meta">Modificado em <?= date('d/m/Y H:i', $dir['mtime']) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <footer>
            FormDocker FullDB &mdash; Ambiente configurado para desenvolvimento local
        </footer>
    </div>

    <script>
        const filterInput = document.getElementById('dirFilter');
        if (filterInput) {
            filterInput.addEventListener('input', function () {
                const term = this.value.toLowerCase().trim();
                const items = document.querySelectorAll('#dirGrid .dir-item');
                items.forEach(item => {
                    const name = item.getAttribute('data-name') || '';
                    item.style.display = name.includes(term) ? 'flex' : 'none';
                });
            });
        }
    </script>
</body>
</html>
