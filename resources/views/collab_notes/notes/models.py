from django.db import models
from django.contrib.auth.models import User
from django.utils import timezone
import json


class Category(models.Model):
    name = models.CharField(max_length=100)
    color = models.CharField(max_length=7, default='#6366f1')
    icon = models.CharField(max_length=50, default='folder')
    owner = models.ForeignKey(User, on_delete=models.CASCADE, related_name='categories')
    created_at = models.DateTimeField(auto_now_add=True)

    class Meta:
        verbose_name_plural = 'Categories'
        ordering = ['name']

    def __str__(self):
        return self.name

    @property
    def note_count(self):
        return self.notes.filter(is_deleted=False).count()


class Tag(models.Model):
    name = models.CharField(max_length=50)
    color = models.CharField(max_length=7, default='#10b981')
    owner = models.ForeignKey(User, on_delete=models.CASCADE, related_name='tags')

    class Meta:
        ordering = ['name']

    def __str__(self):
        return self.name


class Note(models.Model):
    PERMISSION_READ = 'read'
    PERMISSION_COMMENT = 'comment'
    PERMISSION_EDIT = 'edit'

    title = models.CharField(max_length=255)
    content = models.TextField(blank=True)
    owner = models.ForeignKey(User, on_delete=models.CASCADE, related_name='owned_notes')
    category = models.ForeignKey(Category, on_delete=models.SET_NULL, null=True, blank=True, related_name='notes')
    tags = models.ManyToManyField(Tag, blank=True, related_name='notes')
    is_pinned = models.BooleanField(default=False)
    is_deleted = models.BooleanField(default=False)
    is_public = models.BooleanField(default=False)
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)
    color = models.CharField(max_length=7, default='#ffffff')

    class Meta:
        ordering = ['-is_pinned', '-updated_at']

    def __str__(self):
        return self.title

    @property
    def get_version_count(self):
        return self.versions.count()

    @property
    def get_collaborators(self):
        return self.shared_with.all()

    @property
    def word_count(self):
        return len(self.content.split()) if self.content else 0

    @property
    def excerpt(self):
        import re
        clean = re.sub('<[^<]+?>', '', self.content)
        length = 150
        return clean[:length] + '...' if len(clean) > length else clean


class NoteShare(models.Model):
    PERMISSION_CHOICES = [
        ('read', 'Lecture'),
        ('comment', 'Commentaire'),
        ('edit', 'Édition'),
    ]

    note = models.ForeignKey(Note, on_delete=models.CASCADE, related_name='shared_with')
    user = models.ForeignKey(User, on_delete=models.CASCADE, related_name='shared_notes')
    permission = models.CharField(max_length=10, choices=PERMISSION_CHOICES, default='read')
    shared_at = models.DateTimeField(auto_now_add=True)
    shared_by = models.ForeignKey(User, on_delete=models.CASCADE, related_name='shares_given', null=True)

    class Meta:
        unique_together = ['note', 'user']

    def __str__(self):
        return f"{self.note.title} → {self.user.username} ({self.permission})"


class NoteVersion(models.Model):
    note = models.ForeignKey(Note, on_delete=models.CASCADE, related_name='versions')
    title = models.CharField(max_length=255)
    content = models.TextField()
    saved_by = models.ForeignKey(User, on_delete=models.SET_NULL, null=True)
    saved_at = models.DateTimeField(auto_now_add=True)
    version_number = models.PositiveIntegerField()
    change_summary = models.CharField(max_length=255, blank=True, default='Sauvegarde automatique')

    class Meta:
        ordering = ['-version_number']

    def __str__(self):
        return f"v{self.version_number} - {self.note.title}"


class Comment(models.Model):
    note = models.ForeignKey(Note, on_delete=models.CASCADE, related_name='comments')
    author = models.ForeignKey(User, on_delete=models.CASCADE, related_name='comments')
    content = models.TextField()
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)
    parent = models.ForeignKey('self', on_delete=models.CASCADE, null=True, blank=True, related_name='replies')

    class Meta:
        ordering = ['created_at']

    def __str__(self):
        return f"Comment by {self.author.username} on {self.note.title}"


class Notification(models.Model):
    TYPE_CHOICES = [
        ('share', 'Partage'),
        ('comment', 'Commentaire'),
        ('edit', 'Modification'),
        ('version', 'Version'),
    ]

    user = models.ForeignKey(User, on_delete=models.CASCADE, related_name='notifications')
    note = models.ForeignKey(Note, on_delete=models.CASCADE, null=True, blank=True)
    notification_type = models.CharField(max_length=20, choices=TYPE_CHOICES)
    message = models.TextField()
    is_read = models.BooleanField(default=False)
    created_at = models.DateTimeField(auto_now_add=True)
    triggered_by = models.ForeignKey(User, on_delete=models.SET_NULL, null=True, related_name='triggered_notifications')

    class Meta:
        ordering = ['-created_at']

    def __str__(self):
        return f"Notification for {self.user.username}: {self.message[:50]}"


class UserProfile(models.Model):
    user = models.OneToOneField(User, on_delete=models.CASCADE, related_name='profile')
    bio = models.TextField(blank=True)
    avatar_color = models.CharField(max_length=7, default='#6366f1')
    theme = models.CharField(max_length=10, default='dark', choices=[('dark', 'Sombre'), ('light', 'Clair')])
    created_at = models.DateTimeField(auto_now_add=True)

    def __str__(self):
        return f"Profile of {self.user.username}"

    def get_initials(self):
        name = self.user.get_full_name() or self.user.username
        parts = name.split()
        if len(parts) >= 2:
            return (parts[0][0] + parts[1][0]).upper()
        return name[:2].upper()
