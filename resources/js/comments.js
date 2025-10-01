// Sistema de comentários para Reddit Clone
let currentParentId = null;

// Função para votar em posts
function votePost(postId, type) {
    if (!isAuthenticated()) {
        showWarning('Faça login para votar');
        return;
    }

    fetch(`/posts/${postId}/vote`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCSRFToken()
        },
        body: JSON.stringify({ type: type })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`post-votes-${postId}`).textContent = data.votes_count;
        } else {
            showError(data.error || 'Erro ao votar');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erro ao votar');
    });
}

// Função para votar em comentários
function voteComment(commentId, type) {
    if (!isAuthenticated()) {
        showWarning('Faça login para votar');
        return;
    }

    fetch(`/comments/${commentId}/vote`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCSRFToken()
        },
        body: JSON.stringify({ type: type })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`comment-votes-${commentId}`).textContent = data.votes_count;
            updateCommentVoteButtons(commentId, type);
        } else {
            showError(data.error || 'Erro ao votar');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erro ao votar');
    });
}

// Função para atualizar cores dos botões de votação dos comentários
function updateCommentVoteButtons(commentId, votedType) {
    const commentContainer = document.getElementById(`comment-votes-${commentId}`).closest('.flex');
    const upvoteBtn = commentContainer.querySelector('.vote-btn.upvote');
    const downvoteBtn = commentContainer.querySelector('.vote-btn.downvote');
    
    upvoteBtn.style.color = '';
    downvoteBtn.style.color = '';
    
    if (votedType === 'upvote') {
        upvoteBtn.style.color = '#10b981';
    } else if (votedType === 'downvote') {
        downvoteBtn.style.color = '#ef4444';
    }
}

// Função para enviar comentário principal
function submitComment(event) {
    event.preventDefault();
    
    const content = document.getElementById('comment-content').value;
    const postId = document.getElementById('comment-form').dataset.postId;
    
    fetch(`/posts/${postId}/comments`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCSRFToken()
        },
        body: JSON.stringify({ content: content })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess(data.message || 'Comentário adicionado com sucesso!');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showError(data.error || 'Erro ao adicionar comentário');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erro ao adicionar comentário');
    });
}

// Função para mostrar campo de resposta inline
function showReplyForm(commentId) {
    console.log('Tentando mostrar formulário para comentário:', commentId);
    
    hideAllReplyForms();
    
    const replyForm = document.getElementById(`reply-form-${commentId}`);
    console.log('Formulário encontrado:', replyForm);
    
    if (replyForm) {
        replyForm.classList.remove('hidden');
        const textarea = replyForm.querySelector('textarea');
        if (textarea) {
            textarea.focus();
        }
    } else {
        console.error('Formulário de resposta não encontrado para comentário:', commentId);
    }
}

// Função para esconder todos os formulários de resposta
function hideAllReplyForms() {
    const replyForms = document.querySelectorAll('[id^="reply-form-"]');
    replyForms.forEach(form => {
        form.classList.add('hidden');
        form.querySelector('textarea').value = '';
    });
}

// Função para cancelar resposta
function cancelReply(commentId) {
    const replyForm = document.getElementById(`reply-form-${commentId}`);
    if (replyForm) {
        replyForm.classList.add('hidden');
        replyForm.querySelector('textarea').value = '';
    }
}

// Função para enviar resposta
function submitReply(event, commentId) {
    event.preventDefault();
    
    const content = document.getElementById(`reply-content-${commentId}`).value;
    const postId = document.getElementById('comment-form').dataset.postId;
    
    fetch(`/posts/${postId}/comments`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCSRFToken()
        },
        body: JSON.stringify({ 
            content: content,
            parent_id: commentId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess(data.message || 'Resposta adicionada com sucesso!');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showError(data.error || 'Erro ao adicionar resposta');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erro ao adicionar resposta');
    });
}

// Função para deletar comentário
function deleteComment(commentId) {
    if (confirm('Tem certeza que deseja deletar este comentário?')) {
        fetch(`/comments/${commentId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(data.message || 'Comentário removido com sucesso!');
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showError(data.error || 'Erro ao deletar comentário');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Erro ao deletar comentário');
        });
    }
}

// Função para alternar dropdown de perfil
function toggleProfileDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
}

// Função para alternar dropdown de comentário
function toggleCommentDropdown(commentId) {
    const allDropdowns = document.querySelectorAll('[id^="comment-dropdown-"]');
    allDropdowns.forEach(dropdown => {
        if (dropdown.id !== `comment-dropdown-${commentId}`) {
            dropdown.classList.add('hidden');
        }
    });
    
    const dropdown = document.getElementById(`comment-dropdown-${commentId}`);
    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
}

// Funções auxiliares
function isAuthenticated() {
    return document.querySelector('meta[name="user-authenticated"]')?.getAttribute('content') === 'true';
}

function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

// Fechar dropdowns ao clicar fora
document.addEventListener('click', function(event) {
    if (!event.target.closest('[id^="comment-dropdown-"]') && !event.target.closest('button[onclick^="toggleCommentDropdown"]')) {
        const allDropdowns = document.querySelectorAll('[id^="comment-dropdown-"]');
        allDropdowns.forEach(dropdown => {
            dropdown.classList.add('hidden');
        });
    }
});

// Inicialização quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', function() {
    console.log('Comments.js loaded successfully!');
    
    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', submitComment);
        console.log('Comment form found and initialized');
    }
    
    hideAllReplyForms();
    
    const allDropdowns = document.querySelectorAll('[id^="comment-dropdown-"]');
    allDropdowns.forEach(dropdown => {
        dropdown.classList.add('hidden');
    });
    
    // Teste para verificar se as funções estão disponíveis
    console.log('showReplyForm available:', typeof window.showReplyForm);
    console.log('submitReply available:', typeof window.submitReply);
});

// Exportar funções globalmente para uso em onclick inline
window.votePost = votePost;
window.voteComment = voteComment;
window.submitComment = submitComment;
window.showReplyForm = showReplyForm;
window.cancelReply = cancelReply;
window.submitReply = submitReply;
window.deleteComment = deleteComment;
window.toggleProfileDropdown = toggleProfileDropdown;
window.toggleCommentDropdown = toggleCommentDropdown;