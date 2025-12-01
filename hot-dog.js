document.querySelectorAll('.card-produto').forEach(card => {
  card.addEventListener('click', () => {

    // Preenche o modal
    document.getElementById('modalNome').innerText = card.dataset.nome;
    document.getElementById('modalDescricao').innerText = card.dataset.descricao;
    document.getElementById('modalPreco').innerText = "R$ " + card.dataset.preco;
    document.getElementById('modalImagem').src = card.dataset.imagem;
    document.getElementById('quantidade').innerText = 1;

    // Abre o modal
    const modal = new bootstrap.Modal(document.getElementById('modalProduto'));
    modal.show();
  });
});
let qtd = 1;

document.getElementById('mais').addEventListener('click', () => {
  qtd++;
  document.getElementById('quantidade').innerText = qtd;
});

document.getElementById('menos').addEventListener('click', () => {
  if (qtd > 1) qtd--;
  document.getElementById('quantidade').innerText = qtd;
});
