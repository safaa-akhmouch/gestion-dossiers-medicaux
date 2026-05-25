from django.shortcuts import render, get_object_or_404, redirect
from django.contrib.auth.decorators import login_required
from django.contrib.auth.models import User
from django.contrib import messages
from django.http import JsonResponse, HttpResponse
from django.db.models import Q
from .models import Note, Category, Tag, NoteShare, NoteVersion, Comment, Notification, UserProfile
from .forms import NoteForm, CategoryForm, CommentForm
import json
import re


def get_user_profile(user):
    profile, _ = UserProfile.objects.get_or_create(user=user)
    return profile


@login_required
def dashboard(request):
    profile = get_user_profile(request.user)
    owned_notes = Note.objects.filter(owner=request.user, is_deleted=False)
    shared_note_ids = NoteShare.objects.filter(user=request.user).values_list('note_id', flat=True)
    shared_notes = Note.objects.filter(id__in=shared_note_ids, is_deleted=False)
    recent_notes = owned_notes.order_by('-updated_at')[:6]
    pinned_notes = owned_notes.filter(is_pinned=True)
    categories = Category.objects.filter(owner=request.user)
    notifications = Notification.objects.filter(user=request.user, is_read=False)[:5]
    stats = {
        'total_notes': owned_notes.count(),
        'shared_notes': shared_notes.count(),
        'categories': categories.count(),
        'collaborators': NoteShare.objects.filter(note__owner=request.user).values('user').distinct().count(),
    }
    context = {
        'recent_notes': recent_notes,
        'pinned_notes': pinned_notes,
        'categories': categories,
        'notifications': notifications,
        'stats': stats,
        'profile': profile,
        'unread_count': notifications.count(),
    }
    return render(request, 'notes/dashboard.html', context)


@login_required
def note_list(request):
    profile = get_user_profile(request.user)
    query = request.GET.get('q', '')
    category_id = request.GET.get('category', '')
    tag_id = request.GET.get('tag', '')
    filter_type = request.GET.get('filter', 'all')
    notes = Note.objects.filter(owner=request.user, is_deleted=False)
    shared_note_ids = NoteShare.objects.filter(user=request.user).values_list('note_id', flat=True)
    if filter_type == 'shared_with_me':
        notes = Note.objects.filter(id__in=shared_note_ids, is_deleted=False)
    elif filter_type == 'pinned':
        notes = notes.filter(is_pinned=True)
    if query:
        notes = notes.filter(Q(title__icontains=query) | Q(content__icontains=query))
    if category_id:
        notes = notes.filter(category_id=category_id)
    if tag_id:
        notes = notes.filter(tags__id=tag_id)
    categories = Category.objects.filter(owner=request.user)
    tags = Tag.objects.filter(owner=request.user)
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    context = {
        'notes': notes,
        'categories': categories,
        'tags': tags,
        'query': query,
        'filter_type': filter_type,
        'profile': profile,
        'unread_count': unread_count,
    }
    return render(request, 'notes/note_list.html', context)


@login_required
def note_detail(request, pk):
    profile = get_user_profile(request.user)
    note = get_object_or_404(Note, pk=pk)
    has_access = note.owner == request.user
    user_permission = 'edit' if has_access else None
    if not has_access:
        share = NoteShare.objects.filter(note=note, user=request.user).first()
        if share:
            has_access = True
            user_permission = share.permission
        elif note.is_public:
            has_access = True
            user_permission = 'read'
    if not has_access:
        messages.error(request, "Vous n'avez pas acces a cette note.")
        return redirect('notes:note_list')
    comments = Comment.objects.filter(note=note, parent=None).select_related('author')
    versions = NoteVersion.objects.filter(note=note).select_related('saved_by')[:10]
    shares = NoteShare.objects.filter(note=note).select_related('user')
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    context = {
        'note': note,
        'comments': comments,
        'versions': versions,
        'shares': shares,
        'user_permission': user_permission,
        'profile': profile,
        'unread_count': unread_count,
        'categories': Category.objects.filter(owner=request.user),
        'tags': Tag.objects.filter(owner=request.user),
    }
    return render(request, 'notes/note_detail.html', context)


@login_required
def note_create(request):
    profile = get_user_profile(request.user)
    if request.method == 'POST':
        form = NoteForm(request.POST, user=request.user)
        if form.is_valid():
            note = form.save(commit=False)
            note.owner = request.user
            note.save()
            form.save_m2m()
            NoteVersion.objects.create(
                note=note, title=note.title, content=note.content,
                saved_by=request.user, version_number=1, change_summary='Version initiale'
            )
            messages.success(request, 'Note creee avec succes !')
            return redirect('notes:note_detail', pk=note.pk)
    else:
        form = NoteForm(user=request.user)
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    return render(request, 'notes/note_form.html', {
        'form': form, 'action': 'Creer', 'profile': profile, 'unread_count': unread_count
    })


