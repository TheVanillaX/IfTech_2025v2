<?php include "header.php" ?>

<div class="container text-center mb-3 mt-3">
    
    <!-- Atualizando título para loja de jogos -->
    <h2>Cadastrar Jogo/Console:</h2>
    <div class="d-flex justify-content-center mb-3">
        <div class="row">
            <div class="col-12">
                <form action="actionProduto.php" method="POST" class="was-validated" enctype="multipart/form-data">
                    <div class="form-floating mb-3 mt-3">
                        <input type="file" class="form-control" id="fotoProduto" name="fotoProduto" required>
                        <label for="fotoProduto">Foto</label>
                        <div class="valid-feedback"></div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mb-3 mt-3">
                        <input type="text" class="form-control" id="nomeProduto" placeholder="Nome" name="nomeProduto" required>
                        <!-- Alterando label para jogos/consoles -->
                        <label for="nomeProduto">Nome do Jogo/Console</label>
                        <div class="valid-feedback"></div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mb-3 mt-3">
                        <textarea class="form-control" id="descricaoProduto" placeholder="Informe uma breve descrição sobre o Jogo/Console" name="descricaoProduto" required></textarea>
                        <!-- Alterando placeholder e label para jogos/consoles -->
                        <label for="descricaoProduto">Descrição do Jogo/Console</label>
                        <div class="valid-feedback"></div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-floating mt-3 mb-3">
                        <input type="text" class="form-control" id="valorProduto" placeholder="Valor do Jogo/Console" name="valorProduto" required>
                        <!-- Alterando placeholder para jogos/consoles -->
                        <label for="valorProduto">Valor do Jogo/Console (R$):</label>
                        <div class="valid-feedback"></div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <!-- Atualizando texto do botão -->
                    <button type="submit" class="btn btn-success">Cadastrar Jogo/Console</button>
                </form>
            </div>
        </div>
    </div>
    <br>

</div>

<?php include "footer.php" ?>
