<x-mail::message>
# {{ $book->designation }}

Voici les détails du livre que vous avez consulté :

- **Auteur :** {{ $book->auteur }}
- **Type :** {{ $book->type }}
- **Éditeur :** {{ $book->editeur }}
- **Catégorie :** {{ $book->category->name ?? 'N/A' }}
- **Prix :** ${{ $book->prix }}

**Description :**
{{ $book->description }}

<x-mail::button :url="route('book.show', $book->id)">
Voir le livre sur le site
</x-mail::button>

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
