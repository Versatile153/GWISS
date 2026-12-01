<x-mail::message>
# Welcome to GWISS, {{ $name }}! 🎉

We are thrilled to have you on board. Your account has been successfully created as a **{{ ucfirst($role) }}**.

You can now log in to access your dashboard, view updates, and manage your profile.

<x-mail::button :url="$url">
Sign In to Your Portal
</x-mail::button>

If you have any questions or need help getting started, simply reply to this email or contact the ICT office.

In God We Trust,<br>
**God's Wisdom International Secondary School**
</x-mail::message>