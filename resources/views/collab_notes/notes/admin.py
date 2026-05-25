from django.contrib import admin
from .models import Note, Category, Tag, NoteShare, NoteVersion, Comment, Notification, UserProfile


@admin.register(Note)
class NoteAdmin(admin.ModelAdmin):
    list_display = ['title', 'owner', 'category', 'is_pinned', 'is_deleted', 'updated_at']
    list_filter = ['is_pinned', 'is_deleted', 'is_public', 'created_at']
    search_fields = ['title', 'content', 'owner__username']
    raw_id_fields = ['owner', 'category']


@admin.register(Category)
class CategoryAdmin(admin.ModelAdmin):
    list_display = ['name', 'owner', 'color', 'created_at']


@admin.register(Tag)
class TagAdmin(admin.ModelAdmin):
    list_display = ['name', 'owner', 'color']


@admin.register(NoteShare)
class NoteShareAdmin(admin.ModelAdmin):
    list_display = ['note', 'user', 'permission', 'shared_at']


@admin.register(NoteVersion)
class NoteVersionAdmin(admin.ModelAdmin):
    list_display = ['note', 'version_number', 'saved_by', 'saved_at', 'change_summary']


@admin.register(Comment)
class CommentAdmin(admin.ModelAdmin):
    list_display = ['author', 'note', 'created_at']


@admin.register(Notification)
class NotificationAdmin(admin.ModelAdmin):
    list_display = ['user', 'notification_type', 'is_read', 'created_at']


@admin.register(UserProfile)
class UserProfileAdmin(admin.ModelAdmin):
    list_display = ['user', 'theme', 'created_at']
