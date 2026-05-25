# NoteFlow — Application de Notes Collaboratives

Une application Django complète pour créer, éditer et partager des notes de manière collaborative avec gestion des versions.

---

## 🚀 Installation & Démarrage rapide

### Prérequis
- Python 3.10+
- pip

### 1. Cloner le projet
```bash
git clone <url-du-repo>
cd collab_notes
```

### 2. Créer un environnement virtuel
```bash
python -m venv venv
source venv/bin/activate        # Linux/macOS
venv\Scripts\activate           # Windows
```

### 3. Installer les dépendances
```bash
pip install -r requirements.txt
```

### 4. Appliquer les migrations
```bash
python manage.py makemigrations
python manage.py migrate
```

### 5. Créer un super-utilisateur (admin)
```bash
python manage.py createsuperuser
```

### 6. Lancer le serveur
```bash
python manage.py runserver
```

Accéder à l'application : **http://127.0.0.1:8000**

---

## 🗄️ Configuration MySQL (Production)

Dans `collab_notes/settings.py`, décommenter et configurer :

```python
DATABASES = {
    'default': {
        'ENGINE': 'django.db.backends.mysql',
        'NAME': 'collab_notes_db',
        'USER': 'votre_user',
        'PASSWORD': 'votre_password',
        'HOST': 'localhost',
        'PORT': '3306',
    }
}
```

Installer le driver MySQL :
```bash
pip install mysqlclient
```

---

## 📁 Structure du projet

```
collab_notes/
├── collab_notes/          # Configuration Django
│   ├── settings.py
│   ├── urls.py
│   └── wsgi.py
├── notes/                 # Application principale
│   ├── models.py          # Note, Category, Tag, NoteShare, NoteVersion, Comment...
│   ├── views.py           # Toutes les vues
│   ├── forms.py           # Formulaires
│   ├── urls.py            # Routes
│   └── admin.py           # Interface admin
├── users/                 # Gestion des utilisateurs
│   ├── views.py
│   ├── forms.py
│   └── urls.py
├── templates/             # Templates HTML
│   ├── base.html          # Template de base (sidebar, navbar)
│   ├── notes/
│   │   ├── dashboard.html
│   │   ├── note_list.html
│   │   ├── note_detail.html
│   │   ├── note_form.html
│   │   ├── category_list.html
│   │   └── ...
│   └── users/
│       ├── login.html
│       ├── register.html
│       └── profile.html
├── static/                # CSS, JS, images
├── manage.py
└── requirements.txt
```

---

## ✨ Fonctionnalités

### Gestion des notes
- ✅ Création, édition, suppression de notes
- ✅ Éditeur de texte riche (WYSIWYG) avec barre d'outils
- ✅ Organisation en catégories et tags
- ✅ Épinglage, couleurs personnalisées
- ✅ Marquage public/privé

### Collaboration
- ✅ Partage de notes avec autres utilisateurs
- ✅ Niveaux de permissions : Lecture / Commentaire / Édition
- ✅ Commentaires sur les notes
- ✅ Notifications de modifications et partages
- ✅ Recherche d'utilisateurs en temps réel

### Versionnement
- ✅ Sauvegarde automatique des versions
- ✅ Historique complet des modifications
- ✅ Restauration d'une version antérieure
- ✅ Journal avec auteur et résumé

### Interface
- ✅ Design moderne dark mode
- ✅ Tableau de bord avec statistiques
- ✅ Vue grille / liste des notes
- ✅ Recherche avancée
- ✅ Export en TXT et Markdown
- ✅ Autosave en cours d'édition

---

## 🔐 Administration

L'interface admin Django est disponible à : `/admin/`

---

## 👥 Auteurs

Projet développé dans le cadre du cours Django — Projet 16.
