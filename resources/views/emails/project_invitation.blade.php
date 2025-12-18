<h3>Hi {{ $mailData['receiver_name'] }},</h3>
<p>You have been invited to join the project <strong>{{ $mailData['project_name'] }}</strong>.</p>

<p>Click the link below to accept the invitation:</p>

<a href="{{ $mailData['accept_url'] }}">Accept Invitation</a>

<p>If you do not want to join, simply ignore this email.</p>
