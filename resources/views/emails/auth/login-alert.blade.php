<x-mail::message>
# New Sign-In Detected

Hello {{ $name }},

We noticed a new sign-in to your GWISS Portal account.

**Time:** {{ $time }}<br>
**IP Address:** {{ $ip }}

If this was you, you can safely ignore this email. 

<x-mail::button :url="route('portal')" color="primary">
Go to Portal
</x-mail::button>

If you did not sign in recently, please reset your password immediately or contact the ICT office.

In God We Trust,<br>
**God's Wisdom International Secondary School**
</x-mail::message>