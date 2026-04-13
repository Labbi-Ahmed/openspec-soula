# Design: Dokan Vendor Panel Refinement

## System Architecture
These changes will be implemented using Dokan's template override system. Instead of modifying Dokan core files, we will provide our own versions of the templates within the `openspec-soula` plugin.

## Components

### 1. Template Dispatcher (`includes/Templates.php`)
A new class will hook into the `dokan_get_template_part` filter.
- **Logic**: 
    - When `orders/details` is requested, return the path to `openspec-soula/templates/dokan/orders/details.php`.
    - When `products/download-virtual` is requested, return the path to `openspec-soula/templates/dokan/products/download-virtual.php`.

### 2. Modified Templates

#### `templates/dokan/orders/details.php`
- Based on `dokan-lite/templates/orders/details.php`.
- The `ul.customer-details` list will be modified to remove the `<li>` items for Email and Customer IP.

#### `templates/dokan/products/download-virtual.php`
- Based on `dokan-lite/templates/products/download-virtual.php`.
- The `<i>` tags for tooltips will have their `data-title` attributes updated.
- **New Virtual Text**: "hello tool tips"
- **New Downloadable Text**: "hello tool tips"

## Edge Cases & Risks
- **Theme Overrides**: If the active theme also overrides these Dokan templates, our plugin overrides might conflict. We will set our filter priority to be high.
- **Dokan Updates**: If Dokan changes the structure of these templates in the core, we may need to update our copies to match.
