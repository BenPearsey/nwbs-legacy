<h1>Welcome to the Team!</h1>
<p>Hi {{ $details['name'] }},</p>
<p>Your account has been created. Your Agent ID is: {{ $details['agent_id'] }}. Below are your login credentials:</p>
<ul>
    <li><strong>Email:</strong> {{ $details['email'] }}</li>
    <li><strong>Temporary Password:</strong> {{ $details['password'] }}</li>
</ul>
<p>You can log in at <a href="{{ $details['login_url'] }}">{{ $details['login_url'] }}</a>.</p>
<p>Welcome aboard!</p>
