# Script para executar migrações do Apprumo 2.0
# Execute este script no PowerShell como Administrador

# Configurações
$mysqlPath = "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe"
$databaseName = "apprumo"
$username = "root"

# Verificar se o MySQL está instalado
if (-not (Test-Path $mysqlPath)) {
    # Tentar encontrar MySQL em locais alternativos
    $possiblePaths = @(
        "C:\xampp\mysql\bin\mysql.exe",
        "C:\wamp64\bin\mysql\mysql8.0.31\bin\mysql.exe",
        "C:\mysql\bin\mysql.exe"
    )
    
    foreach ($path in $possiblePaths) {
        if (Test-Path $path) {
            $mysqlPath = $path
            break
        }
    }
    
    if (-not (Test-Path $mysqlPath)) {
        Write-Host "MySQL não encontrado. Por favor, instale o MySQL ou XAMPP/WAMP." -ForegroundColor Red
        Write-Host "Ou especifique o caminho do mysql.exe na variável \$mysqlPath" -ForegroundColor Yellow
        exit 1
    }
}

Write-Host "MySQL encontrado em: $mysqlPath" -ForegroundColor Green

# Lista de migrações para executar
$migrations = @(
    "database\migrations\001_create_professionals_table.sql",
    "database\migrations\002_create_professional_availability_table.sql", 
    "database\migrations\003_create_professional_exceptions_table.sql",
    "database\migrations\004_update_appointments_table.sql"
)

# Executar cada migração
foreach ($migration in $migrations) {
    if (Test-Path $migration) {
        Write-Host "Executando migração: $migration" -ForegroundColor Cyan
        
        try {
            # Ler o conteúdo do arquivo SQL
            $sqlContent = Get-Content $migration -Raw
            
            # Executar no MySQL
            $password = Read-Host "Digite a senha do MySQL (usuário: $username)" -AsSecureString
            $passwordPlain = [System.Runtime.InteropServices.Marshal]::PtrToStringAuto([System.Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))
            
            $args = @("-u$username", "-p$passwordPlain", $databaseName, "-e", $sqlContent)
            & $mysqlPath $args
            
            if ($LASTEXITCODE -eq 0) {
                Write-Host "Migração $migration executada com sucesso!" -ForegroundColor Green
            } else {
                Write-Host "Erro ao executar migração $migration" -ForegroundColor Red
            }
        }
        catch {
            Write-Host "Erro ao processar migração $migration : $($_.Exception.Message)" -ForegroundColor Red
        }
    } else {
        Write-Host "Arquivo de migração não encontrado: $migration" -ForegroundColor Yellow
    }
}

# Inserir dados de teste
Write-Host "Inserindo dados de teste..." -ForegroundColor Cyan
$seedFile = "database\seed\professionals_seed.sql"

if (Test-Path $seedFile) {
    try {
        $sqlContent = Get-Content $seedFile -Raw
        $args = @("-u$username", "-p$passwordPlain", $databaseName, "-e", $sqlContent)
        & $mysqlPath $args
        
        if ($LASTEXITCODE -eq 0) {
            Write-Host "Dados de teste inseridos com sucesso!" -ForegroundColor Green
        } else {
            Write-Host "Erro ao inserir dados de teste" -ForegroundColor Red
        }
    }
    catch {
        Write-Host "Erro ao inserir dados de teste : $($_.Exception.Message)" -ForegroundColor Red
    }
} else {
    Write-Host "Arquivo de dados de teste não encontrado: $seedFile" -ForegroundColor Yellow
}

Write-Host "Processo concluído!" -ForegroundColor Green
Write-Host "A nova agenda avançada está pronta para uso." -ForegroundColor Green
Write-Host "Acesse: /vendor/advanced-agenda" -ForegroundColor Cyan
