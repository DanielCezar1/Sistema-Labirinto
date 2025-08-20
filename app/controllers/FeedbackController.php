<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
class FeedbackController extends Controller
{

    private $feedbackModel;

    //Construir algo automaticamente - executa todos os dados | Instanciou uma classe e será executado 
    public function __construct()
    {

        $this->feedbackModel = new Feedback();
    }


    public function index()
    {
        $dados = array();


        $this->carregarViews('feedback', $dados);
    }

        public function listar()
    {

        $dados = array();

        $dados['conteudo'] = 'admin/feedback/listar';

        $feedback = $this->feedbackModel->getFeedback();

        $dados['feedback'] = $feedback;



        // var_dump($cursos); caso queire testar o que o cursos irá trazer do banco

        $this->carregarViews('admin/dash', $dados);
    }



    public function enviarEmail()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Sanitiza os dados recebidos do formulário de feedback
            $nome = filter_input(INPUT_POST, 'nome_feedback', FILTER_SANITIZE_SPECIAL_CHARS);
            $idade = filter_input(INPUT_POST, 'idade_feedback', FILTER_SANITIZE_NUMBER_INT);
            $turma = filter_input(INPUT_POST, 'turma_feedback', FILTER_SANITIZE_SPECIAL_CHARS);
            $clareza = filter_input(INPUT_POST, 'clareza_conteudo_feedback', FILTER_SANITIZE_SPECIAL_CHARS);
            $gostou = filter_input(INPUT_POST, 'gostou_mais_feedback', FILTER_SANITIZE_SPECIAL_CHARS);
            $sugestao = filter_input(INPUT_POST, 'sugestao_melhoria_feedback', FILTER_SANITIZE_SPECIAL_CHARS);

            // Validação mínima obrigatória
            if ($nome && $idade && $turma) {

                $feedbackModel = new Feedback();

                $salvar = $feedbackModel->salvarEmail($nome, $idade, $turma, $clareza, $gostou, $sugestao);

                if ($salvar) {

                    require 'vendor/email/Exception.php';
                    require 'vendor/email/PHPMailer.php';
                    require 'vendor/email/SMTP.php';

                    $mail = new PHPMailer();

                    try {
                        // Configurações SMTP
                        $mail->SMTPDebug = 0;
                        $mail->isSMTP();
                        $mail->Host = EMAIL_HOST;
                        $mail->SMTPAuth = true;
                        $mail->Username = EMAIL_USER;
                        $mail->Password = EMAIL_PASS;
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                        $mail->Port = EMAIL_PORT;

                        // Destinatários
                        $mail->setFrom(EMAIL_USER, 'FeedBack Site Labirinto');
                        $mail->addAddress('devnexos@gmail.com', 'Labirinto');

                        // Conteúdo do e-mail
                        $mail->isHTML(true);
                        $mail->Subject = "Novo Feedback Recebido";

                        $corpo = "
                        <h3>Novo Feedback Recebido</h3>
                        <p><strong>Nome:</strong> {$nome}</p>
                        <p><strong>Idade:</strong> {$idade}</p>
                        <p><strong>Turma:</strong> {$turma}</p>
                        <p><strong>Clareza do Conteúdo:</strong> {$clareza}</p>
                        <p><strong>O que mais gostou:</strong> {$gostou}</p>
                        <p><strong>Sugestões de melhoria:</strong> {$sugestao}</p>
                    ";

                        $mail->Body = $corpo;
                        $mail->AltBody = strip_tags(str_replace("</p>", "\n", $corpo));

                        $mail->send();

                        $dados = [
                            'mensagem' => 'Obrigado pelo seu feedback! Em breve entraremos em contato.',
                            'status' => 'success'
                        ];

                        if (session_status() !== PHP_SESSION_ACTIVE) {
                            session_start();
                        }
                    
                        // Define a flag
                        $_SESSION['feedback_sucesso'] = true;
                    
                        // Redireciona para a mesma página do formulário
                        header("Location: " . URL_BASE . "feedback");
                        exit;

                        $this->carregarViews('home', $dados);

                    } catch (Exception $e) {

                        error_log('Erro ao enviar e-mail: ' . $mail->ErrorInfo);

                        $dados = [
                            'mensagem' => 'Seu feedback foi salvo, mas não foi possível enviar o e-mail de notificação.',
                            'status' => 'warning'
                        ];

                        $this->carregarViews('feedback', $dados);
                    }

                } else {
                    $dados = [
                        'mensagem' => 'Erro ao salvar seu feedback. Por favor, tente novamente.',
                        'status' => 'error'
                    ];
                    $this->carregarViews('feedback', $dados);
                }

            } else {
                $dados = [
                    'mensagem' => 'Por favor, preencha todos os campos obrigatórios.',
                    'status' => 'error'
                ];
                $this->carregarViews('feedback', $dados);
            }

        } else {
            $dados = [];
            $this->carregarViews('feedback', $dados);
            echo 'Requisição inválida.';
        }
    }





}