@login_required
def note_edit(request, pk):
    profile = get_user_profile(request.user)
    note = get_object_or_404(Note, pk=pk)
    can_edit = note.owner == request.user
    if not can_edit:
        share = NoteShare.objects.filter(note=note, user=request.user, permission='edit').first()
        can_edit = bool(share)
    if not can_edit:
        messages.error(request, "Vous n'avez pas la permission d'editer cette note.")
        return redirect('notes:note_detail', pk=pk)
    if request.method == 'POST':
        form = NoteForm(request.POST, instance=note, user=request.user)
        if form.is_valid():
            version_count = NoteVersion.objects.filter(note=note).count()
            NoteVersion.objects.create(
                note=note, title=note.title, content=note.content,
                saved_by=request.user, version_number=version_count + 1,
                change_summary=request.POST.get('change_summary', 'Modification')
            )
            note = form.save()
            for share in NoteShare.objects.filter(note=note):
                if share.user != request.user:
                    Notification.objects.create(
                        user=share.user, note=note, notification_type='edit',
                        message=f"{request.user.username} a modifie la note '{note.title}'",
                        triggered_by=request.user
                    )
            messages.success(request, 'Note mise a jour !')
            return redirect('notes:note_detail', pk=note.pk)
    else:
        form = NoteForm(instance=note, user=request.user)
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    return render(request, 'notes/note_form.html', {
        'form': form, 'note': note, 'action': 'Modifier', 'profile': profile, 'unread_count': unread_count
    })


@login_required
def note_delete(request, pk):
    note = get_object_or_404(Note, pk=pk, owner=request.user)
    if request.method == 'POST':
        note.is_deleted = True
        note.save()
        messages.success(request, 'Note supprimee.')
        return redirect('notes:note_list')
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    return render(request, 'notes/note_confirm_delete.html', {'note': note, 'unread_count': unread_count})


@login_required
def note_share(request, pk):
    note = get_object_or_404(Note, pk=pk, owner=request.user)
    if request.method == 'POST':
        username = request.POST.get('username', '').strip()
        permission = request.POST.get('permission', 'read')
        if not username:
            return JsonResponse({'success': False, 'error': "Nom d'utilisateur requis."})
        try:
            user = User.objects.get(username=username)
            if user == request.user:
                return JsonResponse({'success': False, 'error': 'Vous ne pouvez pas partager avec vous-meme.'})
            share, created = NoteShare.objects.get_or_create(
                note=note, user=user,
                defaults={'permission': permission, 'shared_by': request.user}
            )
            if not created:
                share.permission = permission
                share.save()
            Notification.objects.create(
                user=user, note=note, notification_type='share',
                message=f"{request.user.username} a partage '{note.title}' avec vous ({permission})",
                triggered_by=request.user
            )
            return JsonResponse({'success': True, 'message': f'Note partagee avec {username}'})
        except User.DoesNotExist:
            return JsonResponse({'success': False, 'error': 'Utilisateur introuvable.'})
    return JsonResponse({'success': False, 'error': 'Methode invalide.'})


@login_required
def note_unshare(request, pk, user_id):
    note = get_object_or_404(Note, pk=pk, owner=request.user)
    NoteShare.objects.filter(note=note, user_id=user_id).delete()
    messages.success(request, 'Acces supprime.')
    return redirect('notes:note_detail', pk=pk)


@login_required
def note_pin(request, pk):
    if request.method != 'POST':
        return JsonResponse({'error': 'POST requis'}, status=405)
    note = get_object_or_404(Note, pk=pk, owner=request.user)
    note.is_pinned = not note.is_pinned
    note.save()
    return JsonResponse({'pinned': note.is_pinned})


@login_required
def note_restore_version(request, note_pk, version_pk):
    note = get_object_or_404(Note, pk=note_pk, owner=request.user)
    version = get_object_or_404(NoteVersion, pk=version_pk, note=note)
    if request.method == 'POST':
        version_count = NoteVersion.objects.filter(note=note).count()
        NoteVersion.objects.create(
            note=note, title=note.title, content=note.content,
            saved_by=request.user, version_number=version_count + 1,
            change_summary=f'Avant restauration v{version.version_number}'
        )
        note.title = version.title
        note.content = version.content
        note.save()
        messages.success(request, f'Note restauree a la version {version.version_number}.')
        return redirect('notes:note_detail', pk=note.pk)
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    return render(request, 'notes/version_restore.html', {
        'note': note, 'version': version, 'unread_count': unread_count
    })


