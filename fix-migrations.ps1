# Script pour corriger l'ordre des migrations
Write-Host "Correction de l'ordre des migrations..." -ForegroundColor Yellow

# Aller dans le dossier des migrations
cd database/migrations

# Supprimer les anciennes migrations problématiques
Remove-Item *create_candidatures_table.php -Force
Remove-Item *create_offres_table.php -Force
Remove-Item *create_notifications_table.php -Force
Remove-Item *create_entretiens_table.php -Force
Remove-Item *create_documents_table.php -Force
Remove-Item *add_fields_to_users_table.php -Force

# Créer les nouvelles migrations dans le bon ordre
cd ../..
php artisan make:migration create_offres_table
php artisan make:migration create_candidatures_table
php artisan make:migration create_notifications_table
php artisan make:migration create_entretiens_table
php artisan make:migration create_documents_table
php artisan make:migration add_fields_to_users_table

Write-Host "Migrations recréées dans le bon ordre!" -ForegroundColor Green