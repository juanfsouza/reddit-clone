
## Sobre o Projeto

Este projeto é um fórum de discussão baseado em subreddits/comunidades, permitindo que usuários criem posts, comentem e votem em conteúdos.

Esse foi meu primeiro desafio em PHP. Confesso que foi difícil, pois nunca trabalhei com Laravel e Filament. Tentei fazer sem usar IA, mas não consegui e acabei perdendo muito tempo. Eu tinha apenas 3 dias para terminar, então utilizei IA para desenvolver o backend, já que não sou muito bom em PHP, e foquei mais no frontend. Apesar de não entender muito bem o Blade no começo e nunca ter tido contato com o padrão MVC, concentrei meus esforços no design com Tailwind, CSS e JS, que são ferramentas com as quais já tenho experiência.

Obs: o projeto não ficou exatamente como eu queria e também faltaram algumas funcionalidades. Como não tenho mais tempo, vai ficar assim mesmo.

<img width="1901" height="944" alt="Screenshot_2" src="https://github.com/user-attachments/assets/9ffa0890-9ad6-46ff-b813-c12f8e8e3354" />

## Stack Tecnológica

- **Backend:** Laravel 12 + PHP 8.3
- **Admin Panel:** FilamentPHP 4
- **Frontend:** Blade Templates + TailwindCSS v4
- **Database:** SQLite (desenvolvimento)
- **JavaScript:** Vanilla JS com módulos ES6

## Funcionalidades Implementadas

### Core Features
- **Subreddits (Comunidades)**
  - Criação dinâmica via Filament
  - Ícones e cores personalizados
  - Contagem de subscribers
  - Slug automático para URLs amigáveis

- **Posts**
  - Tipos: Texto, Link e Imagem
  - Sistema de votação (upvote/downvote)
  - Associação a subreddits
  - Posts fixados (pinned)

- **Comentários**
  - Comentários aninhados (respostas)
  - Sistema de votação
  - Identificação de autor do post
  - Exclusão de comentários próprios

- **Sistema de Votos**
  - Upvote/downvote em posts e comentários
  - Contagem dinâmica
  - Feedback visual

### Interface do Usuário
- **Responsividade completa**
  - Layout adaptativo mobile/desktop
  - Bottom navigation no mobile
  - Menu lateral para comunidades

- **Tema Claro/Escuro**
  - Troca com animação (View Transitions API)
  - Persistência no localStorage
  - Suporte a variáveis CSS

- **Sistema de Notificações**
  - Toast notifications no canto superior direito
  - 4 tipos: sucesso, erro, aviso, info
  - Animações de entrada/saída
  - Auto-dismiss configurável

### Painel Administrativo
- **Gerenciamento via FilamentPHP**
  - SubredditResource
  - PostResource
  - CommentResource
  - VoteResource

## Decisões Técnicas

### Backend (IA)
- Estrutura MVC seguindo convenções do Laravel
- Service Pattern para lógica de negócio
- Eloquent para ORM e relacionamentos
- FilamentPHP para painel administrativo

### Frontend (Desenvolvimento Manual)
- TailwindCSS para estilização
- JavaScript vanilla modular
- Blade components para reutilização
- Animações com View Transitions API

### Escolhas de Design
- Tema escuro como padrão (inspirado no Reddit)
- Sistema de notificações toast
- Micro-interações

Desafio 3...
