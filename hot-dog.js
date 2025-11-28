let carrinho = [];

// elementos
const animacao = document.getElementById("animacao");
const botaoAnimar = document.getElementById("carrinho");
const listaCarrinhoEl = document.getElementById("lista-carrinho");
const botaoLimpar = document.getElementById("limpar");
const saborlanche = document.getElementById("sabor-pizza")

function exibirAlerta(mensagem, tipo = 'success', duracao = 3000) {
    const container = document.getElementById('alertContainer');
    if (!container) return;

    const alerta = document.createElement('div');
    alerta.className = `alert alert-${tipo} alert-dismissible fade show`;
    alerta.setAttribute('role', 'alert');
    alerta.innerHTML = `
        ${mensagem}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    container.appendChild(alerta);

    setTimeout(() => {
        alerta.classList.add('fade-out');
        setTimeout(() => alerta.remove(), 300); 
    }, duracao);
}

function atualizarCarrinho() {
    if (!listaCarrinhoEl) return;
    listaCarrinhoEl.innerHTML = "";

    if (carrinho.length === 0) {
    if (carrinho.length === 0) {
    listaCarrinhoEl.style.display = "block"; 
    listaCarrinhoEl.innerHTML = '<li style="padding:10px; text-align:center; color:#888;">Seu carrinho está vazio</li>';
    if (botaoLimpar) botaoLimpar.style.display = "none";
    const pagamento = document.getElementById("pagamento");
    if (pagamento) pagamento.style.display = "none";
    return;
} 
 }
    if (botaoLimpar) botaoLimpar.style.display = "";
    const pagamento = document.getElementById("pagamento");
    if (pagamento) pagamento.style.display = "";

    carrinho.forEach(item => {
        const li = document.createElement("li");
        li.innerText = item;
        li.style.padding = "6px 0";
        li.style.borderBottom = "1px solid #eee";
        listaCarrinhoEl.appendChild(li);
    });
    listaCarrinhoEl.style.display = "block";
}

function adicionarAoCarrinho(nome) {
    carrinho.push(nome);
    atualizarCarrinho();
    abrirCarrinho();
    exibirAlerta(`✓ ${nome} adicionado ao carrinho com sucesso!`);
}

function limparCarrinho() {
    carrinho = [];
    atualizarCarrinho();
}

function abrirCarrinho() {
    if (!animacao) return;
    animacao.classList.remove('sair');
    animacao.classList.add('entrar');
}

function fecharCarrinho() {
    if (!animacao) return;
    animacao.classList.remove('entrar');
    animacao.classList.add('sair');
}


if (botaoAnimar) {
    botaoAnimar.addEventListener('click', (e) => {
        e.preventDefault();
        if (!animacao) return;
        if (animacao.classList.contains('entrar')) {
            fecharCarrinho();
        } else {
            abrirCarrinho();
        }
    });
}

document.querySelectorAll('.lanche:not(.pizza), .pedido').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const card = btn.closest('.card');
        let nome = null;

        if (card) {
            const titulo = card.querySelector('.card-title');
            if (titulo) nome = titulo.innerText.trim();
        }

        if (!nome) {
            const ref = btn.closest('.carousel-item');
            if (ref) {
                const h = ref.querySelector('.refri');
                if (h) nome = h.innerText.trim();
            }
        }

        if (!nome) nome = 'Item';

        adicionarAoCarrinho(nome);
        console.log('Carrinho:', carrinho);
    });
});

if (botaoLimpar) {
    botaoLimpar.addEventListener('click', (e) => {
        e.preventDefault();
        limparCarrinho();
    });
}


document.body.addEventListener('click', function(e) {
    if (animacao && animacao.classList.contains('entrar')) {
        if (!animacao.contains(e.target) && e.target !== botaoAnimar) {
            fecharCarrinho();
        }
    }
});

if (saborlanche) {
    saborlanche.addEventListener('click', () => {
        const sabor = document.getElementById("saborPizza");
        const pedido = `${sabor ? sabor.value : 'Indefinido'}`;
        adicionarAoCarrinho(pedido);

        const modal = bootstrap.Modal.getInstance(document.getElementById('modalPizza'));
        modal.hide();
    });
}
atualizarCarrinho();