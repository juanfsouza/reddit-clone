# Reddit Clone

Um clone simplificado do Reddit construído com Laravel 12, FilamentPHP 4 e TailwindCSS.

## 🚀 Tecnologias

- **Backend**: Laravel 12 + PHP 8.3
- **Admin Panel**: FilamentPHP 4
- **Frontend**: Blade + TailwindCSS
- **Database**: SQLite (dev) / PostgreSQL (prod)

## 📁 Estrutura do Projeto

```
app/
├── Features/           # Features organizadas por domínio
│   └── Subreddit/     # Tudo relacionado a subreddits
├── Http/              # Controllers e Requests
├── Models/            # Eloquent Models
└── Providers/         # Service Providers

resources/
├── views/
│   ├── components/    # Blade Components
│   ├── layouts/       # Layouts base
│   └── subreddits/    # Views por feature
└── css/              # Estilos TailwindCSS
```

## 🛠️ Instalação

```bash
# Instalar dependências
composer install
npm install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Executar migrations e seeders
php artisan migrate --seed

# Iniciar servidor
php artisan serve
npm run dev
```

## 🔑 Acesso

- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin
  - Email: admin@reddit-clone.com
  - Senha: password

## 📝 Funcionalidades

- ✅ Subreddits (comunidades)
- ✅ Posts com votos
- ✅ Comentários
- ✅ Painel administrativo
- ✅ Interface responsiva

## 🎯 Próximos Passos

- [ ] Sistema de autenticação
- [ ] Sistema de votos interativo
- [ ] Upload de imagens
- [ ] Notificações