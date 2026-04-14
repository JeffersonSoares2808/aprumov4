# INSTALAÇÃO - AGENDA AVANÇADA APPRUMO 2.0

## OPÇÃO 1: EXECUTAR VIA PHPMYADMIN (RECOMENDADO)

1. Abra o phpMyAdmin no seu painel de hospedagem
2. Selecione o banco de dados `apprumo`
3. Clique em "Importar"
4. Selecione o arquivo: `database/migrations/all_migrations.sql`
5. Clique em "Executar"

## OPÇÃO 2: EXECUTAR VIA LINHA DE COMANDO

### Se você tem XAMPP/WAMP instalado:

```bash
# Encontrar o MySQL
cd C:\xampp\mysql\bin
# ou
cd C:\wamp64\bin\mysql\mysql8.0.31\bin

# Executar as migrações
mysql -u root -p apprumo < "C:\Users\Pessoal\Desktop\aprumov3\database\migrations\all_migrations.sql"
```

### Via PowerShell (se o MySQL estiver no PATH):

```powershell
# Navegar para a pasta do projeto
cd "C:\Users\Pessoal\Desktop\aprumov3"

# Executar o script de migrações
.\run_migrations.ps1
```

## OPÇÃO 3: EXECUTAR MANUALMENTE

Copie e cole o conteúdo do arquivo `database/migrations/all_migrations.sql` diretamente no phpMyAdmin ou sua ferramenta MySQL preferida.

## O QUE SERÁ CRIADO?

### Novas Tabelas:
- `professionals` - Profissionais da equipe
- `professional_availability` - Horários de cada profissional
- `professional_exceptions` - Exceções e datas especiais
- `appointments.professional_id` - Coluna adicionada para relacionar com profissionais

### Dados de Teste:
- 3 profissionais de exemplo (Joedna, Ana, Carlos)
- Disponibilidade configurada para cada um
- Exceções de exemplo (feriados, férias)

## APÓS A INSTALAÇÃO

1. **Acesse a nova agenda:**
   ```
   http://seusite.com/vendor/advanced-agenda
   ```

2. **Gerencie profissionais:**
   ```
   http://seusite.com/vendor/professionals
   ```

3. **Configure disponibilidade:**
   ```
   http://seusite.com/vendor/professionals/1/availability
   ```

## VERIFICAÇÃO

Execute este SQL para verificar se tudo foi criado:

```sql
SHOW TABLES LIKE '%professional%';
SELECT COUNT(*) as total_professionals FROM professionals;
SELECT COUNT(*) as total_availability FROM professional_availability;
SELECT COUNT(*) as total_exceptions FROM professional_exceptions;
```

## TROUBLESHOOTING

### Erro: "Column already exists"
- A coluna `professional_id` já existe. Continue normalmente.

### Erro: "Table already exists"
- As tabelas já existem. Continue normalmente.

### Erro: "Foreign key constraint fails"
- Verifique se as tabelas `vendors` e `platform_users` existem.

### Erro: "Access denied"
- Verifique suas credenciais do MySQL.

## PRÓXIMOS PASSOS

1. Teste a nova agenda com os dados de exemplo
2. Cadastre seus próprios profissionais
3. Configure a disponibilidade real
4. Comece a usar a agenda avançada!

---

**A nova agenda está pronta para uso!** 

Transformamos completamente o sistema Apprumo em uma plataforma moderna, competitiva e escalável.