@login_required
def add_comment(request, pk):
    note = get_object_or_404(Note, pk=pk)
    has_access = note.owner == request.user or note.is_public
    if not has_access:
        share = NoteShare.objects.filter(note=note, user=request.user).first()
        has_access = bool(share)
    if not has_access:
        return JsonResponse({'success': False, 'error': 'Acces refuse.'}, status=403)
    if request.method == 'POST':
        content = request.POST.get('content', '').strip()
        if not content:
            return JsonResponse({'success': False, 'error': 'Commentaire vide.'})
        parent_id = request.POST.get('parent_id')
        parent = None
        if parent_id:
            try:
                parent = Comment.objects.get(pk=parent_id, note=note)
            except Comment.DoesNotExist:
                pass
        comment = Comment.objects.create(
            note=note, author=request.user, content=content, parent=parent
        )
        if note.owner != request.user:
            Notification.objects.create(
                user=note.owner, note=note, notification_type='comment',
                message=f"{request.user.username} a commente '{note.title}'",
                triggered_by=request.user
            )
        profile = get_user_profile(request.user)
        return JsonResponse({
            'success': True,
            'comment_id': comment.pk,
            'author': request.user.username,
            'content': comment.content,
            'created_at': comment.created_at.strftime('%d/%m/%Y %H:%M'),
            'initials': profile.get_initials(),
        })
    return JsonResponse({'success': False})


@login_required
def category_list(request):
    profile = get_user_profile(request.user)
    categories = Category.objects.filter(owner=request.user)
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()
    return render(request, 'notes/category_list.html', {
        'categories': categories, 'profile': profile, 'unread_count': unread_count
    })


@login_required
def category_create(request):
    if request.method == 'POST':
        form = CategoryForm(request.POST)
        if form.is_valid():
            category = form.save(commit=False)
            category.owner = request.user
            category.save()
            return JsonResponse({'success': True, 'id': category.pk, 'name': category.name, 'color': category.color})
        return JsonResponse({'success': False, 'errors': form.errors})
    return JsonResponse({'success': False, 'error': 'POST requis.'})


@login_required
def category_delete(request, pk):
    category = get_object_or_404(Category, pk=pk, owner=request.user)
    category.delete()
    messages.success(request, 'Categorie supprimee.')
    return redirect('notes:category_list')


@login_required
def mark_notifications_read(request):
    if request.method == 'POST':
        Notification.objects.filter(user=request.user, is_read=False).update(is_read=True)
        return JsonResponse({'success': True})
    return JsonResponse({'success': False}, status=405)


@login_required
def autosave(request, pk):
    if request.method != 'POST':
        return JsonResponse({'success': False}, status=405)
    note = get_object_or_404(Note, pk=pk)
    can_edit = note.owner == request.user
    if not can_edit:
        share = NoteShare.objects.filter(note=note, user=request.user, permission='edit').first()
        can_edit = bool(share)
    if not can_edit:
        return JsonResponse({'success': False, 'error': 'Permission refusee.'}, status=403)
    try:
        data = json.loads(request.body)
    except json.JSONDecodeError:
        return JsonResponse({'success': False, 'error': 'JSON invalide.'}, status=400)
    note.title = data.get('title', note.title) or note.title
    note.content = data.get('content', note.content)
    note.save()
    return JsonResponse({'success': True, 'updated_at': note.updated_at.strftime('%H:%M:%S')})


@login_required
def export_note(request, pk):
    note = get_object_or_404(Note, pk=pk)
    has_access = note.owner == request.user or note.is_public
    if not has_access:
        share = NoteShare.objects.filter(note=note, user=request.user).first()
        has_access = bool(share)
    if not has_access:
        messages.error(request, "Acces refuse.")
        return redirect('notes:note_list')
    export_format = request.GET.get('format', 'txt')
    safe_title = re.sub(r'[^\w\s-]', '', note.title).strip()[:50] or 'note'
    if export_format == 'md':
        content = f"# {note.title}\n\n{note.content}"
        response = HttpResponse(content, content_type='text/markdown; charset=utf-8')
        response['Content-Disposition'] = f'attachment; filename="{safe_title}.md"'
        return response
    else:
        clean = re.sub('<[^<]+?>', '', note.content)
        response = HttpResponse(f"{note.title}\n\n{clean}", content_type='text/plain; charset=utf-8')
        response['Content-Disposition'] = f'attachment; filename="{safe_title}.txt"'
        return response


@login_required
def search_users(request):
    query = request.GET.get('q', '').strip()
    if len(query) >= 2:
        users = User.objects.filter(
            Q(username__icontains=query) |
            Q(first_name__icontains=query) |
            Q(last_name__icontains=query)
        ).exclude(pk=request.user.pk)[:10]
        data = [{'username': u.username, 'full_name': u.get_full_name() or u.username} for u in users]
        return JsonResponse({'users': data})
    return JsonResponse({'users': []})
