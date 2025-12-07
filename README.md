# Meus Livros (Projeto Laravel)

## Integrantes
- João Borges
- Natâny Dias
- Renan Soares

## Descrição
Projeto mini em Laravel: catálogo de livros com listagem e página de detalhe.

## Como rodar localmente
1. Clonar o repositório:
   `git clone `
2. Entrar na pasta:
   `cd trabalho-laravel`
3. Instalar dependências PHP:
   `composer install`
4. Criar `.env` (copiar `.env.example`) e configurar se necessário:
   `cp .env.example .env`
5. Gerar chave:
   `php artisan key:generate`
6. Banco (SQLite por padrão) — rodar migrações e seed:
   `php artisan migrate:fresh --seed`
7. Rodar o servidor:
   `php artisan serve`
8. Acessar:
   `http://127.0.0.1:8000/livros`

## O que entregar
- Vídeo:  
- Link do repositório: https://github.com/SEU_USUARIO/trabalho-laravel

## Observações
- Projeto usa PHP 8.x e Laravel 12.x.
