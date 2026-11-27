const API_BASE = '/senac-pi2-esteticadg93/backend/controllers';

const DG93Auth = (() => {

    async function login(email, senha) {
        const resposta = await fetch(`${API_BASE}/login.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'include',
            body: JSON.stringify({ email, senha })
        });

        const dados = await resposta.json();

        if (!resposta.ok) {
            throw new Error(dados.mensagem || 'Erro ao entrar.');
        }

        return dados;
    }

    async function logout() {
        const resposta = await fetch(`${API_BASE}/logout.php`, {
            method: 'POST',
            credentials: 'include'
        });

        const dados = await resposta.json();

        if (!resposta.ok) {
            throw new Error(dados.mensagem || 'Erro ao sair.');
        }

        return dados;
    }

    async function getUsuarioLogado() {
        const resposta = await fetch(`${API_BASE}/verificar-sessao.php`, {
            credentials: 'include'
        });

        if (!resposta.ok) return null;

        return await resposta.json();
    }

    return { login, logout, getUsuarioLogado };

})();