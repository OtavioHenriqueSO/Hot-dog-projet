<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hot-Dog</title>

    <link rel="stylesheet" href="resources/css/bootstrap.min.css">
    <link rel="stylesheet" href="resources/icons/bootstrap-icons.css">

    <link rel="stylesheet" href="resources/css/app.css">
</head>

<body>
    <header class="navbar navbar-expand-lg shadow-sm bg-white fixed-top custom-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#" style="color:#14213d;">Hot-Dog Brasília</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#cardapio">Cardápio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#bebidas">Refrigerantes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="login.php">Cadastro/Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom fw-bold" href="#carrinho">Carrinho</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <section id="hero" class="hero-section d-flex align-items-center">
        <div class="container text-center">
            <h1 class="hero-title">O Melhor Hot Dog de Frutal-MG</h1>
            <p class="hero-subtitle"> 13 Anos de Historia preparando Lanches na hora, com qualidade e muito sabor.</p>
            <a href="#cardapio" class="btn hero-btn mt-3">Ver Cardápio</a>
        </div>
    </section>

    <section class="hero-carrossel mt-4">
        <div id="carouselHero" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded-4 shadow-sm">

                <div class="carousel-item active">
                    <img src="" class="d-block w-100" alt="Nossa loja" loading="lazy">
                </div>

                <div class="carousel-item">
                    <img src="" class="d-block w-100" alt="Equipe" loading="lazy">
                </div>

                <div class="carousel-item">
                    <img src="storage/public/ambiente.jpg" class="d-block w-100" alt="Ambiente" loading="lazy">
                </div>

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselHero" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <section class="destaques py-5">
        <div class="container text-center">

            <h2 class="mb-4 fw-bold">Por que escolher nossa Hot-Dog?</h2>

            <div class="row row-cols-1 row-cols-md-3 g-4">

                <div class="col">
                    <div class="p-4 rounded-4 shadow-sm bg-white h-100">
                        <i class="bi bi-lightning-charge fs-1 text-warning"></i>
                        <h4 class="mt-3 fw-semibold">Entrega Rápida</h4>
                        <p class="text-muted">Seu pedido chega sempre quentinho e no tempo certo.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="p-4 rounded-4 shadow-sm bg-white h-100">
                        <i class="bi bi-award fs-1 text-danger"></i>
                        <h4 class="mt-3 fw-semibold">Ingredientes Frescos</h4>
                        <p class="text-muted">Trabalhamos com produtos selecionados para mais sabor.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="p-4 rounded-4 shadow-sm bg-white h-100">
                        <i class="bi bi-cash-coin fs-1 text-success"></i>
                        <h4 class="mt-3 fw-semibold">Preço Justo</h4>
                        <p class="text-muted">O melhor custo-benefício da cidade.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- CARDÁPIO COM MODAL INTEGRADO NOS CARDS -->
    <!-- ========================================= -->

    <section id="cardapio" class="py-5">
        <div class="container">

            <h2 class="text-center mb-5 fw-bold">Cardápio</h2>

            <div class="row g-4">

                <!-- Hot Dog Tradicional -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-produto shadow-sm border-0" data-nome="Hot Dog Tradicional"
                        data-descricao="Pão macio, salsicha especial e molho da casa." data-preco="12.00"
                        data-imagem="storage/produtos/hot-dog.webp" data-bs-toggle="modal" data-bs-target="#modalProduto">

                        <img src="storage/produtos/hot-dog.webp" class="card-img-top produto-img" alt="Hot Dog Tradicional" loading="lazy">

                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Hot Dog Tradicional</h5>
                            <p class="text-muted small mb-2">Pão macio, salsicha especial e molho da casa.</p>
                            <span class="preco fw-semibold">R$ 12,00</span>
                        </div>
                    </div>
                </div>

                <!-- Hot Dog Duplo -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-produto shadow-sm border-0" data-nome="Hot Dog Duplo"
                        data-descricao="Duas salsichas e dobro de sabor." data-preco="16.00"
                        data-imagem="storage/produtos/cachorro-quente.webp" data-bs-toggle="modal" data-bs-target="#modalProduto">

                        <img src="storage/produtos/cachorro-quente.webp" class="card-img-top produto-img" alt="Hot Dog Duplo" loading="lazy">

                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Hot Dog Duplo</h5>
                            <p class="text-muted small mb-2">Duas salsichas e dobro de sabor.</p>
                            <span class="preco fw-semibold">R$ 16,00</span>
                        </div>
                    </div>
                </div>

                <!-- Hot Dog Especial -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-produto shadow-sm border-0" data-nome="Hot Dog Especial"
                        data-descricao="Molhos especiais, batata palha e cheddar." data-preco="18.00"
                        data-imagem="storage/produtos/vista-de-um-delicioso-cachorro-quente.jpg" data-bs-toggle="modal"
                        data-bs-target="#modalProduto">

                        <img src="storage/produtos/vista-de-um-delicioso-cachorro-quente.jpg" class="card-img-top produto-img"
                            loading="lazy"
                            alt="Hot Dog Especial">

                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Hot Dog Especial</h5>
                            <p class="text-muted small mb-2">Molhos especiais, batata palha e cheddar.</p>
                            <span class="preco fw-semibold">R$ 18,00</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section id="bebidas" class="py-5 bg-light">
        <div class="container">

            <h2 class="text-center mb-5 fw-bold">Refrigerantes</h2>

            <div class="row g-4">

                <!-- Coca-Cola -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-produto shadow-sm border-0" data-nome="Coca-Cola 1L"
                        data-descricao="Geladinha, perfeita para compartilhar." data-preco="8.00"
                        data-imagem="storage/produtos/coca1L_descartavel.jpg" data-bs-toggle="modal" data-bs-target="#modalProduto">

                        <img src="storage/produtos/coca1L_descartavel.jpg" class="card-img-top produto-img" alt="Coca-Cola 1L" loading="lazy">

                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Coca-Cola 1L</h5>
                            <p class="text-muted small mb-2">Geladinha, perfeita para compartilhar.</p>
                            <span class="preco fw-semibold">R$ 8,00</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-produto shadow-sm border-0" data-nome="Guaraná Antarctica 350ml"
                        data-descricao="O clássico dos brasileiros." data-preco="5.00" data-imagem="storage/produtos/antartica.png"
                        data-bs-toggle="modal" data-bs-target="#modalProduto">

                        <img src="storage/produtos/antartica.png" class="card-img-top produto-img" alt="Guaraná Antarctica 350ml" loading="lazy">

                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Guaraná Antarctica 350ml</h5>
                            <p class="text-muted small mb-2">O clássico dos brasileiros.</p>
                            <span class="preco fw-semibold">R$ 5,00</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-produto shadow-sm border-0" data-nome="Fanta Laranja 350ml"
                        data-descricao="Refrescante com sabor marcante." data-preco="5.00"
                        data-imagem="storage/produtos/FantaLatajpg.jpg" data-bs-toggle="modal" data-bs-target="#modalProduto">

                        <img src="storage/produtos/FantaLatajpg.jpg" class="card-img-top produto-img" alt="Fanta Laranja" loading="lazy">

                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Fanta Laranja 350ml</h5>
                            <p class="text-muted small mb-2">Refrescante com sabor marcante.</p>
                            <span class="preco fw-semibold">R$ 5,00</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <div class="modal fade" id="modalProduto" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">

                <!-- IMAGEM -->
                <img id="modalImagem" class="w-100" style="height: 220px; object-fit: cover;" loading="lazy" alt="Imagem do produto">
                <div class="p-4">
                    <h4 id="modalNome" class="fw-bold mb-1"></h4>
                    <p id="modalDescricao" class="text-muted small mb-3"></p>
                    <h5 id="modalPreco" class="fw-bold mb-3"></h5>
                    <h6 class="fw-semibold mb-2">Ingredientes extras</h6>
                    <div id="listaExtras" class="d-flex flex-column gap-2 mb-3">
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <span class="fw-semibold">Quantidade</span>

                        <div class="d-flex align-items-center gap-3">
                            <button class="btn btn-outline-secondary btn-sm" id="menos">-</button>
                            <span id="quantidade" class="fs-5">1</span>
                            <button class="btn btn-outline-secondary btn-sm" id="mais">+</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <span class="fw-semibold">Total</span>
                        <span id="totalFinal" class="fw-bold fs-5 text-success">R$ 0,00</span>
                    </div>
                    <button class="btn btn-success w-100 mt-4 py-2 rounded-3 fw-semibold">
                        Adicionar ao carrinho
                    </button>

                </div>
            </div>
        </div>
    </div>


    <!-- Scripts -->
    <script src="resources/js/app.js"></script>
    <script src="resources/js/bootstrap.bundle.min.js"></script>

</body>

</html>