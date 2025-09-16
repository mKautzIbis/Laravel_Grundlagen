# Laravel Grundlagen Projekt

Dieses Projekt dient als praktische Einführung in grundlegende Laravel-Konzepte. Es implementiert ein einfaches Blog-System mit Benutzern, Beiträgen und Themen.

## 📋 Projektübersicht

Das Projekt demonstriert folgende Laravel-Konzepte:
- **Migrations**: Datenbankschema-Definition und -Verwaltung
- **Eloquent ORM**: Modellierung von Datenbankbeziehungen
- **MVC-Architektur**: Trennung von Modell, View und Controller
- **Routing**: Definition von Web-Routen
- **Blade Templating**: Dynamische HTML-Generierung
- **Eager Loading**: Optimierte Datenabfragen
- **Pagination**: Seitenweise Anzeige von Ergebnissen

## 🛠️ Installation

1. Klonen Sie das Repository
2. Installieren Sie die Abhängigkeiten:
   ```bash
   composer install
   npm install
   ```
3. Kopieren Sie die `.env`-Datei und konfigurieren Sie die Datenbank:
   ```bash
   cp .env.example .env
   ```
4. Generieren Sie den Anwendungsschlüssel:
   ```bash
   php artisan key:generate
   ```
5. Führen Sie die Migrationen und Seeder aus:
   ```bash
   php artisan migrate --seed
   ```
6. Starten Sie den Entwicklungsserver:
   ```bash
   php artisan serve
   ```

## 📚 Laravel-Konzepte im Detail

### 1. Migrations
Migrations sind wie Versionskontrollen für Ihre Datenbank. Sie erlauben es Ihnen, Änderungen am Datenbankschema zu verfolgen und zwischen verschiedenen Versionen zu wechseln.

**Beispiel:**
```php
// Erstellt eine neue Tabelle für Beiträge
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('body');
    $table->foreignId('author_id')->constrained('users');
    $table->timestamps();
});
```

### 2. Eloquent ORM & Modelle
Eloquent ist Laravels ORM (Object-Relational Mapping), das eine einfache und elegante Möglichkeit bietet, mit der Datenbank zu interagieren.

**Post-Modell:**
```php
class Post extends Model
{
    use HasFactory;
    
    // Eager Loading der Beziehungen
    protected $with = ['user', 'topics'];

    // 1:n Beziehung zu User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // n:m Beziehung zu Topics
    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }
}
```

### 3. Controller
Controller verarbeiten die Anwendungslogik und vermitteln zwischen Modellen und Views.

**HomeController:**
```php
public function index()
{
    // Paginierung der Beiträge (10 pro Seite)
    $posts = Post::simplePaginate(10);
    return view('welcome', ['posts' => $posts]);
}
```

### 4. Routing
Definiert die URL-Struktur der Anwendung und weist Anfragen den entsprechenden Controllern zu.

**web.php:**
```php
Route::get('/', [HomeController::class, 'index'])->name('welcome');
```

### 5. Blade Templates
Blade ist die Template-Engine von Laravel, die eine saubere und übersichtliche Syntax für die Erstellung von Views bietet.

**Beispiel:**
```blade
@foreach($posts as $post)
    <div class="post">
        <h2>{{ $post->title }}</h2>
        <p>Von: {{ $post->user->name }}</p>
        <p>{{ Str::limit($post->body, 200) }}</p>
        
        @if($post->topics->count() > 0)
            <div class="topics">
                Themen: 
                @foreach($post->topics as $topic)
                    <span class="badge">{{ $topic->name }}</span>
                @endforeach
            </div>
        @endif
    </div>
    <hr>
@endforeach

{{ $posts->links() }}
```

### 6. Eager Loading
Verhindert das N+1-Problem durch vorausschauendes Laden von Beziehungen.

```php
// Ohne Eager Loading (N+1 Problem)
$posts = Post::all();
foreach($posts as $post) {
    echo $post->user->name; // Führt für jeden Post eine neue Abfrage aus
}

// Mit Eager Loading
$posts = Post::with('user')->get(); // Lädt alle benötigten Benutzer in einer Abfrage
```

### 7. Pagination
Ermöglicht die Aufteilung von Ergebnissen auf mehrere Seiten.

```php
// Im Controller
$posts = Post::paginate(10); // 10 Einträge pro Seite

// In der View
{{ $posts->links() }}
```

## 🏗️ Datenbank-Schema

### Tabellen
1. **users**
   - id (PK)
   - name
   - email
   - password
   - timestamps

2. **posts**
   - id (PK)
   - title
   - body
   - author_id (FK zu users.id)
   - timestamps

3. **topics**
   - id (PK)
   - name
   - timestamps

4. **post_topic** (Pivot-Tabelle)
   - id (PK)
   - post_id (FK zu posts.id)
   - topic_id (FK zu topics.id)
   - timestamps

## 🔧 Nützliche Befehle

- Neuen Controller erstellen:
  ```bash
  php artisan make:controller PostController
  ```

- Neue Migration erstellen:
  ```bash
  php artisan make:migration create_posts_table
  ```

- Migrationen ausführen:
  ```bash
  php artisan migrate
  ```

- Rollback der letzten Migration:
  ```bash
  php artisan migrate:rollback
  ```

## 📖 Weitere Ressourcen

- [Laravel Dokumentation](https://laravel.com/docs)
- [Laracasts](https://laracasts.com/)
- [Laravel News](https://laravel-news.com/)

## 📄 Lizenz

Dieses Projekt steht unter der MIT-Lizenz.
