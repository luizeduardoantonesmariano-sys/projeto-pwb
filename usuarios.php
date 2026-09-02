<?php include "cabecalho.php"; ?>

<div class="row">
    <div class="col-12">
        <div class="card">
           <div class = "card-header">
                pesquisar usuarios
            </div><!-- Fechador do Card-header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-2">
                        <a href="novoUsuario.php" class="btn btn-success">
                                novo usuario
                        </a>
                    </div><!-- Fechador da COL-2 -->
                    <div class="col-8">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control">
                            <button class="btn btn-primary" type="button">
                                pesquisar
                            </button>
                        </div>
                    </div><!-- Fechador da COL-8 -->
                </div><!-- Fechador da ROW -->
            </div><!-- Fechador do Card-body -->
        </div><!-- Fechador do Card -->
    </div><!-- Fechador da COL-12 -->
</div><!-- Fechador da ROW -->

<?php include "rodape.php"; ?>