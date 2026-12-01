 
<!DOCTYPE html>
<html lang="pt-BR">
 
<head>
 
    <meta charset="UTF-8">
 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <title>Pagamento com Cartão</title>
 
    <link rel="stylesheet" href="../css/style.css">
 
</head>
 
<body>
 
    <div class="aplicacao">
 
 
        <aside class="menu-lateral">
 
            <div class="marca">
 
                <div class="icone-marca">RS</div>
 
                <div>
                    <strong>RS <span>Home</span></strong>
                    <small>Informática</small>
                </div>
 
            </div>
 
 
            <nav class="navegacao">
 
                <a href="../index.html">
                    🏠
                    <span>Início</span>
                </a>
 
                <a href="produtos.html">
                    💻
                    <span>Produtos</span>
                </a>
 
                <a href="compras.html" class="ativo">
                    🛒
                    <span>Compras</span>
                </a>
 
                <a href="sobre.html">
                    ℹ️
                    <span>Sobre</span>
                </a>
 
            </nav>
 
 
            <div class="menu-inferior">
 
                <div class="card-ajuda">
 
                    <div class="icone-ajuda">?</div>
 
                    <div>
                        <strong>Precisa de ajuda?</strong>
                        <small>Fale conosco</small>
                    </div>
 
                </div>
 
            </div>
 
        </aside>
 
 
        <main class="conteudo">
 
 
            <header class="topo">
 
                <div>
 
                    <span class="mini-titulo">
                        PAGAMENTO
                    </span>
 
                    <h1>
                        Cartão de crédito
                    </h1>
 
                </div>
 
 
                <div class="perfil">
 
                    <div class="avatar">RS</div>
 
                    <div>
                        <strong>Cliente</strong>
                        <small>Pagamento seguro</small>
                    </div>
 
                </div>
 
            </header>
 
 
            <div class="area-central">
 
 
                <section class="formulario-pagamento">
 
 
                    <div class="resumo-mini">
 
                        <span>
                            Produto
                        </span>
 
                        <strong>
                            Notebook Pro
                        </strong>
 
                        <b>
                            R$ 3.499,90
                        </b>
 
                    </div>
 
 
                    <form
                        action="resultado.html"
                        method="post">
 
 
                        <div class="campo">
 
                            <label for="nome">
                                Nome completo
                            </label>
 
                            <input
                                type="text"
                                id="nome"
                                name="nome"
                                placeholder="Digite seu nome">
 
                        </div>
 
 
                        <div class="linha-formulario">
 
 
                            <div class="campo">
 
                                <label for="numero">
                                    Número do cartão
                                </label>
 
                                <input
                                    type="text"
                                    id="numero"
                                    name="numero"
                                    placeholder="0000 0000 0000 0000">
 
                            </div>
 
 
                            <div class="campo">
 
                                <label for="validade">
                                    Validade
                                </label>
 
                                <input
                                    type="text"
                                    id="validade"
                                    name="validade"
                                    placeholder="MM/AA">
 
                            </div>
 
                        </div>
 
 
                        <div class="linha-formulario">
 
 
                            <div class="campo">
 
                                <label for="titular">
                                    Nome no cartão
                                </label>
 
                                <input
                                    type="text"
                                    id="titular"
                                    name="titular"
                                    placeholder="Nome do titular">
 
                            </div>
 
 
                            <div class="campo">
 
                                <label for="cvv">
                                    CVV
                                </label>
 
                                <input
                                    type="text"
                                    id="cvv"
                                    name="cvv"
                                    placeholder="123">
 
                            </div>
 
                        </div>
 
 
                        <div class="acoes-formulario">
 
                            <a
                                href="compras.html"
                                class="botao-secundario">
 
                                Cancelar
 
                            </a>
 
 
                            <button
                                type="submit"
                                class="botao-principal">
 
                                Confirmar pagamento
 
                            </button>
 
                        </div>
 
 
                    </form>
 
                </section>
 
            </div>
 
 
            <footer class="rodape">
 
                <span>
                    © 2026 RS Home Informática
                </span>
 
                <span>
                    Projeto educacional
                </span>
 
            </footer>
 
        </main>
 
    </div>
 
</body>
 
</html>
 
 
 