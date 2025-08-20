


<link rel="stylesheet" href="<?= URL_BASE ?>assets/css/lightbox.css">
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Listar FeedBack</h3>


    </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Turma</th>
                    <th>Clareza Conteudo</th>
                    <th>Feedback</th>
                    <th>Sugestões para Melhorar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($feedback as $linha): ?>
                    <tr>
                        <td><?= $linha['nome_feedback']; ?></td>
                        <td><?= $linha['idade_feedback']; ?></td>
                        <td><?= $linha['turma_feedback']; ?></td>
                        <td><?= $linha['clareza_conteudo_feedback']; ?></td>
                        <td><?= $linha['gostou_mais_feedback']; ?></td>
                        <td><?= $linha['sugestao_melhoria_feedback']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>


<!-- Modal para desativar curso -->
<div class="modal fade" id="desativarCurso" tabindex="-1" role="dialog" aria-labelledby="desativarCursoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="desativarCursoLabel">Desativar Curso</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja desativar esse curso?</p>
                <input type="hidden" id="idCurso" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="naoDesativar">Não</button>
                <button type="button" class="btn btn-primary" id="simDesativar">Sim</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Script para mudar o status de publicar para ativo

    document.querySelectorAll('.toggle-status').forEach(input => {
        input.addEventListener('change', function() {

            const id = this.dataset.id;
            const status = this.checked ? 'Ativo' : 'Pendente';


            // Requisição AJAX com fetch

            fetch('<?= URL_BASE ?>curso/atualizarStatus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_curso: id,
                        status_curso: status
                    })
                })

                .then(response => response.json())
                .then(data => {
                    if (!data.sucesso) {
                        alert('Erro ao atualizar Status');
                        this.checked = !this.checked
                    } else {
                        $('#desativarCurso').modal('hide');
                        setTimeout(() => {
                            location.reload();
                        }, 100)
                        alert('Feito com sucesso')
                    }
                })

                .catch(() => {
                    alert('Erro de comunicação')
                    this.checked = !this.checked
                })

        })

    })

    // Script para abrir o modal e desativar o curso


    function abrirModalDesativar(idCurso) {

        if ($('#desativarCurso').hasClass('show')) {
            return;
        }

        document.getElementById('idCurso').value = idCurso

        $('#desativarCurso').modal('show');

        // Ao clicar no botão sim


        document.getElementById('simDesativar').addEventListener('click', function() {

            const idCurso = document.getElementById('idCurso').value

            console.log(idCurso)

            if (idCurso) {
                desativarCurso(idCurso)
            }

        })

        document.getElementById('naoDesativar').addEventListener('click', function() {
            $('#desativarCurso').modal('hide')
        })

        // Funcao em ajax para realizar uma solicitação ao controller curso, chamado o metodo desativar


        function desativarCurso(idCurso) {

            fetch(`<?= URL_BASE ?>curso/desativar/${idCurso}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    // se o codigo de resposta não for OK, mande um erro
                    if (!response.ok) {
                        throw new Error(`ERRO HTTP: ${responde.status}`)
                    }
                    return response.json()
                })
                .then(data => {
                    // Se a resposta for  Ok, fecha o modal e atualiza a pagina
                    if (data.sucesso) {
                        console.log("Curso desativado com SUCESSO!")
                        $('#desativarCurso').modal('hide');
                        setTimeout(() => {
                            location.reload();
                        }, 500)
                    } else {
                        console.log("Ocorreu um erro ao desativar")
                    alert(data.mensagem)
                    }
                })
                .catch(error => {
                    console.error('Erro: ', error)
                    alert(data.mensagem)
                })


        }
    }
</script>