<?php   
session_start();
function data($data){
    return date("d/m/Y", strtotime($data));
}
//print_r($_POST);
//$d = strtotime($_POST['data']);
 if(isset($_POST['msg'])){
	 $_SESSION['msg'] = $_POST['msg'];
 }
//echo($_GET['mail']);
$emailC = "";
$nomemailC =  "";
if(isset($_GET['mail']) && $_GET['mail'] != ""){
        switch($_GET['mail']){
            case 'fer': 
                $assunto = "Solicitação de Férias";	
				$email = "dp@isoradiologia.com.br";
				$nomemail = "RH";
                break;
            case 'banc' : 
                 $assunto = "Solicitação de Banco de Horas";	
				$email = "dp@isoradiologia.com.br";
				$nomemail = "RH";	
                break;
            case 'mov': 
                $assunto = "Solicitação de Movimento";	
				$email = "dp@isoradiologia.com.br";
				$nomemail = "RH";	
                break;
			case 'fin':
				$assunto = "Solicitações Financeiras";	
				$email = "financeiro@isoradiologia.com.br";
				$nomemail = "Financeiro";	
                break;
			case 'ti':
				$assunto = "Chamdo aberto Intranet";	
				$email = "ti@isoradiologia.com.br";
				$nomemail = "Servicedesk";	
                break;
			case 'atv':
				$assunto = "Solicitação Atendimento Virtual";	
				$email = "marketing@isoradiologia.com.br";
				$nomemail = "Atendimento Virtual";	
                break;
			case 'reu':
				$assunto = "Solicitação de Reunião";	
				$email = "administracao@isoradiologia.com.br";
				$nomemail = "Solicitação de Reunião";	
                break;
			case 'req':
				$assunto = "Solicitação de Materiais";	
				$email = "administracao@isoradiologia.com.br";
				$nomemail = "Solicitação de Materiais";	
                break;
			case 'manu':
				$assunto = "Solicitação de Manutenção";	
				$email = "administracao@isoradiologia.com.br";
				$nomemail = "Solicitação de Manutenção";	
                break;
			case 'admw':
				$assunto = "Informações para Administrativo";	
				$email = "administracao@isoradiologia.com.br";
				$nomemail = "Informações para Administrativo";	
                break;
			case 'conv':
				$assunto = "Lançamento de Convenios";	
				$email = "convenio@isoradiologia.com.br";
				$nomemail = "Lançamento de Convenios";	
                break;
			case 'conv':
				$assunto = "Histórico de Convenios";	
				$email = "convenio@isoradiologia.com.br";
				$nomemail = "Histórico de Convenios";	
                break;
			case 'tomo':
				$assunto = "Status de Tomografia";	
				$email = "tomografia3d@isoradiologia.com.br";
				$nomemail = "Status de Tomografia";	
                break;
			case 'tomo':
				$assunto = "Status de iTero";	
				$email = "tomografia3d@isoradiologia.com.br";
				$nomemail = "Status de Itero";	
                break;
			case 'dir':
				$assunto = "Solicitação para Diretoria";	
				$email = "diretoria@isoradiologia.com.br";
				$nomemail = "Solicitação para Diretoria";	
				$emailC = "administracao@isoradiologia.com.br";
				$nomemailC =  "Solicitação para Diretoria";
                break;
        }
    }

$msg ="
<html>
<head>
<title>" . $nomemail . "</title>
</head>
<body> " . $_SESSION['msg'] . "  </br></br>
<table>
<tr>
<th>Atenciosamente</th>
</tr>
<tr>
<td><b>" . $_SESSION['nome'] .
"</b></td>
</tr>
</table>
</body>
</html>";
// Inclui o arquivo class.phpmailer.php localizado na mesma pasta do arquivo php 
include "PHPMailer-master/PHPMailerAutoload.php"; 
echo $msg;
// Inicia a classe PHPMailer 
$mail = new PHPMailer(); 
 
// Método de envio 
$mail->IsSMTP(); 
 $mail->SMTPDebug = 0;
// Enviar por SMTP 
$mail->Host = "smtp.gmail.com"; 
 
// Você pode alterar este parametro para o endereço de SMTP do seu provedor 
$mail->Port = 587; 
 
 
// Usar autenticação SMTP (obrigatório) 
$mail->SMTPAuth = true; 
 
// Usuário do servidor SMTP (endereço de email) 
// obs: Use a mesma senha da sua conta de email 
$mail->Username = 'intranetiso4@gmail.com'; 
$mail->Password = 'IRUq@ET%HtwX'; 
 
// Configurações de compatibilidade para autenticação em TLS 
$mail->SMTPOptions = array( 'ssl' => array( 'verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true ) ); 
 
// Você pode habilitar esta opção caso tenha problemas. Assim pode identificar mensagens de erro. 
// $mail->SMTPDebug = 2; 
 
// Define o remetente 
// Seu e-mail 
$mail->From = "intranetiso4@gmail.com"; 
 
// Seu nome 
$mail->FromName = "INTRANET"; 
 
// Define o(s) destinatário(s) 
$mail->AddAddress($email, $nomemail); 
 
// Opcional: mais de um destinatário
// $mail->AddAddress('fernando@email.com'); 
 
// Opcionais: CC e BCC
 $mail->AddCC($emailC, $nomemailC); 
// $mail->AddBCC('roberto@gmail.com', 'Roberto'); 
 
// Definir se o e-mail é em formato HTML ou texto plano 
// Formato HTML . Use "false" para enviar em formato texto simples ou "true" para HTML.
$mail->IsHTML(true); 
 
// Charset (opcional) 
$mail->CharSet = 'UTF-8'; 
 
// Assunto da mensagem 
$mail->Subject = $assunto; 
 
// Corpo do email 
$mail->Body = $msg; 
 
// Opcional: Anexos 
// $mail->AddAttachment("/home/usuario/public_html/documento.pdf", "documento.pdf"); 
 //print_r($mail);
// Envia o e-mail 
$enviado = $mail->Send(); 
 //var_dump($enviado);
// Exibe uma mensagem de resultado 
if ($enviado) 
{ 
    header("location: home.php");
} else { 
    echo $erro = $mail->ErrorInfo; 
} 
 
 
?>