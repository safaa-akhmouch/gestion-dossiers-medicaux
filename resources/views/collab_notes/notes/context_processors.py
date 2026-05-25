from .models import Notification


def notifications_count(request):
    """Injecte unread_count dans tous les templates automatiquement."""
    if request.user.is_authenticated:
        count = Notification.objects.filter(user=request.user, is_read=False).count()
        return {'unread_count': count}
    return {'unread_count': 0}
