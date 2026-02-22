<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Development Environment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🚀 Welcome to My PHP Development Environment</h1>
            <p class="subtitle">Internship Task 1 - ApexPlanet Software Pvt Ltd</p>
        </header>

        <main>
            <section class="info-card">
                <h2>✅ Environment Status</h2>
                <div class="status-grid">
                    <div class="status-item">
                        <span class="label">PHP Version:</span>
                        <span class="value"><?php echo phpversion(); ?></span>
                    </div>
                    <div class="status-item">
                        <span class="label">Server Software:</span>
                        <span class="value"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span>
                    </div>
                    <div class="status-item">
                        <span class="label">MySQL Status:</span>
                        <span class="value"><?php echo checkMySQLConnection(); ?></span>
                    </div>
                    <div class="status-item">
                        <span class="label">Current Date/Time:</span>
                        <span class="value"><?php echo date('Y-m-d H:i:s'); ?></span>
                    </div>
                </div>
            </section>

            <section class="info-card">
                <h2>📊 System Information</h2>
                <ul class="info-list">
                    <li><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></li>
                    <li><strong>Server Protocol:</strong> <?php echo $_SERVER['SERVER_PROTOCOL']; ?></li>
                    <li><strong>Remote Address:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?></li>
                    <li><strong>User Agent:</strong> <?php echo $_SERVER['HTTP_USER_AGENT']; ?></li>
                </ul>
            </section>

            <section class="info-card">
                <h2>💻 Development Environment</h2>
                <div class="tools">
                    <div class="tool">
                        <h3>Local Server</h3>
                        <p>XAMPP/WAMP/MAMP installed and running</p>
                    </div>
                    <div class="tool">
                        <h3>Code Editor</h3>
                        <p>VS Code with PHP extensions configured</p>
                    </div>
                    <div class="tool">
                        <h3>Version Control</h3>
                        <p>Git initialized with GitHub repository</p>
                    </div>
                </div>
            </section>

            <section class="info-card">
                <h2>📝 PHP Info</h2>
                <details>
                    <summary>Click to view PHP Configuration</summary>
                    <div class="php-info">
                        <?php
                        ob_start();
                        phpinfo();
                        $phpinfo = ob_get_clean();
                        echo $phpinfo;
                        ?>
                    </div>
                </details>
            </section>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> - ApexPlanet Software Pvt Ltd Internship</p>
            <p>Task 1: Development Environment Setup Complete ✅</p>
        </footer>
    </div>
</body>
</html>

<?php
function checkMySQLConnection() {
    $link = @mysqli_connect('localhost', 'root', '');
    if (!$link) {
        return '❌ Not Connected';
    } else {
        mysqli_close($link);
        return '✅ Connected Successfully';
    }
}
?>