from django.urls import path
from . import views

app_name = 'notes'

urlpatterns = [
    path('', views.dashboard, name='dashboard'),
    path('list/', views.note_list, name='note_list'),
    path('create/', views.note_create, name='note_create'),
    path('<int:pk>/', views.note_detail, name='note_detail'),
    path('<int:pk>/edit/', views.note_edit, name='note_edit'),
    path('<int:pk>/delete/', views.note_delete, name='note_delete'),
    path('<int:pk>/share/', views.note_share, name='note_share'),
    path('<int:pk>/unshare/<int:user_id>/', views.note_unshare, name='note_unshare'),
    path('<int:pk>/pin/', views.note_pin, name='note_pin'),
    path('<int:pk>/comment/', views.add_comment, name='add_comment'),
    path('<int:note_pk>/restore/<int:version_pk>/', views.note_restore_version, name='restore_version'),
    path('<int:pk>/autosave/', views.autosave, name='autosave'),
    path('<int:pk>/export/', views.export_note, name='export_note'),
    path('categories/', views.category_list, name='category_list'),
    path('categories/create/', views.category_create, name='category_create'),
    path('categories/<int:pk>/delete/', views.category_delete, name='category_delete'),
    path('notifications/read/', views.mark_notifications_read, name='mark_notifications_read'),
    path('search-users/', views.search_users, name='search_users'),
]
