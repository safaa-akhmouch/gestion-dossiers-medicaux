from django import template

register = template.Library()


@register.filter(name='split')
def split_filter(value, delimiter=','):
    """Split a string by delimiter — used in templates like: 'a,b,c'|split:','"""
    return [item.strip() for item in value.split(delimiter)]


@register.filter(name='get_item')
def get_item(dictionary, key):
    """Get an item from a dict in a template."""
    return dictionary.get(key)
