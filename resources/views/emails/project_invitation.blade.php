<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Convite para projeto</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a;">
    <h2>Foste convidado para o projeto "{{ $projectName }}"</h2>
    <p>{{ $inviterName }} convidou-te para te juntares ao projeto.</p>
    <p>Para criar conta e entrar diretamente no projeto, clica no botão abaixo:</p>
    <p>
        <a href="{{ $inviteLink }}" style="display:inline-block;padding:10px 16px;background:#7c3aed;color:white;border-radius:8px;text-decoration:none;">
            Aceitar convite
        </a>
    </p>
    <p>Se não fores tu, podes ignorar este email.</p>
</body>
</html>
