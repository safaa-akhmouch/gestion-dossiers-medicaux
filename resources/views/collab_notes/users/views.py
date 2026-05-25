from django.shortcuts import render, redirect
from django.contrib.auth import login, logout, authenticate
from django.contrib.auth.decorators import login_required
from django.contrib.auth.models import User
from django.contrib import messages
from .forms import RegisterForm, LoginForm, ProfileForm
from notes.models import UserProfile, Note, NoteShare, Notification


def get_profile(user):
    """Helper — sans @login_required pour pouvoir être appelé librement."""
    profile, _ = UserProfile.objects.get_or_create(user=user)
    return profile


def register(request):
    if request.user.is_authenticated:
        return redirect('notes:dashboard')
    if request.method == 'POST':
        form = RegisterForm(request.POST)
        if form.is_valid():
            user = form.save()
            # get_or_create évite le doublon si le profil existe déjà
            UserProfile.objects.get_or_create(user=user)
            login(request, user)
            messages.success(request, f'Bienvenue {user.username} !')
            return redirect('notes:dashboard')
    else:
        form = RegisterForm()
    return render(request, 'users/register.html', {'form': form})


def user_login(request):
    if request.user.is_authenticated:
        return redirect('notes:dashboard')
    if request.method == 'POST':
        form = LoginForm(request.POST)
        if form.is_valid():
            username = form.cleaned_data['username']
            password = form.cleaned_data['password']
            user = authenticate(request, username=username, password=password)
            if user:
                login(request, user)
                next_url = request.GET.get('next', 'notes:dashboard')
                return redirect(next_url)
            else:
                messages.error(request, 'Identifiants incorrects.')
    else:
        form = LoginForm()
    return render(request, 'users/login.html', {'form': form})


def user_logout(request):
    logout(request)
    return redirect('users:login')


@login_required
def profile(request):
    profile = get_profile(request.user)
    if request.method == 'POST':
        form = ProfileForm(request.POST, instance=request.user)
        if form.is_valid():
            form.save()
            profile.bio = request.POST.get('bio', '')
            profile.avatar_color = request.POST.get('avatar_color', '#6366f1')
            profile.save()
            messages.success(request, 'Profil mis à jour!')
            return redirect('users:profile')
    else:
        form = ProfileForm(instance=request.user)

    owned_notes = Note.objects.filter(owner=request.user, is_deleted=False).count()
    shared = NoteShare.objects.filter(note__owner=request.user).values('user').distinct().count()
    unread_count = Notification.objects.filter(user=request.user, is_read=False).count()

    return render(request, 'users/profile.html', {
        'form': form,
        'profile': profile,
        'owned_notes': owned_notes,
        'shared': shared,
        'unread_count': unread_count,
    })
